@extends('layouts.owner')

@section('title', 'Ubah Layanan')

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
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
    }

    .layanan-card .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 14px;
        margin-bottom: 9px;
    }

    .layanan-card .form-control,
    .layanan-card .form-select {
        border-radius: 10px;
        padding: 12px;
        border-color: #dce5f0;
    }

    .layanan-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 22px;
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
        <i class="bi bi-pencil-square text-primary me-2"></i>
        Ubah Layanan
    </h2>

    <p class="text-secondary mb-0">
        Perbarui informasi layanan Delta Home Cleaning Madiun
    </p>
</div>

{{-- CARD FORM --}}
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
          action="{{ route('owner.layanan.update', $layanan->id_layanan) }}">

        @csrf
        @method('PUT')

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
                       value="{{ old('nama_layanan', $layanan->nama_layanan) }}"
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

                    @foreach (['Pembersihan Tempat', 'Pembersihan Barang'] as $kategori)
                        <option value="{{ $kategori }}"
                            @selected(old('kategori', $layanan->kategori) === $kategori)>
                            {{ $kategori }}
                        </option>
                    @endforeach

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
                       value="{{ old('tarif_jasa', $layanan->tarif_jasa) }}"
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
                       value="{{ old('komisi_standar', $layanan->komisi_standar) }}"
                       min="0"
                       max="99999999.99"
                       step="0.01"
                       required>

                @error('komisi_standar')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- STATUS LAYANAN --}}
            <div class="col-md-6">
                <label class="form-label">
                    Status Layanan
                    <span class="text-danger">*</span>
                </label>

                <select name="status_aktif"
                        class="form-select @error('status_aktif') is-invalid @enderror"
                        required>

                    @foreach (['Aktif', 'Non-Aktif'] as $status)
                        <option value="{{ $status }}"
                            @selected(old('status_aktif', $layanan->status_aktif) === $status)>
                            {{ $status }}
                        </option>
                    @endforeach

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
                Simpan Perubahan
            </button>

        </div>

    </form>
</div>

@endsection