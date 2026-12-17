@extends('layouts.owner')

@section('title', 'Ubah Karyawan')

@push('styles')
<style>
    .edit-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 24px;
    }

    .edit-card {
        background: white;
        border-radius: 18px;
        padding: 30px;
        max-width: 1050px;
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
    }

    .edit-card .form-label {
        font-weight: 600;
        color: #334155;
    }

    .edit-card .form-control,
    .edit-card .form-select {
        border-radius: 10px;
        padding: 12px;
    }

    .edit-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        border-top: 1px solid #e8edf5;
        margin-top: 28px;
        padding-top: 22px;
    }

    @media (max-width: 768px) {
        .edit-card {
            padding: 20px;
        }

        .edit-actions {
            flex-direction: column-reverse;
        }
    }
</style>
@endpush

@section('content')

<div class="edit-header">
    <h2 class="fw-bold mb-2">
        <i class="bi bi-pencil-square text-primary me-2"></i>
        Ubah Karyawan
    </h2>

    <p class="text-secondary mb-0">
        Perbarui informasi karyawan Delta Home Cleaning Madiun
    </p>
</div>

<div class="edit-card">

    <h5 class="fw-bold mb-4">
        Informasi Karyawan
    </h5>

    @if ($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <form method="POST"
          action="{{ route('owner.karyawan.update', $karyawan->id_karyawan) }}">

        @csrf
        @method('PUT')

        <div class="row g-4">

            {{-- NAMA --}}
            <div class="col-md-6">
                <label class="form-label">Nama Karyawan</label>

                <input type="text"
                       name="nama_karyawan"
                       class="form-control @error('nama_karyawan') is-invalid @enderror"
                       value="{{ old('nama_karyawan', $karyawan->nama_karyawan) }}"
                       maxlength="100"
                       required>

                @error('nama_karyawan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- POSISI --}}
            <div class="col-md-6">
                <label class="form-label">Posisi</label>

                <select name="posisi"
                        class="form-select @error('posisi') is-invalid @enderror"
                        required>

                    @foreach (['Cleaner Tempat', 'Cleaner Barang', 'Teknisi'] as $posisi)
                        <option value="{{ $posisi }}"
                            @selected(old('posisi', $karyawan->posisi) === $posisi)>
                            {{ $posisi }}
                        </option>
                    @endforeach

                </select>

                @error('posisi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- TELEPON --}}
            <div class="col-md-6">
                <label class="form-label">Nomor Telepon</label>

                <input type="tel"
                       name="no_telepon"
                       class="form-control @error('no_telepon') is-invalid @enderror"
                       value="{{ old('no_telepon', $karyawan->no_telepon) }}"
                       maxlength="15"
                       required>

                @error('no_telepon')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- STATUS --}}
            <div class="col-md-6">
                <label class="form-label">Status Kerja</label>

                <select name="status_kerja"
                        class="form-select @error('status_kerja') is-invalid @enderror"
                        required>

                    @foreach (['Aktif', 'Non-Aktif'] as $status)
                        <option value="{{ $status }}"
                            @selected(old('status_kerja', $karyawan->status_kerja) === $status)>
                            {{ $status }}
                        </option>
                    @endforeach

                </select>

                @error('status_kerja')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <h5 class="fw-bold mt-5 mb-4">
            <i class="bi bi-cash-stack text-primary me-2"></i>
            Informasi Tarif Upah
        </h5>

        <div class="row g-4">

            {{-- TARIF HARIAN --}}
            <div class="col-md-6">
                <label class="form-label">
                    Tarif Harian (Rp)
                </label>

                <input type="number"
                       name="tarif_harian"
                       class="form-control @error('tarif_harian') is-invalid @enderror"
                       value="{{ old('tarif_harian', $karyawan->tarif_harian) }}"
                       min="0"
                       max="9999999999.99"
                       step="0.01"
                       required>

                @error('tarif_harian')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- TARIF SETENGAH HARI --}}
            <div class="col-md-6">
                <label class="form-label">
                    Tarif Setengah Hari (Rp)
                </label>

                <input type="number"
                       name="tarif_setengah_hari"
                       class="form-control @error('tarif_setengah_hari') is-invalid @enderror"
                       value="{{ old('tarif_setengah_hari', $karyawan->tarif_setengah_hari) }}"
                       min="0"
                       max="9999999999.99"
                       step="0.01"
                       required>

                @error('tarif_setengah_hari')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="edit-actions">

            <a href="{{ route('owner.data-master') }}"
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