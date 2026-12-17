<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isOwner()
            ? redirect()->route('owner.dashboard')
            : redirect()->route('admin.dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/owner/dashboard', [OwnerDashboardController::class, 'index'])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.dashboard');

Route::get('/admin/dashboard', [
    \App\Http\Controllers\Admin\DashboardController::class,
    'index'
])
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.dashboard');

Route::get('/admin/absensi', [
    \App\Http\Controllers\Admin\AbsensiController::class,
    'index'
])
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.absensi.index');

Route::post('/admin/absensi', [
    \App\Http\Controllers\Admin\AbsensiController::class,
    'store'
])
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.absensi.store');

Route::get('/admin/order', [
    \App\Http\Controllers\Admin\OrderController::class,
    'index'
])
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.order.index');

Route::get('/admin/order/tambah', [
    \App\Http\Controllers\Admin\OrderController::class,
    'create'
])
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.order.create');

Route::post('/admin/order', [
    \App\Http\Controllers\Admin\OrderController::class,
    'store'
])
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.order.store');

Route::patch('/admin/order/{id_order}/status', [
    \App\Http\Controllers\Admin\OrderController::class,
    'updateStatus'
])
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.order.status');

Route::get('/admin/kas', [
    \App\Http\Controllers\Admin\KasController::class,
    'index'
])
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.kas.index');

Route::post('/admin/kas/order/{id_order}/bayar', [
    \App\Http\Controllers\Admin\KasController::class,
    'bayar'
])
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.kas.bayar');

Route::post('/admin/kas/pengeluaran', [
    \App\Http\Controllers\Admin\KasController::class,
    'storePengeluaran'
])
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.kas.pengeluaran.store');

Route::get('/admin/kas/nota/{id_kas}', [
    \App\Http\Controllers\Admin\KasController::class,
    'downloadNota'
])
    ->middleware(['auth', 'role:Admin'])
    ->name('admin.kas.nota');


Route::get('/owner/data-master', [
    \App\Http\Controllers\Owner\KaryawanController::class,
    'index'
])
    ->middleware('auth')
    ->name('owner.data-master');

Route::get('/owner/karyawan/tambah', [
    \App\Http\Controllers\Owner\KaryawanController::class,
    'create'
])
    ->middleware('auth')
    ->name('owner.karyawan.create');

Route::post('/owner/karyawan', [
    \App\Http\Controllers\Owner\KaryawanController::class,
    'store'
])
    ->middleware('auth')
    ->name('owner.karyawan.store');

Route::get('/owner/karyawan/{id_karyawan}/edit', [
    \App\Http\Controllers\Owner\KaryawanController::class,
    'edit'
])
    ->middleware('auth')
    ->name('owner.karyawan.edit');

Route::put('/owner/karyawan/{id_karyawan}', [
    \App\Http\Controllers\Owner\KaryawanController::class,
    'update'
])
    ->middleware('auth')
    ->name('owner.karyawan.update');

Route::patch('/owner/karyawan/{id_karyawan}/status', [
    \App\Http\Controllers\Owner\KaryawanController::class,
    'updateStatus'
])
    ->middleware('auth')
    ->name('owner.karyawan.status');

Route::get('/owner/data-master/layanan', [
    \App\Http\Controllers\Owner\LayananController::class,
    'index'
])
    ->middleware('auth')
    ->name('owner.layanan.index');

Route::get('/owner/layanan/tambah', [
    \App\Http\Controllers\Owner\LayananController::class,
    'create'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.layanan.create');

Route::post('/owner/layanan', [
    \App\Http\Controllers\Owner\LayananController::class,
    'store'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.layanan.store');

Route::get('/owner/layanan/{id_layanan}/edit', [
    \App\Http\Controllers\Owner\LayananController::class,
    'edit'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.layanan.edit');

Route::put('/owner/layanan/{id_layanan}', [
    \App\Http\Controllers\Owner\LayananController::class,
    'update'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.layanan.update');

Route::patch('/owner/layanan/{id_layanan}/status', [
    \App\Http\Controllers\Owner\LayananController::class,
    'updateStatus'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.layanan.status');

Route::get(
    '/owner/kelola-akun',
    [\App\Http\Controllers\Owner\AkunController::class, 'index']
)
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.akun.index');

Route::get('/owner/kelola-akun/tambah', [
    \App\Http\Controllers\Owner\AkunController::class,
    'create'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.akun.create');

Route::post('/owner/kelola-akun', [
    \App\Http\Controllers\Owner\AkunController::class,
    'store'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.akun.store');

Route::get('/owner/kelola-akun/{id_pengguna}/edit', [
    \App\Http\Controllers\Owner\AkunController::class,
    'edit'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.akun.edit');

Route::put('/owner/kelola-akun/{id_pengguna}', [
    \App\Http\Controllers\Owner\AkunController::class,
    'update'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.akun.update');

Route::get('/owner/kelola-akun/{id_pengguna}/reset-password', [
    \App\Http\Controllers\Owner\AkunController::class,
    'resetPasswordForm'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.akun.password.edit');

Route::put('/owner/kelola-akun/{id_pengguna}/reset-password', [
    \App\Http\Controllers\Owner\AkunController::class,
    'resetPassword'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.akun.password.update');

Route::patch('/owner/kelola-akun/{id_pengguna}/status', [
    \App\Http\Controllers\Owner\AkunController::class,
    'updateStatus'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.akun.status');

Route::get('/owner/penggajian', [
    \App\Http\Controllers\Owner\PenggajianController::class,
    'index'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.penggajian.index');

Route::post('/owner/penggajian/simpan', [
    \App\Http\Controllers\Owner\PenggajianController::class,
    'store'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.penggajian.store');

Route::patch('/owner/penggajian/{id_payroll}/bayar', [
    \App\Http\Controllers\Owner\PenggajianController::class,
    'bayar'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.penggajian.bayar');

Route::get('/owner/penggajian/slip/{id_payroll}/pdf', [
    \App\Http\Controllers\Owner\PenggajianController::class,
    'cetakPdf'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.penggajian.pdf');

Route::get('/owner/buku-kas', [
    \App\Http\Controllers\Owner\BukuKasController::class,
    'index'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.buku-kas.index');

Route::get('/owner/buku-kas/export/pdf', [
    \App\Http\Controllers\Owner\BukuKasController::class,
    'exportPdf'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.buku-kas.pdf');

Route::get('/owner/buku-kas/{id_kas}/nota', [
    \App\Http\Controllers\Owner\BukuKasController::class,
    'lihatNota'
])
    ->middleware(['auth', 'role:Owner'])
    ->name('owner.buku-kas.nota');
