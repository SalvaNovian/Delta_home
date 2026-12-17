@extends('layouts.admin')

@section('title', 'Kas Admin')

@push('styles')
<style>
    .kas-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 24px;
    }

    .kas-card {
        background: #fff;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
    }

    .kas-table th {
        background: #edf4ff;
        color: #334155;
        font-size: 13px;
        padding: 14px;
        white-space: nowrap;
    }

    .kas-table td {
        padding: 13px;
        font-size: 13px;
        vertical-align: middle;
    }

    .kas-table tbody tr:hover {
        background: #f8fbff;
    }

    .kas-input {
        min-width: 125px;
        max-width: 160px;
    }

    @media (max-width: 768px) {
        .kas-header,
        .kas-card {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="kas-header">
    <h2 class="fw-bold mb-2">
        Kas Admin
    </h2>

    <p class="text-secondary mb-0">
        Pencatatan pembayaran order dan transaksi kas
    </p>
</div>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Pembayaran belum berhasil disimpan.</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- PEMBAYARAN ORDER --}}
<div class="kas-card">

    <h5 class="fw-bold mb-2">
        <i class="bi bi-cash-coin text-primary me-2"></i>
        Pembayaran Order
    </h5>

    <p class="text-secondary small mb-4">
        Masukkan nominal pembayaran pelanggan.
        Status DP dan Lunas dihitung otomatis.
    </p>

    <div class="table-responsive">
        <table class="table kas-table align-middle">

            <thead>
                <tr>
                    <th>Order</th>
                    <th>Pelanggan</th>
                    <th>Total Tagihan</th>
                    <th>Sudah Dibayar</th>
                    <th>Sisa Tagihan</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)

                    @php
                        $total = (float) $order->total_harga;
                        $dibayar = (float) $order->total_dibayar;
                        $sisa = max(0, round($total - $dibayar, 2));
                    @endphp

                    <tr>
                        <td class="fw-semibold">
                            #{{ $order->id_order }}
                        </td>

                        <td>
                            {{ $order->nama_pelanggan }}
                        </td>

                        <td class="text-nowrap">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </td>

                        <td class="text-nowrap">
                            Rp {{ number_format($dibayar, 0, ',', '.') }}
                        </td>

                        <td class="fw-semibold text-nowrap">
                            Rp {{ number_format($sisa, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($sisa <= 0 && $dibayar > 0)
                                <span class="badge bg-success">
                                    Lunas
                                </span>

                            @elseif($dibayar > 0)
                                <span class="badge bg-info text-dark">
                                    DP
                                </span>

                            @else
                                <span class="badge bg-danger">
                                    Belum Bayar
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($sisa > 0)

                                <form method="POST"
                                      action="{{ route('admin.kas.bayar', $order->id_order) }}"
                                      class="d-flex gap-2 align-items-center"
                                      onsubmit="return confirm('Simpan pembayaran ini?')">

                                    @csrf

                                    <input
                                        type="number"
                                        name="nominal"
                                        class="form-control form-control-sm kas-input"
                                        min="0.01"
                                        max="{{ number_format($sisa, 2, '.', '') }}"
                                        step="0.01"
                                        placeholder="Nominal Rp"
                                        required>

                                    <button type="submit"
                                            class="btn btn-sm btn-primary text-nowrap">

                                        <i class="bi bi-save me-1"></i>
                                        Bayar

                                    </button>
                                </form>

                            @else
                                <span class="text-success fw-semibold">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Selesai
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7"
                            class="text-center py-5 text-secondary">
                            Belum ada data order.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-3">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>

</div>

{{-- RIWAYAT PEMBAYARAN --}}
<div class="kas-card">

    <h5 class="fw-bold mb-4">
        <i class="bi bi-clock-history text-primary me-2"></i>
        Riwayat Pembayaran Terbaru
    </h5>

    <div class="table-responsive">

        <table class="table kas-table align-middle">

            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Order</th>
                    <th>Pelanggan</th>
                    <th>Jenis Pembayaran</th>
                    <th>Nominal</th>
                </tr>
            </thead>

            <tbody>

                @forelse($riwayat as $item)
                    <tr>

                        <td class="text-nowrap">
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            #{{ $item->id_order }}
                        </td>

                        <td>
                            {{ $item->nama_pelanggan }}
                        </td>

                        <td>
                            <span class="badge bg-primary-subtle text-primary">
                                {{ $item->nama_kategori }}
                            </span>
                        </td>

                        <td class="fw-semibold text-success text-nowrap">
                            + Rp {{ number_format($item->nominal, 0, ',', '.') }}
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5"
                            class="text-center py-4 text-secondary">
                            Belum ada riwayat pembayaran.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- PENCATATAN PENGELUARAN OPERASIONAL --}}
<div class="kas-card">

    <h5 class="fw-bold mb-2">
        <i class="bi bi-cash-stack text-danger me-2"></i>
        Catat Pengeluaran Operasional
    </h5>

    <p class="text-secondary small mb-4">
        Catat pengeluaran usaha dan lampirkan foto nota
        jika tersedia.
    </p>

    @if($kategoriPengeluaran->isEmpty())
        <div class="alert alert-warning">
            Kategori pengeluaran belum tersedia
            pada tabel kategori_kas.
        </div>
    @else

        <form
            action="{{ route('admin.kas.pengeluaran.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="row g-3">

                {{-- TANGGAL --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Tanggal Transaksi *
                    </label>

                    <input
                        type="datetime-local"
                        name="tanggal"
                        class="form-control"
                        value="{{ old('tanggal', now()->format('Y-m-d\TH:i')) }}"
                        required
                    >
                </div>

                {{-- KATEGORI --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Kategori Pengeluaran *
                    </label>

                    <select
                        name="id_kategori"
                        class="form-select"
                        required
                    >
                        <option value="">
                            Pilih Kategori
                        </option>

                        @foreach($kategoriPengeluaran as $kategori)
                            <option
                                value="{{ $kategori->id_kategori }}"
                                @selected(
                                    old('id_kategori') == $kategori->id_kategori
                                )
                            >
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- NOMINAL --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Nominal Pengeluaran (Rp) *
                    </label>

                    <input
                        type="number"
                        name="nominal"
                        class="form-control"
                        min="0.01"
                        max="9999999999.99"
                        step="0.01"
                        placeholder="Contoh: 50000"
                        value="{{ old('nominal') }}"
                        required
                    >
                </div>

                {{-- FOTO NOTA --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Foto Nota
                    </label>

                    <input
                        type="file"
                        name="foto_nota"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small class="text-secondary">
                        Opsional. JPG, PNG, WebP. Maksimal 5 MB.
                    </small>
                </div>

                {{-- KETERANGAN --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">
                        Keterangan *
                    </label>

                    <textarea
                        name="keterangan"
                        class="form-control"
                        rows="3"
                        placeholder="Contoh: Pembelian cairan pembersih lantai"
                        required
                    >{{ old('keterangan') }}</textarea>
                </div>

            </div>

            <div class="d-flex justify-content-end mt-4">

                <button
                    type="submit"
                    class="btn btn-primary px-4"
                    onclick="return confirm('Simpan pengeluaran ini?')"
                >
                    <i class="bi bi-save me-2"></i>
                    Simpan Pengeluaran
                </button>

            </div>

        </form>
    @endif

</div>


{{-- RIWAYAT PENGELUARAN --}}
<div class="kas-card">

    <h5 class="fw-bold mb-4">
        <i class="bi bi-clock-history text-danger me-2"></i>
        Riwayat Pengeluaran Terbaru
    </h5>

    <div class="table-responsive">

        <table class="table kas-table align-middle">

            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Nominal</th>
                    <th>Bukti Nota</th>
                </tr>
            </thead>

            <tbody>

                @forelse($riwayatPengeluaran as $item)
                    <tr>

                        <td class="text-nowrap">
                            {{ \Carbon\Carbon::parse(
                                $item->tanggal
                            )->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            <span class="badge bg-secondary">
                                {{ $item->nama_kategori }}
                            </span>
                        </td>

                        <td>
                            {{ $item->keterangan }}
                        </td>

                        <td class="fw-semibold text-danger text-nowrap">
                            - Rp {{ number_format(
                                $item->nominal,
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                        <td>
                            @if($item->foto_nota)

                                <a
                                    href="{{ route(
                                        'admin.kas.nota',
                                        $item->id_kas
                                    ) }}"
                                    class="btn btn-sm btn-outline-primary text-nowrap"
                                >
                                    <i class="bi bi-file-earmark-image me-1"></i>
                                    Lihat Nota
                                </a>

                            @else

                                <span class="text-secondary small">
                                    Tidak ada
                                </span>

                            @endif
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td
                            colspan="5"
                            class="text-center py-5 text-secondary"
                        >
                            <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                            Belum ada pengeluaran operasional.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection