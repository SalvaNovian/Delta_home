<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KaryawanController extends Controller
{
    // 1. Menampilkan data karyawan
    public function index(Request $request): View
    {
        abort_unless(
            $request->user()?->role === 'Owner',
            403
        );

        $cari = trim((string) $request->query('cari', ''));

        $karyawan = Karyawan::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(
                    'nama_karyawan',
                    'like',
                    '%' . $cari . '%'
                );
            })
            ->orderBy('nama_karyawan', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('owner.data_master.index', [
            'karyawan' => $karyawan,
            'cari' => $cari
        ]);
    }

    // 2. Menampilkan form tambah karyawan
    public function create(Request $request): View
    {
        abort_unless(
            $request->user()?->role === 'Owner',
            403
        );

        return view('owner.data_master.create');
    }

    // 3. Menyimpan data karyawan
    public function store(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()?->role === 'Owner',
            403
        );

        $validated = $request->validate([
            'nama_karyawan' => 'required|string|max:100',
            'posisi' => 'required|string|max:50',
            'no_telepon' => 'required|string|max:15',
            'tarif_harian' => 'required|numeric|min:0|max:9999999999.99',
            'tarif_setengah_hari' => 'required|numeric|min:0|max:9999999999.99',
            'status_kerja' => 'required|in:Aktif,Non-Aktif',
        ]);

        $karyawan = new Karyawan();

        $karyawan->nama_karyawan = $validated['nama_karyawan'];
        $karyawan->posisi = $validated['posisi'];
        $karyawan->no_telepon = $validated['no_telepon'];
        $karyawan->tarif_harian = $validated['tarif_harian'];
        $karyawan->tarif_setengah_hari = $validated['tarif_setengah_hari'];
        $karyawan->status_kerja = $validated['status_kerja'];

        $karyawan->save();

        return redirect()
            ->route('owner.data-master')
            ->with('success', 'Data karyawan berhasil ditambahkan!');
    }

    // 4. Menampilkan form edit karyawan
    public function edit(
        Request $request,
        int $id_karyawan
    ): View {
        abort_unless(
            $request->user()?->role === 'Owner',
            403
        );

        $karyawan = Karyawan::findOrFail($id_karyawan);

        return view('owner.data_master.edit', [
            'karyawan' => $karyawan
        ]);
    }

    // 5. Menyimpan perubahan data karyawan
    public function update(
        Request $request,
        int $id_karyawan
    ): RedirectResponse {
        abort_unless(
            $request->user()?->role === 'Owner',
            403
        );

        $karyawan = Karyawan::findOrFail($id_karyawan);

        $validated = $request->validate([
            'nama_karyawan' => 'required|string|max:100',
            'posisi' => 'required|in:Cleaner Tempat,Cleaner Barang,Teknisi',
            'no_telepon' => 'required|string|max:15',
            'tarif_harian' => 'required|numeric|min:0|max:9999999999.99',
            'tarif_setengah_hari' => 'required|numeric|min:0|max:9999999999.99',
            'status_kerja' => 'required|in:Aktif,Non-Aktif',
        ]);

        $karyawan->nama_karyawan = $validated['nama_karyawan'];
        $karyawan->posisi = $validated['posisi'];
        $karyawan->no_telepon = $validated['no_telepon'];
        $karyawan->tarif_harian = $validated['tarif_harian'];
        $karyawan->tarif_setengah_hari = $validated['tarif_setengah_hari'];
        $karyawan->status_kerja = $validated['status_kerja'];

        $karyawan->save();

        return redirect()
            ->route('owner.data-master')
            ->with('success', 'Data karyawan berhasil diperbarui!');
    }
    public function updateStatus(
        Request $request,
        int $id_karyawan
    ): RedirectResponse {

        abort_unless(
            $request->user()?->role === 'Owner',
            403
        );

        $karyawan = Karyawan::findOrFail($id_karyawan);

        $validated = $request->validate([
            'status_kerja' => 'required|in:Aktif,Non-Aktif'
        ]);

        $karyawan->status_kerja = $validated['status_kerja'];
        $karyawan->save();

        $pesan = $karyawan->status_kerja === 'Aktif'
            ? 'Karyawan berhasil diaktifkan!'
            : 'Karyawan berhasil dinonaktifkan!';

        return redirect()
            ->route('owner.data-master')
            ->with('success', $pesan);
    }
}
