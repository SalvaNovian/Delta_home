@extends('layouts.owner')

@section('title', 'Reset Password Admin')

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
        max-width: 850px;
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
    }

    .akun-card .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 14px;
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
        margin-top: 28px;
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
        <i class="bi bi-key text-primary me-2"></i>
        Reset Password Admin
    </h2>

    <p class="text-secondary mb-0">
        Atur password baru untuk akun Admin
    </p>
</div>

{{-- FORM RESET PASSWORD --}}
<div class="akun-card">

    <h5 class="fw-bold mb-4">
        <i class="bi bi-shield-lock text-primary me-2"></i>
        Informasi Reset Password
    </h5>

    {{-- INFORMASI AKUN --}}
    <div class="alert alert-info">
        <strong>Nama Admin:</strong>
        {{ $akun->nama_pengguna }}

        <br>

        <strong>Username:</strong>
        {{ $akun->username }}
    </div>

    {{-- PESAN ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Gagal mereset password.</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('owner.akun.password.update', $akun->id_pengguna) }}">

        @csrf
        @method('PUT')

        <div class="row g-4">

            {{-- PASSWORD BARU --}}
            <div class="col-md-6">
                <label class="form-label">
                    Password Baru
                    <span class="text-danger">*</span>
                </label>

                <input type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 8 karakter"
                       minlength="8"
                       autocomplete="new-password"
                       required>
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div class="col-md-6">
                <label class="form-label">
                    Konfirmasi Password Baru
                    <span class="text-danger">*</span>
                </label>

                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       placeholder="Ulangi password baru"
                       minlength="8"
                       autocomplete="new-password"
                       required>
            </div>

        </div>

        <div class="alert alert-warning mt-4 mb-0">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Setelah password direset, Admin harus menggunakan
            password baru saat login berikutnya.
        </div>

        {{-- TOMBOL --}}
        <div class="akun-actions">

            <a href="{{ route('owner.akun.index') }}"
               class="btn btn-light border rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i>
                Batal
            </a>

            <button type="submit"
                    class="btn btn-primary rounded-3 px-4"
                    onclick="return confirm('Yakin ingin mereset password Admin ini?')">

                <i class="bi bi-key me-1"></i>
                Simpan Password Baru

            </button>

        </div>

    </form>
</div>

@endsection