@extends('layouts.owner')

@section('title', 'Data Master - Karyawan')

@push('styles')
<style>
    .dm-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }
    .dm-header h2 { margin: 0 0 6px; color: #14233d; font-weight: 700; }
    .dm-header p { margin: 0; color: #64748b; }
    .dm-card {
        background: #fff;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 5px 22px rgba(31, 72, 130, .06);
    }
    .dm-tabs { display: flex; flex-wrap: wrap; gap: 8px; }
    .dm-tab {
        display: inline-flex;
        align-items: center;
        padding: 10px 24px;
        border: 1px solid #dce6f3;
        border-radius: 9px;
        color: #14233d;
        background: #fff;
        font-weight: 600;
        text-decoration: none;
    }
    .dm-tab:hover { background: #eef5ff; color: #2878e8; }
    .dm-tab.active { background: #2878e8; border-color: #2878e8; color: #fff; }
    .dm-table th {
        background: #edf4ff;
        color: #334155;
        font-size: 13px;
        white-space: nowrap;
        padding: 14px;
    }
    .dm-table td { font-size: 13px; padding: 14px; vertical-align: middle; }
    .dm-table tbody tr:hover { background: #f8fbff; }
    .dm-actions { display: flex; gap: 8px; align-items: center; flex-wrap: nowrap; }
    .dm-actions form { margin: 0; }
    @media (max-width: 767px) {
        .dm-header { padding: 18px; }
        .dm-card { padding: 16px; }
    }
</style>
@endpush

@section('content')
<div class="dm-header">
    <div>
        <h2>Data Master</h2>
        <p>Kelola data karyawan dan layanan beserta tarif</p>
    </div>
    <span class="badge bg-white text-primary border rounded-pill px-4 py-2">Owner</span>
</div>

@if (session('success'))
    <div class="alert alert-success rounded-3">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

<div class="dm-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div class="dm-tabs">
            <a href="{{ route('owner.data-master') }}" class="dm-tab active">Karyawan</a>
            <a href="{{ route('owner.layanan.index') }}" class="dm-tab">Layanan</a>
        </div>
        <a href="{{ route('owner.karyawan.create') }}" class="btn btn-primary rounded-3 px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i>Tambah Karyawan
        </a>
    </div>

    <form method="GET" action="{{ route('owner.data-master') }}" class="d-flex flex-wrap gap-2 mb-4">
        <input type="text" name="cari" value="{{ $cari ?? '' }}"
               class="form-control" style="max-width:320px;"
               placeholder="Cari nama karyawan...">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search me-1"></i>Cari
        </button>
    </form>

    <div class="table-responsive">
        <table class="table dm-table align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Posisi</th>
                    <th>Tarif Harian</th>
                    <th>Tarif 1/2 Hari</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($karyawan as $item)
                    <tr>
                        <td>{{ $item->nama_karyawan }}</td>
                        <td>{{ $item->posisi }}</td>
                        <td>Rp {{ number_format($item->tarif_harian, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->tarif_setengah_hari, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $item->status_kerja === 'Aktif' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                {{ $item->status_kerja }}
                            </span>
                        </td>
                        <td>
                            <div class="dm-actions">
                                <a href="{{ route('owner.karyawan.edit', $item->id_karyawan) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i>Ubah
                                </a>
                                <form method="POST" action="{{ route('owner.karyawan.status', $item->id_karyawan) }}"
                                      onsubmit="return confirm('Yakin ingin mengubah status karyawan ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_kerja"
                                           value="{{ $item->status_kerja === 'Aktif' ? 'Non-Aktif' : 'Aktif' }}">
                                    <button type="submit" class="btn btn-sm {{ $item->status_kerja === 'Aktif' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                        {{ $item->status_kerja === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-people fs-2 d-block mb-2"></i>
                            Belum ada data karyawan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $karyawan->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection