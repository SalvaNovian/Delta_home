<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        // Hanya Admin yang boleh mengakses
        abort_unless(
            $request->user()?->role === 'Admin',
            403
        );

        // Pencarian pelanggan
        $cari = trim((string) $request->query('cari', ''));

        // Ambil daftar order
        $orders = DB::table('orders')
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(
                    'nama_pelanggan',
                    'like',
                    '%' . $cari . '%'
                );
            })
            ->orderByDesc('waktu_mulai')
            ->paginate(10)
            ->withQueryString();

        // Ambil ID order pada halaman aktif
        $ids = $orders->getCollection()
            ->pluck('id_order')
            ->all();

        // Ambil nama tim untuk setiap order
        $tim = DB::table('penugasan as p')
            ->join(
                'karyawan as k',
                'p.id_karyawan',
                '=',
                'k.id_karyawan'
            )
            ->whereIn('p.id_order', $ids)
            ->select('p.id_order')
            ->selectRaw(
                'GROUP_CONCAT(k.nama_karyawan SEPARATOR ", ") AS nama_tim'
            )
            ->groupBy('p.id_order')
            ->pluck('nama_tim', 'id_order');

        return view('admin.order.index', compact(
            'orders',
            'tim',
            'cari'
        ));
    }

// Menampilkan form Tambah Order
public function create(Request $request): View
{
    abort_unless(
        $request->user()?->role === 'Admin',
        403
    );

    $layananAktif = DB::table('layanan')
        ->where('status_aktif', 'Aktif')
        ->orderBy('nama_layanan')
        ->get();

    $karyawanAktif = DB::table('karyawan')
        ->where('status_kerja', 'Aktif')
        ->orderBy('nama_karyawan')
        ->get();

    return view('admin.order.create', compact(
        'layananAktif',
        'karyawanAktif'
    ));
}


