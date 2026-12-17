@extends('layouts.owner')

@section('title', 'Data Layanan')

@push('styles')
<style>
    .dm-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 24px;
    }

    .dm-header h2 {
        font-weight: 700;
        color: #14233d;
        margin-bottom: 8px;
    }

    .dm-header p {
        color: #64748b;
        margin-bottom: 0;
    }

    .dm-card {
        background: white;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
    }

    .dm-tabs {
        display: flex;
        gap: 8px;
    }

    .dm-tab {
        padding: 11px 25px;
        border-radius: 9px;
        border: 1px solid #dce6f3;
        background: white;
        color: #14233d;
        font-weight: 600;
        text-decoration: none;
    }

    .dm-tab.active {
        background: #2878e8;
        color: white;
        border-color: #2878e8;
    }

    .dm-tab:hover {
        background: #e8f2ff;
        color: #2878e8;
    }

    .dm-tab.active:hover {
        background: #1d65c7;
        color: white;
    }

    .dm-table th {
        background: #edf4ff;
        color: #334155;
        font-size: 13px;
        padding: 15px;
    }

    .dm-table td {
        padding: 15px;
        font-size: 13px;
        vertical-align: middle;
    }

    .dm-table tbody tr:hover {
        background: #f8fbff;
    }

    @media (max-width: 768px) {
        .dm-header {
            padding: 18px;
        }

        .dm-card {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER DATA MASTER --}}
<div class="dm-header">
    <h2>
        <i class="bi bi-database text-primary me-2"></i>
        Data Master
    </h2>

    <p>
        Kelola data karyawan dan layanan beserta tarif
    </p>
</div>

{{-- PESAN BERHASIL --}}
@if (session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
    </div>
@endif

<div class="dm-card">

    {{-- TAB DAN TOMBOL TAMBAH --}}
    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <div class="dm-tabs">

            <a href="{{ route('owner.data-master') }}"
               class="dm-tab">
                Karyawan
            </a>

            <a href="{{ route('owner.layanan.index') }}"
               class="dm-tab active">
                Layanan
            </a>

        </div>
            <a href="{{ route('owner.layanan.create') }}"
            class="btn btn-primary rounded-3 px-3 py-2">

                <i class="bi bi-plus-lg me-1"></i>
                Tambah Layanan
            </a>
    </div>

    {{-- PENCARIAN LAYANAN --}}
    <form method="GET"
          action="{{ route('owner.layanan.index') }}"
          class="d-flex flex-wrap gap-2 mb-4">

        <input type="text"
               name="cari"
               class="form-control"
               style="max-width: 320px;"
               placeholder="Cari nama layanan..."
               value="{{ $cari }}">

        <button type="submit"
                class="btn btn-primary">
            <i class="bi bi-search me-1"></i>
            Cari
        </button>

    </form>

    {{-- TABEL LAYANAN --}}
    <div class="table-responsive">

        <table class="table dm-table align-middle">

            <thead>
                <tr>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Tarif Jasa</th>
                    <th>Komisi Standar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($layanan as $item)

                    <tr>

                        <td>
                            {{ $item->nama_layanan }}
                        </td>

                        <td>
                            {{ $item->kategori }}
                        </td>

                        <td>
                            Rp {{ number_format($item->tarif_jasa, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($item->komisi_standar, 0, ',', '.') }}
                        </td>

                        <td>

                            @if ($item->status_aktif === 'Aktif')

                                <span class="badge bg-success-subtle
                                             text-success rounded-pill">
                                    Aktif
                                </span>

                            @else

                                <span class="badge bg-danger-subtle
                                             text-danger rounded-pill">
                                    Non-Aktif
                                </span>

                            @endif

                        </td>

                        <td>      
                        <a href="{{ route('owner.layanan.edit', $item->id_layanan) }}"
                        class="btn btn-sm btn-outline-primary">

                            <i class="bi bi-pencil-square me-1"></i>
                            Ubah
                        </a>
   
                        {{-- TOMBOL AKTIFKAN / NONAKTIFKAN --}}
                        <form
                            action="{{ route('owner.layanan.status', $item->id_layanan) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Yakin ingin mengubah status layanan ini?')"
                        >
                            @csrf
                            @method('PATCH')

                            @if ($item->status_aktif === 'Aktif')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger">

                                    <i class="bi bi-x-circle me-1"></i>
                                    Nonaktifkan

                                </button>

                            @else

                                <button type="submit"
                                        class="btn btn-sm btn-outline-success">

                                    <i class="bi bi-check-circle me-1"></i>
                                    Aktifkan

                                </button>

                            @endif

                        </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6"
                            class="text-center text-muted py-5">

                            <i class="bi bi-bucket fs-2 d-block mb-2"></i>

                            Belum ada data layanan.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $layanan->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection