@extends('layouts.owner')

@section('title', 'Ubah Akun Admin')

@push('styles')
<style>
    .akun-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 24px;
    }

    .akun-card {
        background: white;
        border-radius: 18px;
        padding: 30px;
        max-width: 1000px;
        box-shadow: 0 5px 22px rgba(31, 72, 130, .06);
    }

    .akun-card .form-label {
        font-weight: 600;
        font-size: 14px;
        color: #334155;
    }

    .akun-card .form-control {
        padding: 12px;
        border-radius: 10px;
        border-color: #dce5f0;
    }

    .akun-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e8edf5;
    }

    @media (max-width: 768px) {
        .akun-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="akun-header">
    <h2 class="fw-bold mb-2">
        <i class="bi bi-pencil-square text-primary me-2"></i>
        Ubah Akun Admin
    </h2>

    <p class="text-secondary mb-0">
        Perbarui informasi akun Admin Delta Home Cleaning Madiun
    </p>
</div>

{{-- FORM EDIT --}}
<div class="akun-card">

    <h5 class="fw-bold mb-4">
        <i class="bi bi-person-vcard text-primary me-2"></i>
        Informasi Akun Admin
    </h5>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Gagal memperbarui akun.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('owner.akun.update', $akun->id_pengguna) }}">

        @csrf
        @method('PUT')

        <div class="row g-4">

            {{-- NAMA LENGKAP --}}
            <div class="col-md-6">
                <label class="form-label">
                    Nama Lengkap
                    <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="nama_pengguna"
                       class="form-control @error('nama_pengguna') is-invalid @enderror"
                       value="{{ old('nama_pengguna', $akun->nama_pengguna) }}"
                       maxlength="100"
                       required>
            </div>

            {{-- USERNAME --}}
            <div class="col-md-6">
                <label class="form-label">
                    Username
                    <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="username"
                       class="form-control @error('username') is-invalid @enderror"
                       value="{{ old('username', $akun->username) }}"
                       maxlength="50"
                       autocomplete="username"
                       required>
            </div>

            {{-- ROLE --}}
            <div class="col-md-6">
                <label class="form-label">Role</label>

                <input type="text"
                       class="form-control bg-light"
                       value="{{ $akun->role }}"
                       readonly>

                <div class="form-text">
                    Role akun tidak dapat diubah.
                </div>
            </div>

            {{-- STATUS --}}
            <div class="col-md-6">
                <label class="form-label">Status Akun</label>

                <input type="text"
                       class="form-control bg-light"
                       value="{{ $akun->status_aktif }}"
                       readonly>

                <div class="form-text">
                    Status diubah melalui tombol Aktifkan/Nonaktifkan.
                </div>
            </div>

        </div>

        {{-- INFORMASI PASSWORD --}}
        <div class="alert alert-info mt-4 mb-0">
            <i class="bi bi-info-circle me-2"></i>
            Untuk mengganti password akun Admin,
            gunakan fitur Reset Password pada halaman Kelola Akun.
        </div>

        {{-- TOMBOL --}}
        <div class="akun-actions">

            <a href="{{ route('owner.akun.index') }}"
               class="btn btn-light border rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i>
                Batal
            </a>

            <button type="submit"
                    class="btn btn-primary rounded-3 px-4">
                <i class="bi bi-check-circle me-1"></i>
                Simpan Perubahan
            </button>

        </div>
    </form>

</div>

@endsection