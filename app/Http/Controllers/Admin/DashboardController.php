<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(
            $request->user()?->role === 'Admin',
            403
        );

        $hariIni = now()->toDateString();

        // Ringkasan operasional
        $orderHariIni = DB::table('orders')
            ->whereDate('waktu_mulai', $hariIni)
            ->count();

        $orderProses = DB::table('orders')
            ->where('status_pengerjaan', 'On Progress')
            ->count();

        $karyawanHadir = DB::table('absensi')
            ->where('tanggal', $hariIni)
            ->where('status_kehadiran', 'Hadir')
            ->count();

        $belumLunas = DB::table('orders')
            ->where('status_bayar', '!=', 'Lunas')
            ->count();

        // Jadwal order hari ini
        $jadwal = DB::table('orders')
            ->whereDate('waktu_mulai', $hariIni)
            ->orderBy('waktu_mulai')
            ->get();

        // Daftar petugas untuk setiap order
        $tim = DB::table('penugasan as p')
            ->join(
                'karyawan as k',
                'p.id_karyawan',
                '=',
                'k.id_karyawan'
            )
            ->whereIn(
                'p.id_order',
                $jadwal->pluck('id_order')
            )
            ->select('p.id_order')
            ->selectRaw(
                'GROUP_CONCAT(k.nama_karyawan SEPARATOR ", ") AS nama_tim'
            )
            ->groupBy('p.id_order')
            ->pluck('nama_tim', 'id_order');

        return view('admin.dashboard', compact(
            'orderHariIni',
            'orderProses',
            'karyawanHadir',
            'belumLunas',
            'jadwal',
            'tim'
        ));
    }
}