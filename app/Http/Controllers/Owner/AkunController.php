<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AkunController extends Controller
{
    public function index(Request $request): View
    {
        // Hanya Owner yang boleh mengakses halaman
        abort_unless(
            $request->user()?->role === 'Owner',
            403
        );

        // Ambil data akun Owner dan Admin
        $pengguna = DB::table('pengguna')
            ->select(
                'id_pengguna',
                'nama_pengguna',
                'username',
                'role',
                'status_aktif'
            )
            ->orderBy('id_pengguna')
            ->paginate(10);

        return view('owner.kelola_akun.index', [
            'pengguna' => $pengguna
        ]);
    }

// Menampilkan form Tambah Admin
public function create(Request $request): View
{
    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    return view('owner.kelola_akun.create');
}

// Menyimpan akun Admin baru
public function store(Request $request): RedirectResponse
{
    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

        $validated = $request->validate([
            'nama_pengguna' => [
                'required',
                'string',
                'max:100'
            ],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pengguna', 'username')
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],
        ]);

        DB::table('pengguna')->insert([
            'nama_pengguna' => $validated['nama_pengguna'],
            'username' => $validated['username'],
            'password_hash' => Hash::make($validated['password']),
            'role' => 'Admin',
            'status_aktif' => 'Aktif',
        ]);

        return redirect()
            ->route('owner.akun.index')
            ->with('success', 'Akun Admin berhasil ditambahkan!');
    }

// Menampilkan form Ubah Akun Admin
public function edit(
    Request $request,
    int $id_pengguna
): View {

    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    // Hanya akun Admin yang boleh diedit
    $akun = DB::table('pengguna')
        ->where('id_pengguna', $id_pengguna)
        ->where('role', 'Admin')
        ->first();

    abort_if($akun === null, 404);

    return view('owner.kelola_akun.edit', [
        'akun' => $akun
    ]);
}
    // Menyimpan perubahan akun Admin
    public function update(
        Request $request,
        int $id_pengguna
    ): RedirectResponse {

        abort_unless(
            $request->user()?->role === 'Owner',
            403
        );

        // Pastikan akun yang diubah adalah Admin
        $akun = DB::table('pengguna')
            ->where('id_pengguna', $id_pengguna)
            ->where('role', 'Admin')
            ->first();

        abort_if($akun === null, 404);

        // Validasi data
        $validated = $request->validate([
            'nama_pengguna' => [
                'required',
                'string',
                'max:100'
            ],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pengguna', 'username')
                    ->ignore($id_pengguna, 'id_pengguna')
            ],
        ]);

        // Perbarui akun Admin
        DB::table('pengguna')
            ->where('id_pengguna', $id_pengguna)
            ->where('role', 'Admin')
            ->update([
                'nama_pengguna' => $validated['nama_pengguna'],
                'username' => $validated['username'],
            ]);

        return redirect()
            ->route('owner.akun.index')
            ->with('success', 'Data akun Admin berhasil diperbarui!');
    }

// Menampilkan form Reset Password Admin
public function resetPasswordForm(
    Request $request,
    int $id_pengguna
): View {

    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    // Hanya mengambil akun ber-role Admin
    $akun = DB::table('pengguna')
        ->where('id_pengguna', $id_pengguna)
        ->where('role', 'Admin')
        ->first();

    abort_if($akun === null, 404);

    return view('owner.kelola_akun.reset_password', [
        'akun' => $akun
    ]);
}


// Menyimpan Password Baru
public function resetPassword(
    Request $request,
    int $id_pengguna
): RedirectResponse {

    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    // Pastikan akun merupakan Admin
    $akun = DB::table('pengguna')
        ->where('id_pengguna', $id_pengguna)
        ->where('role', 'Admin')
        ->first();

    abort_if($akun === null, 404);

    // Validasi password baru
    $validated = $request->validate([
        'password' => [
            'required',
            'string',
            'min:8',
            'confirmed'
        ],
    ]);

    // Simpan password dalam bentuk hash
    DB::table('pengguna')
        ->where('id_pengguna', $id_pengguna)
        ->where('role', 'Admin')
        ->update([
            'password_hash' => Hash::make(
                $validated['password']
            ),
        ]);

    return redirect()
        ->route('owner.akun.index')
        ->with(
            'success',
            'Password akun Admin berhasil direset!'
        );
}

// Mengaktifkan dan menonaktifkan akun Admin
public function updateStatus(
    Request $request,
    int $id_pengguna
): RedirectResponse {

    // Hanya Owner yang boleh mengubah status akun
    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    // Hanya akun Admin yang boleh diubah statusnya
    $akun = DB::table('pengguna')
        ->where('id_pengguna', $id_pengguna)
        ->where('role', 'Admin')
        ->first();

    abort_if($akun === null, 404);

    // Tentukan status baru
    if ($akun->status_aktif === 'Aktif') {

        $statusBaru = 'Non-Aktif';
        $pesan = 'Akun Admin berhasil dinonaktifkan!';

    } else {

        $statusBaru = 'Aktif';
        $pesan = 'Akun Admin berhasil diaktifkan!';

    }

    // Perbarui status pada database
    DB::table('pengguna')
        ->where('id_pengguna', $id_pengguna)
        ->where('role', 'Admin')
        ->update([
            'status_aktif' => $statusBaru
        ]);

    // Kembali ke halaman Kelola Akun
    return redirect()
        ->route('owner.akun.index')
        ->with('success', $pesan);
}
}
