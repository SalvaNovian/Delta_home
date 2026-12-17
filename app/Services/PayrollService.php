<?php

namespace App\Services;

use App\Models\Karyawan;
use App\Models\KasTransaksi;
use App\Models\KategoriKas;
use App\Models\Order;
use App\Models\Payroll;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    public function hitungTotalUpah(Karyawan $karyawan, int $hariPenuh, int $setengahHari): float
    {
        $upahPenuh = $hariPenuh * (float) $karyawan->tarif_harian;
        $upahSetengah = $setengahHari * (float) $karyawan->tarif_setengah_hari;

        return round($upahPenuh + $upahSetengah, 2);
    }

    public function hitungTotalGaji(float $totalUpah, float $totalKomisi, float $potongan = 0): float
    {
        return max(0, round($totalUpah + $totalKomisi - $potongan, 2));
    }

    /**
     * Menghitung dan membagi rata komisi order ke seluruh petugas ketika order berstatus Completed.
     */
    public function hitungKomisiOrder(Order $order): void
    {
        if ($order->status_pengerjaan !== 'Completed') {
            return;
        }

        $penugasanList = $order->penugasan()->get();
        $jumlahPetugas = $penugasanList->count();

        if ($jumlahPetugas === 0) {
            return;
        }

        $totalKomisiOrder = (float) $order->orderLayanan()
            ->with('layanan')
            ->get()
            ->sum(fn ($item) => (float) ($item->layanan->komisi_standar ?? 0) * $item->qty);

        $komisiPerPetugas = round($totalKomisiOrder / $jumlahPetugas, 2);

        foreach ($penugasanList as $penugasan) {
            $penugasan->update(['komisi' => $komisiPerPetugas]);
        }
    }

    /**
     * Menandai payroll sebagai Dibayar dan mencatat satu transaksi kas keluar kategori Gaji.
     */
    public function tandaiDibayar(Payroll $payroll): Payroll
    {
        return DB::transaction(function () use ($payroll) {
            $lockedPayroll = Payroll::query()
                ->whereKey($payroll->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayroll->status_bayar === 'Dibayar') {
                return $lockedPayroll;
            }

            $lockedPayroll->status_bayar = 'Dibayar';
            $lockedPayroll->tanggal_bayar = now()->toDateString();
            $lockedPayroll->save();

            $sudahAdaKas = KasTransaksi::query()
                ->where('id_payroll', $lockedPayroll->id_payroll)
                ->exists();

            if (! $sudahAdaKas) {
                $kategoriGaji = KategoriKas::query()
                    ->where('nama_kategori', 'Gaji')
                    ->where('jenis', 'Keluar')
                    ->firstOrFail();

                KasTransaksi::create([
                    'id_kategori' => $kategoriGaji->id_kategori,
                    'id_payroll' => $lockedPayroll->id_payroll,
                    'tanggal' => now(),
                    'nominal' => $lockedPayroll->total_gaji,
                    'keterangan' => "Pembayaran gaji karyawan #{$lockedPayroll->id_karyawan} periode {$lockedPayroll->periode_mulai->toDateString()} s/d {$lockedPayroll->periode_selesai->toDateString()}",
                ]);
            }

            return $lockedPayroll;
        });
    }
}
