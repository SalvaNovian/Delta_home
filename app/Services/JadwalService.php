<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\Penugasan;
use Carbon\CarbonInterface;

class JadwalService
{
    /**
     * Memeriksa apakah karyawan memiliki penugasan lain yang waktunya tumpang tindih.
     */
    public function cekBentrokJadwal(
        int $idKaryawan,
        CarbonInterface $waktuMulai,
        CarbonInterface $waktuSelesai,
        ?int $excludeOrderId = null
    ): bool {
        return Penugasan::query()
            ->where('id_karyawan', $idKaryawan)
            ->when($excludeOrderId !== null, fn ($q) => $q->where('id_order', '!=', $excludeOrderId))
            ->where('waktu_mulai', '<', $waktuSelesai)
            ->where('waktu_selesai', '>', $waktuMulai)
            ->exists();
    }

    /**
     * Memeriksa apakah karyawan berhalangan (Izin, Sakit, atau Cuti) pada tanggal tertentu.
     */
    public function cekKaryawanBerhalangan(int $idKaryawan, CarbonInterface $tanggal): bool
    {
        return Absensi::query()
            ->where('id_karyawan', $idKaryawan)
            ->whereDate('tanggal', $tanggal->toDateString())
            ->whereIn('status_kehadiran', ['Izin', 'Sakit', 'Cuti'])
            ->exists();
    }
}
