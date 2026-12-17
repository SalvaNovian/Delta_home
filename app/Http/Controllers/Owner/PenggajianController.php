<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;


class PenggajianController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->role === 'Owner', 403);

        $filter = $request->validate([
            'periode_mulai' => ['nullable', 'date_format:Y-m-d'],
            'periode_selesai' => ['nullable', 'date_format:Y-m-d'],
            'id_karyawan' => [
                'nullable',
                'integer',
                Rule::exists('karyawan', 'id_karyawan'),
            ],
        ]);

        $mulai = $filter['periode_mulai']
            ?? now()->startOfMonth()->toDateString();

        $selesai = $filter['periode_selesai']
            ?? now()->endOfMonth()->toDateString();

        if ($mulai > $selesai) {
            throw ValidationException::withMessages([
                'periode_selesai' =>
                    'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            ]);
        }

        $idKaryawan = $filter['id_karyawan'] ?? null;
        $sudahHitung = $request->query('hitung') === '1';

        $daftarKaryawan = DB::table('karyawan')
            ->orderBy('nama_karyawan')
            ->get();

        $hasil = collect();

        if ($sudahHitung) {

            // Rekap hari kerja berdasarkan absensi
            $rekapAbsensi = DB::table('absensi')
                ->select('id_karyawan')
                ->selectRaw("
                    SUM(CASE
                        WHEN status_kehadiran = 'Hadir'
                        AND jenis_hari = 'Penuh'
                        THEN 1 ELSE 0
                    END) AS hari_penuh
                ")
                ->selectRaw("
                    SUM(CASE
                        WHEN status_kehadiran = 'Hadir'
                        AND jenis_hari = 'Setengah'
                        THEN 1 ELSE 0
                    END) AS setengah_hari
                ")
                ->whereBetween('tanggal', [$mulai, $selesai])
                ->groupBy('id_karyawan')
                ->get()
                ->keyBy('id_karyawan');

            // Komisi dari order yang sudah Completed
            $rekapKomisi = DB::table('penugasan as p')
                ->join('orders as o', 'p.id_order', '=', 'o.id_order')
                ->select('p.id_karyawan')
                ->selectRaw(
                    'SUM(COALESCE(p.komisi, 0)) AS total_komisi'
                )
                ->where('o.status_pengerjaan', 'Completed')
                ->whereBetween('o.waktu_mulai', [
                    $mulai . ' 00:00:00',
                    $selesai . ' 23:59:59'
                ])
                ->groupBy('p.id_karyawan')
                ->get()
                ->keyBy('id_karyawan');

            $karyawan = $daftarKaryawan
                ->when(
                    $idKaryawan,
                    fn ($data) => $data->where('id_karyawan', $idKaryawan)
                );

            $hasil = $karyawan->map(function ($item) use (
                $rekapAbsensi,
                $rekapKomisi
            ) {
                $absensi = $rekapAbsensi->get($item->id_karyawan);
                $komisi = $rekapKomisi->get($item->id_karyawan);

                $penuh = (int) ($absensi->hari_penuh ?? 0);
                $setengah = (int) ($absensi->setengah_hari ?? 0);

                $totalUpah = round(
                    ($penuh * (float) $item->tarif_harian) +
                    ($setengah * (float) $item->tarif_setengah_hari),
                    2
                );

                $totalKomisi = round(
                    (float) ($komisi->total_komisi ?? 0),
                    2
                );

                $potongan = 0;

                return (object) [
                    'id_karyawan' => $item->id_karyawan,
                    'nama_karyawan' => $item->nama_karyawan,
                    'penuh' => $penuh,
                    'setengah' => $setengah,
                    'upah' => $totalUpah,
                    'komisi' => $totalKomisi,
                    'potongan' => $potongan,
                    'total_gaji' => round(
                        $totalUpah + $totalKomisi - $potongan,
                        2
                    ),
                ];
            })->values();
            // Mengambil slip yang sudah disimpan pada periode ini
            $slipTersimpan = DB::table('payroll')
                ->where('periode_mulai', $mulai)
                ->where('periode_selesai', $selesai)
                ->get()
                ->keyBy('id_karyawan');

            // Jika ada slip tersimpan, gunakan nilai resminya
            $hasil = $hasil->map(function ($item) use ($slipTersimpan) {

                $slip = $slipTersimpan->get($item->id_karyawan);

                $item->tersimpan = $slip !== null;

                if ($slip) {
                    $item->id_payroll = $slip->id_payroll;
                    $item->penuh = (int) $slip->jumlah_hari_penuh;
                    $item->setengah = (int) $slip->jumlah_setengah_hari;
                    $item->upah = (float) $slip->total_upah;
                    $item->komisi = (float) $slip->total_komisi;
                    $item->potongan = (float) $slip->potongan;
                    $item->total_gaji = (float) $slip->total_gaji;
                    $item->status_bayar = $slip->status_bayar;
                }

                return $item;
            });

        }

        return view('owner.penggajian.index', compact(
            'daftarKaryawan',
            'hasil',
            'mulai',
            'selesai',
            'idKaryawan',
            'sudahHitung'
        ));
    }

public function store(Request $request): RedirectResponse
{
    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    // 1. Validasi data yang dikirim dari form
    $validated = $request->validate([
        'id_karyawan' => [
            'required',
            'integer',
            Rule::exists('karyawan', 'id_karyawan'),
        ],
        'periode_mulai' => [
            'required',
            'date_format:Y-m-d',
        ],
        'periode_selesai' => [
            'required',
            'date_format:Y-m-d',
            'after_or_equal:periode_mulai',
        ],
        'potongan' => [
            'required',
            'numeric',
            'min:0',
            'max:9999999999.99',
        ],
    ]);

    $id = $validated['id_karyawan'];
    $mulai = $validated['periode_mulai'];
    $selesai = $validated['periode_selesai'];
    $potongan = round((float) $validated['potongan'], 2);

    DB::transaction(function () use (
        $id,
        $mulai,
        $selesai,
        $potongan
    ) {

        // 2. Cegah slip gaji ganda
        $sudahAda = DB::table('payroll')
            ->where('id_karyawan', $id)
            ->where('periode_mulai', $mulai)
            ->where('periode_selesai', $selesai)
            ->exists();

        if ($sudahAda) {
            throw ValidationException::withMessages([
                'id_karyawan' =>
                    'Slip gaji karyawan untuk periode ini sudah tersimpan.',
            ]);
        }

        // 3. Ambil tarif asli dari database
        $karyawan = DB::table('karyawan')
            ->where('id_karyawan', $id)
            ->first();

        abort_if($karyawan === null, 404);

        // 4. Hitung jumlah kehadiran
        $absensi = DB::table('absensi')
            ->where('id_karyawan', $id)
            ->whereBetween('tanggal', [$mulai, $selesai])
            ->selectRaw("
                SUM(CASE
                    WHEN status_kehadiran = 'Hadir'
                    AND jenis_hari = 'Penuh'
                    THEN 1 ELSE 0
                END) AS hari_penuh
            ")
            ->selectRaw("
                SUM(CASE
                    WHEN status_kehadiran = 'Hadir'
                    AND jenis_hari = 'Setengah'
                    THEN 1 ELSE 0
                END) AS setengah_hari
            ")
            ->first();

        $penuh = (int) ($absensi->hari_penuh ?? 0);
        $setengah = (int) ($absensi->setengah_hari ?? 0);

        // 5. Hitung total upah
        $totalUpah = round(
            ($penuh * (float) $karyawan->tarif_harian) +
            ($setengah * (float) $karyawan->tarif_setengah_hari),
            2
        );

        // 6. Hitung komisi order Completed
        $totalKomisi = round((float) DB::table('penugasan as p')
            ->join('orders as o', 'p.id_order', '=', 'o.id_order')
            ->where('p.id_karyawan', $id)
            ->where('o.status_pengerjaan', 'Completed')
            ->whereBetween('o.waktu_mulai', [
                $mulai . ' 00:00:00',
                $selesai . ' 23:59:59',
            ])
            ->sum('p.komisi'), 2);

        // 7. Validasi agar gaji tidak negatif
        $gajiKotor = round($totalUpah + $totalKomisi, 2);

        if ($potongan > $gajiKotor) {
            throw ValidationException::withMessages([
                'potongan' =>
                    'Potongan tidak boleh melebihi upah dan komisi.',
            ]);
        }

        $totalGaji = round($gajiKotor - $potongan, 2);

        // 8. Simpan slip ke tabel payroll
        DB::table('payroll')->insert([
            'id_karyawan' => $id,
            'periode_mulai' => $mulai,
            'periode_selesai' => $selesai,
            'jumlah_hari_penuh' => $penuh,
            'jumlah_setengah_hari' => $setengah,
            'total_upah' => $totalUpah,
            'total_komisi' => $totalKomisi,
            'potongan' => $potongan,
            'total_gaji' => $totalGaji,
            'status_bayar' => 'Belum Dibayar',
            'tanggal_bayar' => null,
        ]);
    });

    return redirect()
        ->route('owner.penggajian.index', [
            'hitung' => '1',
            'periode_mulai' => $mulai,
            'periode_selesai' => $selesai,
        ])
        ->with('success', 'Slip gaji berhasil disimpan!');
}

// Menandai gaji dibayar dan mencatat kas keluar
public function bayar(
    Request $request,
    int $id_payroll
): RedirectResponse {

    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    // Jalankan perubahan gaji dan kas dalam satu transaksi
    $slip = DB::transaction(function () use ($id_payroll) {

        // Ambil slip dan kunci baris selama transaksi
        $slip = DB::table('payroll')
            ->where('id_payroll', $id_payroll)
            ->lockForUpdate()
            ->first();

        abort_if($slip === null, 404);

        // Cegah pembayaran ganda
        if ($slip->status_bayar === 'Dibayar') {
            throw ValidationException::withMessages([
                'payroll' => 'Slip gaji ini sudah dibayar.',
            ]);
        }

        // Ambil kategori pengeluaran Gaji
        $kategori = DB::table('kategori_kas')
            ->where('nama_kategori', 'Gaji')
            ->where('jenis', 'Keluar')
            ->first();

        if (!$kategori) {
            throw ValidationException::withMessages([
                'payroll' =>
                    'Kategori kas Gaji (Keluar) belum tersedia.',
            ]);
        }

        // Pastikan belum ada transaksi kas untuk slip ini
        $kasSudahAda = DB::table('kas_transaksi')
            ->where('id_payroll', $id_payroll)
            ->exists();

        if ($kasSudahAda) {
            throw ValidationException::withMessages([
                'payroll' =>
                    'Transaksi kas untuk slip ini sudah tercatat.',
            ]);
        }

        if ((float) $slip->total_gaji < 0) {
            throw ValidationException::withMessages([
                'payroll' => 'Total gaji tidak valid.',
            ]);
        }

        // Catat pengeluaran ke Buku Kas
        DB::table('kas_transaksi')->insert([
            'id_kategori' => $kategori->id_kategori,
            'id_order' => null,
            'id_payroll' => $slip->id_payroll,
            'tanggal' => now(),
            'nominal' => $slip->total_gaji,
            'keterangan' =>
                'Pembayaran gaji periode ' .
                $slip->periode_mulai . ' s/d ' .
                $slip->periode_selesai,
            'foto_nota' => null,
        ]);

        // Ubah status slip menjadi Dibayar
        DB::table('payroll')
            ->where('id_payroll', $id_payroll)
            ->update([
                'status_bayar' => 'Dibayar',
                'tanggal_bayar' => now()->toDateString(),
            ]);

        return $slip;
    });

    return redirect()
        ->route('owner.penggajian.index', [
            'hitung' => '1',
            'periode_mulai' => $slip->periode_mulai,
            'periode_selesai' => $slip->periode_selesai,
            'id_karyawan' => $slip->id_karyawan,
        ])
        ->with('success', 'Gaji berhasil dibayar dan dicatat ke Buku Kas!');
}
}