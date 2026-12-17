<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class LayananController extends Controller
{
    // Menampilkan daftar layanan
    public function index(Request $request): View
    {
        // Hanya Owner yang boleh mengakses
        abort_unless(
            $request->user()?->role === 'Owner',
            403
        );

        // Mengambil kata kunci pencarian
        $cari = trim((string) $request->query('cari', ''));

        // Mengambil data layanan
        $layanan = Layanan::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(
                    'nama_layanan',
                    'like',
                    '%' . $cari . '%'
                );
            })
            ->orderBy('nama_layanan', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('owner.data_master.layanan', [
            'layanan' => $layanan,
            'cari' => $cari
        ]);
    }

// Menampilkan form Tambah Layanan
public function create(Request $request): View
{
    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    return view('owner.data_master.layanan_create');
}
// Menyimpan layanan baru ke database
public function store(Request $request): RedirectResponse
{
    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    $validated = $request->validate([
        'nama_layanan' => 'required|string|max:100',
        'kategori' => 'required|in:Pembersihan Tempat,Pembersihan Barang',
        'tarif_jasa' => 'required|numeric|min:0|max:9999999999.99',
        'komisi_standar' => 'required|numeric|min:0|max:99999999.99',
        'status_aktif' => 'required|in:Aktif,Non-Aktif',
    ]);

    $layanan = new Layanan();

    $layanan->nama_layanan = $validated['nama_layanan'];
    $layanan->kategori = $validated['kategori'];
    $layanan->tarif_jasa = $validated['tarif_jasa'];
    $layanan->komisi_standar = $validated['komisi_standar'];
    $layanan->status_aktif = $validated['status_aktif'];

    $layanan->save();

    return redirect()
        ->route('owner.layanan.index')
        ->with('success', 'Data layanan berhasil ditambahkan!');
}

// Menampilkan form Ubah Layanan
public function edit(
    Request $request,
    int $id_layanan
): View {
    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    $layanan = Layanan::findOrFail($id_layanan);

    return view('owner.data_master.layanan_edit', [
        'layanan' => $layanan
    ]);
}
// Menyimpan perubahan data layanan
public function update(
    Request $request,
    int $id_layanan
): RedirectResponse {
    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    $layanan = Layanan::findOrFail($id_layanan);

    $validated = $request->validate([
        'nama_layanan' => 'required|string|max:100',
        'kategori' => 'required|in:Pembersihan Tempat,Pembersihan Barang',
        'tarif_jasa' => 'required|numeric|min:0|max:9999999999.99',
        'komisi_standar' => 'required|numeric|min:0|max:99999999.99',
        'status_aktif' => 'required|in:Aktif,Non-Aktif',
    ]);

    $layanan->nama_layanan = $validated['nama_layanan'];
    $layanan->kategori = $validated['kategori'];
    $layanan->tarif_jasa = $validated['tarif_jasa'];
    $layanan->komisi_standar = $validated['komisi_standar'];
    $layanan->status_aktif = $validated['status_aktif'];

    $layanan->save();

    return redirect()
        ->route('owner.layanan.index')
        ->with('success', 'Data layanan berhasil diperbarui!');
}

// Mengaktifkan dan menonaktifkan layanan
public function updateStatus(
    Request $request,
    int $id_layanan
): RedirectResponse {

    // Hanya Owner yang boleh mengubah status
    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    // Mencari layanan berdasarkan ID
    $layanan = Layanan::findOrFail($id_layanan);

    // Mengubah status ke kebalikannya
    if ($layanan->status_aktif === 'Aktif') {
        $layanan->status_aktif = 'Non-Aktif';
        $pesan = 'Layanan berhasil dinonaktifkan!';
    } else {
        $layanan->status_aktif = 'Aktif';
        $pesan = 'Layanan berhasil diaktifkan!';
    }

    // Menyimpan perubahan
    $layanan->save();

    // Kembali ke halaman Data Layanan
    return redirect()
        ->route('owner.layanan.index')
        ->with('success', $pesan);
}
}