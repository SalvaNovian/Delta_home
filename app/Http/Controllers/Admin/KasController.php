<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class KasController extends Controller
{
    // Menampilkan pembayaran dan riwayat kas masuk
    public function index(Request $request): View
    {
        abort_unless($request->user()?->role === 'Admin', 403);

        // Total pembayaran yang sudah masuk per order
        $rekapPembayaran = DB::table('kas_transaksi as kt')
            ->join(
                'kategori_kas as kk',
                'kt.id_kategori',
                '=',
                'kk.id_kategori'
            )
            ->where('kk.jenis', 'Masuk')
            ->whereNotNull('kt.id_order')
            ->select('kt.id_order')
            ->selectRaw('SUM(kt.nominal) AS total_dibayar')
            ->groupBy('kt.id_order');

        // Daftar order beserta total pembayaran
        $orders = DB::table('orders as o')
            ->leftJoinSub(
                $rekapPembayaran,
                'pembayaran',
                function ($join) {
                    $join->on(
                        'o.id_order',
                        '=',
                        'pembayaran.id_order'
                    );
                }
            )
            ->select(
                'o.id_order',
                'o.nama_pelanggan',
                'o.total_harga',
                'o.status_bayar'
            )
            ->selectRaw(
                'COALESCE(pembayaran.total_dibayar, 0) AS total_dibayar'
            )
            ->orderByDesc('o.id_order')
            ->paginate(10);

        // Sepuluh transaksi pembayaran terbaru
        $riwayat = DB::table('kas_transaksi as kt')
            ->join(
                'kategori_kas as kk',
                'kt.id_kategori',
                '=',
                'kk.id_kategori'
            )
            ->join(
                'orders as o',
                'kt.id_order',
                '=',
                'o.id_order'
            )
            ->where('kk.jenis', 'Masuk')
            ->select(
                'kt.id_kas',
                'kt.tanggal',
                'kt.nominal',
                'kt.keterangan',
                'kk.nama_kategori',
                'o.id_order',
                'o.nama_pelanggan'
            )
            ->orderByDesc('kt.tanggal')
            ->orderByDesc('kt.id_kas')
            ->limit(10)
            ->get();

// Kategori pengeluaran operasional
$kategoriPengeluaran = DB::table('kategori_kas')
    ->where('jenis', 'Keluar')
    ->whereIn('nama_kategori', [
        'Chemical',
        'BBM',
        'Servis Alat',
        'Lain-lain'
    ])
    ->orderBy('nama_kategori')
    ->get();

    // Riwayat pengeluaran operasional terbaru
    $riwayatPengeluaran = DB::table('kas_transaksi as kt')
        ->join(
            'kategori_kas as kk',
            'kt.id_kategori',
            '=',
            'kk.id_kategori'
        )
        ->where('kk.jenis', 'Keluar')
        ->whereIn('kk.nama_kategori', [
            'Chemical',
            'BBM',
            'Servis Alat',
            'Lain-lain'
        ])
        ->select(
            'kt.id_kas',
            'kt.tanggal',
            'kt.nominal',
            'kt.keterangan',
            'kt.foto_nota',
            'kk.nama_kategori'
        )
        ->orderByDesc('kt.tanggal')
        ->orderByDesc('kt.id_kas')
        ->limit(10)
        ->get();

        return view('admin.kas.index', compact(
            'orders',
            'riwayat',
            'kategoriPengeluaran',
            'riwayatPengeluaran'
        ));
    }

    // Mencatat pembayaran DP atau pelunasan
    public function bayar(
        Request $request,
        int $id_order
    ): RedirectResponse {

        abort_unless($request->user()?->role === 'Admin', 403);

        $data = $request->validate([
            'nominal' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
                'max:9999999999.99'
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:500'
            ],
        ]);

        $pesan = DB::transaction(function () use ($data, $id_order) {

            // Kunci order agar pembayaran tidak berbenturan
            $order = DB::table('orders')
                ->where('id_order', $id_order)
                ->lockForUpdate()
                ->first();

            abort_if($order === null, 404);

            // Ambil pembayaran sebelumnya
            $totalDibayar = DB::table('kas_transaksi as kt')
                ->join(
                    'kategori_kas as kk',
                    'kt.id_kategori',
                    '=',
                    'kk.id_kategori'
                )
                ->where('kt.id_order', $id_order)
                ->where('kk.jenis', 'Masuk')
                ->sum('kt.nominal');

            // Bandingkan dalam satuan sen agar presisi
            $hargaSen = (int) round(
                (float) $order->total_harga * 100
            );

            $dibayarSen = (int) round(
                (float) $totalDibayar * 100
            );

            $nominalSen = (int) round(
                (float) $data['nominal'] * 100
            );

            $sisaSen = $hargaSen - $dibayarSen;

            // Jangan terima pembayaran order yang sudah lunas
            if ($sisaSen <= 0) {
                throw ValidationException::withMessages([
                    'nominal' => 'Order ini sudah lunas.',
                ]);
            }

            // Jangan terima nominal melebihi tagihan
            if ($nominalSen > $sisaSen) {
                throw ValidationException::withMessages([
                    'nominal' =>
                        'Nominal pembayaran melebihi sisa tagihan.'
                ]);
            }

            // Menentukan kategori berdasarkan sisa tagihan
            $namaKategori = $nominalSen === $sisaSen
                ? 'Pelunasan Jasa'
                : 'DP Jasa';

            $kategori = DB::table('kategori_kas')
                ->where('nama_kategori', $namaKategori)
                ->where('jenis', 'Masuk')
                ->first();

            if (!$kategori) {
                throw ValidationException::withMessages([
                    'nominal' =>
                        'Kategori kas "' . $namaKategori .
                        '" belum ditemukan. Periksa data kategori kas.'
                ]);
            }

            // Keterangan transaksi
            $keterangan = 'Pembayaran ' . $namaKategori .
                ' untuk Order #' . $id_order;

            if (!empty($data['keterangan'])) {
                $keterangan .= ' - ' . $data['keterangan'];
            }

            // Simpan kas masuk
            DB::table('kas_transaksi')->insert([
                'id_kategori' => $kategori->id_kategori,
                'id_order' => $id_order,
                'id_payroll' => null,
                'tanggal' => now(),
                'nominal' => number_format(
                    $nominalSen / 100,
                    2,
                    '.',
                    ''
                ),
                'keterangan' => $keterangan,
                'foto_nota' => null,
            ]);

            // Hitung status bayar terbaru
            $totalBaruSen = $dibayarSen + $nominalSen;

            $statusBayar = $totalBaruSen >= $hargaSen
                ? 'Lunas'
                : 'DP';

            // Perbarui status pembayaran order
            DB::table('orders')
                ->where('id_order', $id_order)
                ->update([
                    'status_bayar' => $statusBayar,
                ]);

            return $statusBayar === 'Lunas'
                ? 'Pelunasan order berhasil dicatat!'
                : 'Pembayaran DP berhasil dicatat!';

        }, 3);

        return redirect()
            ->route('admin.kas.index')
            ->with('success', $pesan);
    }

