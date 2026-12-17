<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        // Ambil pengguna yang sedang login
        $user = Auth::user();

        // Periksa akun Admin yang dinonaktifkan
        if (
            $user &&
            $user->role === 'Admin' &&
            $user->status_aktif !== 'Aktif'
        ) {

            // Keluarkan Admin dari sistem
            Auth::logout();

            // Hapus sesi login
            $request->session()->invalidate();

            // Buat token CSRF baru
            $request->session()->regenerateToken();

            // Kembali ke halaman login
            return redirect()
                ->route('login')
                ->withErrors([
                    'username' => 'Akun Anda telah dinonaktifkan. Hubungi Owner.'
                ]);
        }

        // Akun diizinkan melanjutkan permintaan
        return $next($request);
    }
}