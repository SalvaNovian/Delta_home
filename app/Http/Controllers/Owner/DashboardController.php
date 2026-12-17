<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\KasTransaksi;
use App\Models\Order;
use App\Models\Penugasan;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = Carbon::now();
        $bulanIni = $now->month;
        $tahunIni = $now->year;
        $bulanLalu = $now->copy()->subMonth();

        // 1. Empat Kartu Statistik
        $totalOrder = Order::count();
        $orderBulanIni = Order::whereMonth('created_at', $bulanIni)->whereYear('created_at', $tahunIni)->count();
        $orderBulanLalu = Order::whereMonth('created_at', $bulanLalu->month)->whereYear('created_at', $bulanLalu->year)->count();
        $pctOrder = $this->hitungPersentase($orderBulanIni, $orderBulanLalu);

        $totalKaryawan = Karyawan::where('status_kerja', 'Aktif')->count();

        $totalPendapatan = (float) KasTransaksi::whereHas('kategori', fn ($q) => $q->where('jenis', 'Masuk'))
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('nominal');

        $pendapatanBulanLalu = (float) KasTransaksi::whereHas('kategori', fn ($q) => $q->where('jenis', 'Masuk'))
            ->whereMonth('tanggal', $bulanLalu->month)
            ->whereYear('tanggal', $bulanLalu->year)
            ->sum('nominal');
        $pctPendapatan = $this->hitungPersentase($totalPendapatan, $pendapatanBulanLalu);

        $totalPengeluaran = (float) KasTransaksi::whereHas('kategori', fn ($q) => $q->where('jenis', 'Keluar'))
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('nominal');

        $pengeluaranBulanLalu = (float) KasTransaksi::whereHas('kategori', fn ($q) => $q->where('jenis', 'Keluar'))
            ->whereMonth('tanggal', $bulanLalu->month)
            ->whereYear('tanggal', $bulanLalu->year)
            ->sum('nominal');
        $pctPengeluaran = $this->hitungPersentase($totalPengeluaran, $pengeluaranBulanLalu);

        // 2. Kalender Order Layanan (dikelompokkan per tanggal Y-m-d)
        $calendarOrders = Order::query()
            ->select(['id_order', 'nama_pelanggan', 'lokasi_pengerjaan', 'waktu_mulai', 'waktu_selesai', 'status_pengerjaan'])
            ->orderBy('waktu_mulai')
            ->get()
            ->groupBy(fn (Order $order) => $order->waktu_mulai->format('Y-m-d'))
            ->map(fn ($items) => $items->map(fn (Order $o) => [
                'id_order' => $o->id_order,
                'nama_pelanggan' => $o->nama_pelanggan,
                'lokasi_pengerjaan' => $o->lokasi_pengerjaan,
                'jam' => $o->waktu_mulai->format('H:i').' - '.$o->waktu_selesai->format('H:i'),
                'status' => $o->status_pengerjaan,
            ])->values());

        // 3. Ketersediaan Karyawan (maksimal 4 agar card rapi)
        $sedangBertugasIds = Penugasan::query()
            ->where('waktu_mulai', '<=', $now)
            ->where('waktu_selesai', '>=', $now)
            ->pluck('id_karyawan')
            ->unique()
            ->all();

        $absensiHariIni = Absensi::query()
            ->whereDate('tanggal', $now->toDateString())
            ->pluck('status_kehadiran', 'id_karyawan')
            ->all();

        $karyawanList = Karyawan::query()
            ->where('status_kerja', 'Aktif')
            ->orderBy('nama_karyawan')
            ->limit(4)
            ->get()
            ->map(function (Karyawan $karyawan) use ($sedangBertugasIds, $absensiHariIni) {
                if (in_array($karyawan->id_karyawan, $sedangBertugasIds, true)) {
                    $status = 'Bertugas';
                    $badgeClass = 'status-bertugas';
                } elseif (isset($absensiHariIni[$karyawan->id_karyawan])) {
                    $kehadiran = $absensiHariIni[$karyawan->id_karyawan];
                    if (in_array($kehadiran, ['Izin', 'Sakit', 'Cuti', 'Alpha'], true)) {
                        $status = 'Tidak Tersedia';
                        $badgeClass = 'status-tidak-tersedia';
                    } else {
                        $status = 'Tersedia';
                        $badgeClass = 'status-tersedia';
                    }
                } else {
                    $status = 'Belum Dikonfirmasi';
                    $badgeClass = 'status-belum';
                }

                return [
                    'nama' => $karyawan->nama_karyawan,
                    'posisi' => $karyawan->posisi,
                    'inisial' => mb_strtoupper(mb_substr($karyawan->nama_karyawan, 0, 1)),
                    'status' => $status,
                    'badge_class' => $badgeClass,
                ];
            });

        // 4. Grafik Pendapatan & Pengeluaran (6 bulan terakhir termasuk bulan berjalan)
        $namaBulanId = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $chartLabels = [];
        $chartPendapatan = [];
        $chartPengeluaran = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = $now->copy()->subMonths($i);
            $chartLabels[] = $namaBulanId[$bulan->month];

            $chartPendapatan[] = (float) KasTransaksi::whereHas('kategori', fn ($q) => $q->where('jenis', 'Masuk'))
                ->whereMonth('tanggal', $bulan->month)
                ->whereYear('tanggal', $bulan->year)
                ->sum('nominal');

            $chartPengeluaran[] = (float) KasTransaksi::whereHas('kategori', fn ($q) => $q->where('jenis', 'Keluar'))
                ->whereMonth('tanggal', $bulan->month)
                ->whereYear('tanggal', $bulan->year)
                ->sum('nominal');
        }

        // 5. Tugas Menunggu (dari kondisi nyata database)
        $orderPendingCount = Order::where('status_pengerjaan', 'Pending')->count();
        $orderTanpaPenugasanCount = Order::doesntHave('penugasan')->count();
        $orderBelumLunasCount = Order::whereIn('status_bayar', ['Belum Bayar', 'DP'])->count();

        // 6. Transaksi Terbaru (maksimal 5)
        $transaksiTerbaru = KasTransaksi::with('kategori')
            ->orderByDesc('tanggal')
            ->orderByDesc('id_kas')
            ->limit(5)
            ->get();

        return view('owner.dashboard', compact(
            'totalOrder',
            'pctOrder',
            'totalKaryawan',
            'totalPendapatan',
            'pctPendapatan',
            'totalPengeluaran',
            'pctPengeluaran',
            'calendarOrders',
            'karyawanList',
            'chartLabels',
            'chartPendapatan',
            'chartPengeluaran',
            'orderPendingCount',
            'orderTanpaPenugasanCount',
            'orderBelumLunasCount',
            'transaksiTerbaru'
        ));
    }

    private function hitungPersentase(float|int $sekarang, float|int $lalu): ?float
    {
        if ($lalu <= 0) {
            return null;
        }

        return round((($sekarang - $lalu) / $lalu) * 100, 1);
    }
}