// Menyimpan order beserta layanan dan petugas
public function store(Request $request): RedirectResponse
{
    abort_unless(
        $request->user()?->role === 'Admin',
        403
    );

    // 1. Validasi form
    $data = $request->validate([
        'nama_pelanggan' => 'required|string|max:100',
        'no_telepon_pelanggan' => 'nullable|string|max:15',
        'lokasi_pengerjaan' => 'required|string',
        'waktu_mulai' => 'required|date',
        'waktu_selesai' => 'required|date|after:waktu_mulai',
        'diskon' => 'required|numeric|min:0|max:9999999999.99',
        'catatan' => 'nullable|string',

        // ID layanan => jumlah/qty
        'layanan' => 'required|array|min:1',
        'layanan.*' => 'required|integer|min:0|max:999',

        // Beberapa petugas
        'petugas' => 'required|array|min:1',
        'petugas.*' => 'required|integer|exists:karyawan,id_karyawan',
    ]);

    // 2. Ambil layanan dengan qty lebih dari nol
    $layananDipilih = array_filter(
        $data['layanan'],
        fn ($qty) => (int) $qty > 0
    );

    if (empty($layananDipilih)) {
        throw ValidationException::withMessages([
            'layanan' => 'Pilih minimal satu layanan dengan jumlah lebih dari 0.',
        ]);
    }

    // 3. Periksa petugas tidak terpilih dua kali
    $petugasIds = array_map('intval', $data['petugas']);

    if (count($petugasIds) !== count(array_unique($petugasIds))) {
        throw ValidationException::withMessages([
            'petugas' => 'Petugas yang sama tidak boleh dipilih dua kali.',
        ]);
    }

    $mulai = Carbon::parse($data['waktu_mulai'])
        ->format('Y-m-d H:i:s');

    $selesai = Carbon::parse($data['waktu_selesai'])
        ->format('Y-m-d H:i:s');

    // 4. Simpan semua data dalam satu transaksi
    DB::transaction(function () use (
        $data,
        $layananDipilih,
        $petugasIds,
        $mulai,
        $selesai
    ) {

        // Kunci data petugas selama pengecekan jadwal
        $petugasAktif = DB::table('karyawan')
            ->whereIn('id_karyawan', $petugasIds)
            ->where('status_kerja', 'Aktif')
            ->orderBy('id_karyawan')
            ->lockForUpdate()
            ->pluck('id_karyawan');

        if ($petugasAktif->count() !== count($petugasIds)) {
            throw ValidationException::withMessages([
                'petugas' => 'Ada petugas yang sudah tidak aktif.',
            ]);
        }
        // VALIDASI KEHADIRAN PETUGAS
        // Ambil tanggal awal dan akhir pengerjaan
        $tanggalMulai = Carbon::parse($mulai)->toDateString();
        $tanggalSelesai = Carbon::parse($selesai)->toDateString();

        // Periksa apakah petugas sedang tidak tersedia
        $petugasTidakTersedia = DB::table('absensi as a')
            ->join(
                'karyawan as k',
                'a.id_karyawan',
                '=',
                'k.id_karyawan'
            )
            ->whereIn('a.id_karyawan', $petugasIds)
            ->whereBetween('a.tanggal', [
                $tanggalMulai,
                $tanggalSelesai
            ])
            ->whereIn('a.status_kehadiran', [
                'Izin',
                'Sakit',
                'Cuti',
                'Alpha'
            ])
            ->select(
                'k.nama_karyawan',
                'a.tanggal',
                'a.status_kehadiran'
            )
            ->orderBy('a.tanggal')
            ->first();

        // Jika petugas tidak tersedia, batalkan order
        if ($petugasTidakTersedia) {

            $tanggalFormat = Carbon::parse(
                $petugasTidakTersedia->tanggal
            )->format('d/m/Y');

            throw ValidationException::withMessages([
                'petugas' =>
                    'Petugas ' .
                    $petugasTidakTersedia->nama_karyawan .
                    ' tidak dapat ditugaskan karena berstatus ' .
                    $petugasTidakTersedia->status_kehadiran .
                    ' pada tanggal ' .
                    $tanggalFormat . '.'
            ]);
        }

        // 5. Deteksi jadwal petugas yang bertabrakan
        $bentrok = DB::table('penugasan as p')
            ->join(
                'karyawan as k',
                'p.id_karyawan',
                '=',
                'k.id_karyawan'
            )
            ->whereIn('p.id_karyawan', $petugasIds)
            ->where('p.waktu_mulai', '<', $selesai)
            ->where('p.waktu_selesai', '>', $mulai)
            ->select('k.nama_karyawan', 'p.id_order')
            ->first();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'petugas' =>
                    'Jadwal bentrok! ' .
                    $bentrok->nama_karyawan .
                    ' sudah ditugaskan pada Order #' .
                    $bentrok->id_order .
                    ' di waktu tersebut.',
            ]);
        }

        // 6. Ambil tarif layanan asli dari database
        $daftarLayanan = DB::table('layanan')
            ->whereIn('id_layanan', array_keys($layananDipilih))
            ->where('status_aktif', 'Aktif')
            ->lockForUpdate()
            ->get()
            ->keyBy('id_layanan');

        if ($daftarLayanan->count() !== count($layananDipilih)) {
            throw ValidationException::withMessages([
                'layanan' => 'Ada layanan yang tidak valid atau nonaktif.',
            ]);
        }

        $itemOrder = [];
        $totalHargaAwal = 0;

        foreach ($layananDipilih as $idLayanan => $qty) {

            $layanan = $daftarLayanan->get($idLayanan);
            $harga = (float) $layanan->tarif_jasa;
            $jumlah = (int) $qty;

            $subtotal = round($harga * $jumlah, 2);
            $totalHargaAwal += $subtotal;

            $itemOrder[] = [
                'id_layanan' => $idLayanan,
                'qty' => $jumlah,
                'harga_satuan' => $harga,
                'subtotal' => $subtotal,
            ];
        }

        // 7. Hitung harga setelah diskon
        $diskon = round((float) $data['diskon'], 2);

        if ($diskon > $totalHargaAwal) {
            throw ValidationException::withMessages([
                'diskon' => 'Diskon tidak boleh melebihi total harga layanan.',
            ]);
        }

        $totalHarga = round($totalHargaAwal - $diskon, 2);

        if ($totalHarga > 9999999999.99) {
            throw ValidationException::withMessages([
                'layanan' => 'Total harga melebihi batas nominal order.',
            ]);
        }

        // 8. Simpan data order
        $idOrder = DB::table('orders')->insertGetId([
            'nama_pelanggan' => $data['nama_pelanggan'],
            'no_telepon_pelanggan' => $data['no_telepon_pelanggan'] ?? null,
            'lokasi_pengerjaan' => $data['lokasi_pengerjaan'],
            'waktu_mulai' => $mulai,
            'waktu_selesai' => $selesai,
            'status_pengerjaan' => 'Pending',
            'diskon' => $diskon,
            'total_harga' => $totalHarga,
            'status_bayar' => 'Belum Bayar',
            'catatan' => $data['catatan'] ?? null,
        ], 'id_order');

        // 9. Simpan semua item layanan
        foreach ($itemOrder as $item) {
            $item['id_order'] = $idOrder;

            DB::table('order_layanan')->insert($item);
        }

        // 10. Simpan semua petugas yang ditugaskan
        foreach ($petugasIds as $idKaryawan) {
            DB::table('penugasan')->insert([
                'id_order' => $idOrder,
                'id_karyawan' => $idKaryawan,
                'waktu_mulai' => $mulai,
                'waktu_selesai' => $selesai,
                'komisi' => 0,
            ]);
        }

    }, 3);

    return redirect()
        ->route('admin.order.index')
        ->with('success', 'Order dan penugasan tim berhasil disimpan!');
}

