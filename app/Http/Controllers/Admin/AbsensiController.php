<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    // Menampilkan daftar absensi
    public function index(Request $request): View
    {
        abort_unless(
            $request->user()?->role === 'Admin',
            403
        );

        $filter = $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $tanggal = $filter['tanggal'] ?? now()->toDateString();

        // Ambil karyawan aktif beserta absensi tanggal terpilih
        $karyawan = DB::table('karyawan as k')
            ->leftJoin('absensi as a', function ($join) use ($tanggal) {
                $join->on('k.id_karyawan', '=', 'a.id_karyawan')
                    ->where('a.tanggal', '=', $tanggal);
            })
            ->where('k.status_kerja', 'Aktif')
            ->select(
                'k.id_karyawan',
                'k.nama_karyawan',
                'k.posisi',
                'a.status_kehadiran',
                'a.jam_checkin',
                'a.jam_checkout',
                'a.jenis_hari',
                'a.keterangan'
            )
            ->orderBy('k.nama_karyawan')
            ->get();

        return view('admin.absensi.index', compact(
            'karyawan',
            'tanggal'
        ));
    }

    // Menyimpan atau memperbarui absensi
    public function store(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()?->role === 'Admin',
            403
        );

        $validated = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'absensi' => ['required', 'array', 'min:1'],
            'absensi.*.status_kehadiran' => [
                'required',
                'in:Hadir,Izin,Sakit,Cuti,Alpha'
            ],
            'absensi.*.jam_checkin' => [
                'nullable', 'date_format:H:i'
            ],
            'absensi.*.jam_checkout' => [
                'nullable', 'date_format:H:i'
            ],
            'absensi.*.jenis_hari' => [
                'nullable', 'in:Penuh,Setengah'
            ],
            'absensi.*.keterangan' => [
                'nullable', 'string', 'max:255'
            ],
        ]);

        $tanggal = $validated['tanggal'];
        $dataAbsensi = $validated['absensi'];
        $ids = array_keys($dataAbsensi);

        // Pastikan semua ID adalah karyawan aktif yang valid
        foreach ($ids as $id) {
            if (!ctype_digit((string) $id)) {
                throw ValidationException::withMessages([
                    'absensi' => 'ID karyawan tidak valid.',
                ]);
            }
        }

        $jumlahValid = DB::table('karyawan')
            ->whereIn('id_karyawan', $ids)
            ->where('status_kerja', 'Aktif')
            ->count();

        if ($jumlahValid !== count($ids)) {
            throw ValidationException::withMessages([
                'absensi' => 'Ada karyawan yang tidak valid atau tidak aktif.',
            ]);
        }

        // Validasi tambahan untuk karyawan hadir
        foreach ($dataAbsensi as $id => $item) {
            if ($item['status_kehadiran'] !== 'Hadir') {
                continue;
            }

            if (
                empty($item['jam_checkin']) ||
                empty($item['jam_checkout']) ||
                empty($item['jenis_hari'])
            ) {
                throw ValidationException::withMessages([
                    'absensi' =>
                        'Karyawan hadir wajib memiliki jam masuk, jam pulang, dan jenis hari.',
                ]);
            }

            if ($item['jam_checkout'] <= $item['jam_checkin']) {
                throw ValidationException::withMessages([
                    'absensi' =>
                        'Jam pulang harus lebih akhir dari jam masuk.',
                ]);
            }
        }

        // Simpan semua perubahan dalam satu transaksi
        DB::transaction(function () use ($tanggal, $dataAbsensi) {

            foreach ($dataAbsensi as $id => $item) {

                $hadir = $item['status_kehadiran'] === 'Hadir';

                DB::table('absensi')->updateOrInsert(
                    [
                        'id_karyawan' => (int) $id,
                        'tanggal' => $tanggal,
                    ],
                    [
                        'status_kehadiran' => $item['status_kehadiran'],
                        'jenis_hari' => $hadir
                            ? $item['jenis_hari']
                            : null,
                        'jam_checkin' => $hadir
                            ? $item['jam_checkin']
                            : null,
                        'jam_checkout' => $hadir
                            ? $item['jam_checkout']
                            : null,
                        'keterangan' => $item['keterangan'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('admin.absensi.index', [
                'tanggal' => $tanggal
            ])
            ->with('success', 'Data absensi berhasil disimpan!');
    }
}