// Menyimpan pengeluaran operasional
public function storePengeluaran(
    Request $request
): RedirectResponse {

    abort_unless(
        $request->user()?->role === 'Admin',
        403
    );

    // 1. Validasi input
    $data = $request->validate([
        'id_kategori' => [
            'required',
            'integer'
        ],
        'tanggal' => [
            'required',
            'date'
        ],
        'nominal' => [
            'required',
            'numeric',
            'decimal:0,2',
            'min:0.01',
            'max:9999999999.99'
        ],
        'keterangan' => [
            'required',
            'string',
            'max:2000'
        ],
        'foto_nota' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120'
        ],
    ]);

    // 2. Pastikan kategori benar-benar pengeluaran
    // dan bukan kategori Gaji milik Owner
    $kategori = DB::table('kategori_kas')
        ->where('id_kategori', $data['id_kategori'])
        ->where('jenis', 'Keluar')
        ->whereIn('nama_kategori', [
            'Chemical',
            'BBM',
            'Servis Alat',
            'Lain-lain'
        ])
        ->first();

    if (!$kategori) {
        throw ValidationException::withMessages([
            'id_kategori' =>
                'Kategori pengeluaran tidak valid.',
        ]);
    }

    // 3. Upload nota ke penyimpanan privat
    $pathNota = null;

    if ($request->hasFile('foto_nota')) {
        $pathNota = $request
            ->file('foto_nota')
            ->store('kas/nota', 'local');
    }

    // 4. Simpan transaksi
    try {
        DB::table('kas_transaksi')->insert([
            'id_kategori' => $kategori->id_kategori,
            'id_order' => null,
            'id_payroll' => null,
            'tanggal' => \Carbon\Carbon::parse(
                $data['tanggal']
            )->format('Y-m-d H:i:s'),
            'nominal' => $data['nominal'],
            'keterangan' => $data['keterangan'],
            'foto_nota' => $pathNota,
        ]);

    } catch (\Throwable $e) {

        // Hapus file jika transaksi gagal disimpan
        if ($pathNota) {
            Storage::disk('local')->delete($pathNota);
        }

        throw $e;
    }

    return redirect()
        ->route('admin.kas.index')
        ->with(
            'success',
            'Pengeluaran operasional berhasil dicatat!'
        );
}


// Mengunduh foto nota pengeluaran
public function downloadNota(
    Request $request,
    int $id_kas
) {
    abort_unless(
        $request->user()?->role === 'Admin',
        403
    );

    $nota = DB::table('kas_transaksi as kt')
        ->join(
            'kategori_kas as kk',
            'kt.id_kategori',
            '=',
            'kk.id_kategori'
        )
        ->where('kt.id_kas', $id_kas)
        ->where('kk.jenis', 'Keluar')
        ->whereIn('kk.nama_kategori', [
            'Chemical',
            'BBM',
            'Servis Alat',
            'Lain-lain'
        ])
        ->select('kt.foto_nota')
        ->first();

    abort_if(
        !$nota ||
        !$nota->foto_nota ||
        !Storage::disk('local')->exists(
            $nota->foto_nota ?? ''
        ),
        404
    );

    return Storage::disk('local')
        ->download($nota->foto_nota);
}
}