// Mengubah status pengerjaan dan menghitung komisi
public function updateStatus(
    Request $request,
    int $id_order
): RedirectResponse {

    abort_unless(
        $request->user()?->role === 'Admin',
        403
    );

    $pesan = DB::transaction(function () use ($id_order) {

        // 1. Ambil order dan kunci selama transaksi
        $order = DB::table('orders')
            ->where('id_order', $id_order)
            ->lockForUpdate()
            ->first();

        abort_if($order === null, 404);

        // 2. Pending -> On Progress
        if ($order->status_pengerjaan === 'Pending') {

            DB::table('orders')
                ->where('id_order', $id_order)
                ->update([
                    'status_pengerjaan' => 'On Progress',
                ]);

            return 'Order berhasil dimulai!';
        }

        // 3. Hanya On Progress yang boleh diselesaikan
        if ($order->status_pengerjaan !== 'On Progress') {
            throw ValidationException::withMessages([
                'status' =>
                    'Order ini sudah selesai atau statusnya tidak valid.',
            ]);
        }

        // 4. Ambil seluruh petugas pada order
        $petugas = DB::table('penugasan')
            ->where('id_order', $id_order)
            ->orderBy('id_penugasan')
            ->lockForUpdate()
            ->get();

        if ($petugas->isEmpty()) {
            throw ValidationException::withMessages([
                'petugas' =>
                    'Order tidak dapat diselesaikan karena belum memiliki petugas.',
            ]);
        }

        // 5. Ambil komisi standar dari seluruh layanan
        $layanan = DB::table('order_layanan as ol')
            ->join(
                'layanan as l',
                'ol.id_layanan',
                '=',
                'l.id_layanan'
            )
            ->where('ol.id_order', $id_order)
            ->select(
                'ol.qty',
                'l.komisi_standar'
            )
            ->get();

        if ($layanan->isEmpty()) {
            throw ValidationException::withMessages([
                'layanan' =>
                    'Order tidak memiliki layanan.',
            ]);
        }

        // 6. Hitung total komisi dalam satuan sen
        // supaya pembagian uang tetap akurat
        $totalKomisiSen = 0;

        foreach ($layanan as $item) {

            $komisiSen = (int) round(
                (float) $item->komisi_standar * 100
            );

            $totalKomisiSen +=
                $komisiSen * (int) $item->qty;
        }

        // 7. Bagi rata ke semua petugas
        $jumlahPetugas = $petugas->count();

        $komisiDasar = intdiv(
            $totalKomisiSen,
            $jumlahPetugas
        );

        $sisaSen = $totalKomisiSen % $jumlahPetugas;

        // 8. Simpan komisi masing-masing petugas
        foreach ($petugas as $index => $pegawai) {

            // Sisa pembulatan dibagikan per 1 sen
            $komisiPetugasSen =
                $komisiDasar + ($index < $sisaSen ? 1 : 0);

            DB::table('penugasan')
                ->where('id_penugasan', $pegawai->id_penugasan)
                ->update([
                    'komisi' => number_format(
                        $komisiPetugasSen / 100,
                        2,
                        '.',
                        ''
                    ),
                ]);
        }

        // 9. Ubah status order menjadi Completed
        DB::table('orders')
            ->where('id_order', $id_order)
            ->update([
                'status_pengerjaan' => 'Completed',
            ]);

        return 'Order selesai dan komisi petugas berhasil dihitung!';

    }, 3);

    return redirect()
        ->route('admin.order.index')
        ->with('success', $pesan);
}
}