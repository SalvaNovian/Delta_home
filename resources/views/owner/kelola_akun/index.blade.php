@extends('layouts.owner')

@section('title', 'Kelola Akun')

@push('styles')
<style>
    .akun-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .akun-card {
        background: #fff;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
        margin-bottom: 24px;
    }

    .akun-table th {
        background: #edf4ff;
        color: #334155;
        font-size: 13px;
        padding: 15px;
        white-space: nowrap;
    }

    .akun-table td {
        padding: 15px;
        vertical-align: middle;
        font-size: 13px;
    }

    .akun-table tbody tr:hover {
        background: #f8fbff;
    }

    @media (max-width: 768px) {
        .akun-header, .akun-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="akun-header">
    <div>
        <h2 class="fw-bold mb-2">Kelola Akun Pengguna</h2>
        <p class="text-secondary mb-0">
            Kelola akun Admin dan pantau hak akses
        </p>
    </div>

    <span class="badge bg-white text-primary border rounded-pill px-4 py-2">
        Owner
    </span>
</div>

{{-- PESAN BERHASIL --}}
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- DAFTAR AKUN --}}
<div class="akun-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-people text-primary me-2"></i>
            Daftar Akun
        </h5>

        <a href="{{ route('owner.akun.create') }}"
        class="btn btn-primary rounded-3 px-3">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Admin

        </a>
    </div>

    <div class="table-responsive">
        <table class="table akun-table align-middle">

            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pengguna as $akun)

                    <tr>
                        <td class="fw-semibold">
                            {{ $akun->nama_pengguna }}
                        </td>

                        <td>
                            {{ $akun->username }}
                        </td>

                        <td>
                            @if ($akun->role === 'Owner')
                                <span class="badge bg-primary-subtle text-primary">
                                    Owner
                                </span>
                            @else
                                <span class="badge bg-info-subtle text-info-emphasis">
                                    Admin
                                </span>
                            @endif
                        </td>

                        <td>
                            @if ($akun->status_aktif === 'Aktif')
                                <span class="badge bg-success-subtle text-success">
                                    Aktif
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">
                                    Non-Aktif
                                </span>
                            @endif
                        </td>

                        <td>
                            @if ($akun->role === 'Owner')

                                <button class="btn btn-sm btn-outline-primary" disabled>
                                    Ubah Kata Sandi
                                </button>

                            @else

                                <div class="d-flex flex-wrap gap-2">
        
                                    <a href="{{ route('owner.akun.edit', $akun->id_pengguna) }}"
                                    class="btn btn-sm btn-outline-primary">

                                        <i class="bi bi-pencil-square me-1"></i>
                                        Ubah
                                    </a>
                                    
                                    <a href="{{ route('owner.akun.password.edit', $akun->id_pengguna) }}"
                                    class="btn btn-sm btn-outline-warning">

                                        <i class="bi bi-key me-1"></i>
                                        Reset Password
                                    </a> 
                                    {{-- TOMBOL AKTIFKAN / NONAKTIFKAN ADMIN --}}
                                    <form
                                        action="{{ route('owner.akun.status', $akun->id_pengguna) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin mengubah status akun Admin ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        @if ($akun->status_aktif === 'Aktif')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">

                                                <i class="bi bi-person-x me-1"></i>
                                                Nonaktifkan

                                            </button>

                                        @else

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-success">

                                                <i class="bi bi-person-check me-1"></i>
                                                Aktifkan
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada data akun.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-3">
        {{ $pengguna->links('pagination::bootstrap-5') }}
    </div>

</div>

{{-- INFORMASI HAK AKSES --}}
<div class="akun-card">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-shield-check text-primary me-2"></i>
        Hak Akses Pengguna
    </h5>

    <p class="mb-3">
        <strong>Owner:</strong>
        Mengelola data master, penggajian, buku kas,
        laporan keuangan, dan akun Admin.
    </p>

    <p class="mb-0">
        <strong>Admin:</strong>
        Mengelola absensi, order, penugasan,
        pembayaran pelanggan, dan pengeluaran operasional.
    </p>

</div>

@endsection
