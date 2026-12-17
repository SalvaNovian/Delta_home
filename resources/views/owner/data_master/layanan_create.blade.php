@extends('layouts.owner')

@section('title', 'Tambah Layanan')

@push('styles')
<style>
    .layanan-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 24px;
    }

    .layanan-card {
        background: white;
        border-radius: 18px;
        padding: 30px;
        max-width: 1050px;
        box-shadow: 0 5px 22px rgba(31, 72, 130, .06);
    }

    .layanan-card .form-label {
        font-weight: 600;
        font-size: 14px;
        color: #334155;
    }

    .layanan-card .form-control,
    .layanan-card .form-select {
        border-radius: 10px;
        padding: 12px;
    }

    .layanan-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e8edf5;
    }

    @media (max-width: 768px) {
        .layanan-card {
            padding: 20px;
        }

        .layanan-actions {
            flex-direction: column-reverse;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="layanan-header">
    <h2 class="fw-bold mb-2">
        <i class="bi bi-plus-circle text-primary me-2"></i>
        Tambah Layanan
    </h2>

    <p class="text-secondary mb-0">
        Tambahkan layanan kebersihan Delta Home Cleaning Madiun
    </p>
</div>

{{-- FORM --}}
<div class="layanan-card">

    <h5 class="fw-bold mb-4">
        <i class="bi bi-bucket text-primary me-2"></i>
        Informasi Layanan
    </h5>

    @if ($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <form method="POST"
          action="{{ route('owner.layanan.store') }}">

        @csrf

        <div class="row g-4">

            {{-- NAMA LAYANAN --}}
            <div class="col-md-6">
                <label class="form-label">
                    Nama Layanan
                    <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="nama_layanan"
                       class="form-control @error('nama_layanan') is-invalid @enderror"
                       value="{{ old('nama_layanan') }}"
                       placeholder="Contoh: Cuci Sofa"
                       maxlength="100"
                       required>

                @error('nama_layanan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- KATEGORI --}}
            <div class="col-md-6">
                <label class="form-label">
                    Kategori Layanan
                    <span class="text-danger">*</span>
                </label>

                <select name="kategori"
                        class="form-select @error('kategori') is-invalid @enderror"
                        required>

                    <option value="">Pilih Kategori</option>

                    <option value="Pembersihan Tempat"
                        @selected(old('kategori') === 'Pembersihan Tempat')>
                        Pembersihan Tempat
                    </option>

                    <option value="Pembersihan Barang"
                        @selected(old('kategori') === 'Pembersihan Barang')>
                        Pembersihan Barang
                    </option>

                </select>

                @error('kategori')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- TARIF JASA --}}
            <div class="col-md-6">
                <label class="form-label">
                    Tarif Jasa (Rp)
                    <span class="text-danger">*</span>
                </label>

                <input type="number"
                       name="tarif_jasa"
                       class="form-control @error('tarif_jasa') is-invalid @enderror"
                       value="{{ old('tarif_jasa') }}"
                       placeholder="Contoh: 150000"
                       min="0"
                       max="9999999999.99"
                       step="0.01"
                       required>

                @error('tarif_jasa')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- KOMISI STANDAR --}}
            <div class="col-md-6">
                <label class="form-label">
                    Komisi Standar (Rp)
                    <span class="text-danger">*</span>
                </label>

                <input type="number"
                       name="komisi_standar"
                       class="form-control @error('komisi_standar') is-invalid @enderror"
                       value="{{ old('komisi_standar') }}"
                       placeholder="Contoh: 20000"
                       min="0"
                       max="99999999.99"
                       step="0.01"
                       required>

                <div class="form-text">
                    Nilai komisi standar layanan untuk perhitungan
                    komisi petugas saat order selesai.
                </div>

                @error('komisi_standar')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- STATUS --}}
            <div class="col-md-6">
                <label class="form-label">
                    Status Layanan
                    <span class="text-danger">*</span>
                </label>

                <select name="status_aktif"
                        class="form-select @error('status_aktif') is-invalid @enderror"
                        required>

                    <option value="Aktif"
                        @selected(old('status_aktif', 'Aktif') === 'Aktif')>
                        Aktif
                    </option>

                    <option value="Non-Aktif"
                        @selected(old('status_aktif') === 'Non-Aktif')>
                        Non-Aktif
                    </option>

                </select>

                @error('status_aktif')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        {{-- TOMBOL --}}
        <div class="layanan-actions">

            <a href="{{ route('owner.layanan.index') }}"
               class="btn btn-light border rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i>
                Batal
            </a>

            <button type="submit"
                    class="btn btn-primary rounded-3 px-4">
                <i class="bi bi-check-circle me-1"></i>
                Simpan Layanan
            </button>

        </div>

    </form>
</div>

@endsection