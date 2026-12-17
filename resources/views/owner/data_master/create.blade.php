@extends('layouts.owner')

@section('title', 'Tambah Karyawan')

@push('styles')
<style>
    .form-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .form-header h2 {
        font-weight: 700;
        margin-bottom: 6px;
        color: #14233d;
    }

    .form-header p {
        color: #64748b;
        margin: 0;
    }

    .form-card {
        background: white;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 5px 22px rgba(31, 72, 130, .06);
        max-width: 1050px;
    }

    .form-section-title {
        font-size: 17px;
        font-weight: 700;
        color: #14233d;
        padding-bottom: 15px;
        margin-bottom: 25px;
        border-bottom: 1px solid #e8edf5;
    }

    .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 9px;
    }

    .form-control,
    .form-select {
        border: 1px solid #dce5f0;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #2878e8;
        box-shadow: 0 0 0 3px rgba(40, 120, 232, .12);
    }

    .form-hint {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #e8edf5;
    }

    .form-actions .btn {
        border-radius: 10px;
        padding: 11px 22px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .form-header {
            padding: 18px;
        }

        .form-card {
            padding: 20px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="form-header">
    <div>
        <h2>
            <i class="bi bi-person-plus-fill text-primary me-2"></i>
            Tambah Karyawan
        </h2>

        <p>
            Tambahkan data karyawan baru
            Delta Home Cleaning Madiun
        </p>
    </div>

    <span class="badge bg-white text-primary border rounded-pill px-4 py-2">
        Owner
    </span>
</div>

{{-- FORM KARYAWAN --}}
<div class="form-card">

    <div class="form-section-title">
        <i class="bi bi-person-vcard text-primary me-2"></i>
        Informasi Karyawan
    </div>

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <i class="bi bi-exclamation-circle me-2"></i>
            Periksa kembali data yang kamu masukkan.
        </div>
    @endif

    <form action="{{ route('owner.karyawan.store') }}"
          method="POST">

        @csrf

        <div class="row g-4">

            {{-- NAMA KARYAWAN --}}
            <div class="col-md-6">
                <label class="form-label">
                    Nama Karyawan
                    <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="nama_karyawan"
                       class="form-control @error('nama_karyawan') is-invalid @enderror"
                       placeholder="Masukkan nama lengkap"
                       value="{{ old('nama_karyawan') }}"
                       maxlength="100"
                       required>

                @error('nama_karyawan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- POSISI --}}
            <div class="col-md-6">
                <label class="form-label">
                    Posisi Karyawan
                    <span class="text-danger">*</span>
                </label>

                <select name="posisi"
                        class="form-select @error('posisi') is-invalid @enderror"
                        required>

                    <option value="">Pilih Posisi</option>

                    <option value="Cleaner Tempat"
                        @selected(old('posisi') == 'Cleaner Tempat')>
                        Cleaner Tempat
                    </option>

                    <option value="Cleaner Barang"
                        @selected(old('posisi') == 'Cleaner Barang')>
                        Cleaner Barang
                    </option>

                    <option value="Teknisi"
                        @selected(old('posisi') == 'Teknisi')>
                        Teknisi
                    </option>

                </select>

                @error('posisi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- NOMOR TELEPON --}}
            <div class="col-md-6">
                <label class="form-label">
                    Nomor Telepon
                    <span class="text-danger">*</span>
                </label>

                <input type="tel"
                       name="no_telepon"
                       class="form-control @error('no_telepon') is-invalid @enderror"
                       placeholder="08xxxxxxxxxx"
                       value="{{ old('no_telepon') }}"
                       maxlength="15"
                       required>

                @error('no_telepon')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- STATUS --}}
            <div class="col-md-6">
                <label class="form-label">
                    Status Kerja
                    <span class="text-danger">*</span>
                </label>

                <select name="status_kerja"
                        class="form-select @error('status_kerja') is-invalid @enderror"
                        required>

                    <option value="Aktif"
                        @selected(old('status_kerja', 'Aktif') == 'Aktif')>
                        Aktif
                    </option>

                    <option value="Non-Aktif"
                        @selected(old('status_kerja') == 'Non-Aktif')>
                        Non-Aktif
                    </option>

                </select>

                @error('status_kerja')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        <div class="form-section-title mt-5">
            <i class="bi bi-cash-stack text-primary me-2"></i>
            Informasi Tarif Upah
        </div>

        <div class="row g-4">

            {{-- TARIF HARIAN --}}
            <div class="col-md-6">
                <label class="form-label">
                    Tarif Harian (Rp)
                    <span class="text-danger">*</span>
                </label>

                <input type="number"
                       name="tarif_harian"
                       class="form-control @error('tarif_harian') is-invalid @enderror"
                       value="{{ old('tarif_harian', 100000) }}"
                       min="0"
                       step="0.01"
                       required>

                <div class="form-hint">
                    Upah untuk satu hari kerja penuh.
                </div>

                @error('tarif_harian')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- TARIF SETENGAH HARI --}}
            <div class="col-md-6">
                <label class="form-label">
                    Tarif Setengah Hari (Rp)
                    <span class="text-danger">*</span>
                </label>

                <input type="number"
                       name="tarif_setengah_hari"
                       class="form-control @error('tarif_setengah_hari') is-invalid @enderror"
                       value="{{ old('tarif_setengah_hari', 50000) }}"
                       min="0"
                       step="0.01"
                       required>

                <div class="form-hint">
                    Upah untuk setengah hari kerja.
                </div>

                @error('tarif_setengah_hari')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        {{-- TOMBOL AKSI --}}
        <div class="form-actions">

            <a href="{{ route('owner.data-master') }}"
               class="btn btn-light border">
                <i class="bi bi-arrow-left me-1"></i>
                Batal
            </a>

            <button type="submit"
                    class="btn btn-primary">

                <i class="bi bi-check-circle me-1"></i>
                Simpan Karyawan
            </button>

        </div>

    </form>
</div>

@endsection
