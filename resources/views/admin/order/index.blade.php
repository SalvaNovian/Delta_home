@extends('layouts.admin')

@section('title', 'Order & Penjadwalan Tim')

@push('styles')
<style>
    .order-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 24px;
    }

    .order-card {
        background: white;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
    }

    .order-table th {
        background: #edf4ff;
        color: #334155;
        font-size: 13px;
        padding: 14px;
        white-space: nowrap;
    }

    .order-table td {
        padding: 14px;
        font-size: 13px;
        vertical-align: middle;
    }

    .order-table tbody tr:hover {
        background: #f8fbff;
    }

    @media (max-width: 768px) {
        .order-header,
        .order-card {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="order-header d-flex justify-content-between align-items-center gap-3">
    <div>
        <h2 class="fw-bold mb-2">
            Order & Penjadwalan Tim
        </h2>

        <p class="text-secondary mb-0">
            Kelola pesanan pelanggan dan jadwal petugas kebersihan
        </p>
    </div>

    <span class="badge bg-white text-primary border rounded-pill px-4 py-2">
        Admin
    </span>
</div>

{{-- PESAN BERHASIL --}}
@if (session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
    </div>
@endif

{{-- DAFTAR ORDER --}}
<div class="order-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <h5 class="fw-bold mb-0">
            <i class="bi bi-calendar-event text-primary me-2"></i>
            Daftar Order
        </h5>

        {{-- Diaktifkan pada tahap Tambah Order --}}     
        <a href="{{ route('admin.order.create') }}"
        class="btn btn-primary rounded-3 px-3">

            <i class="bi bi-plus-lg me-1"></i>
            Tambah Order

        </a>
    </div>

    {{-- PENCARIAN --}}
    <form method="GET"
          action="{{ route('admin.order.index') }}"
          class="d-flex flex-wrap gap-2 mb-4">

        <input type="text"
               name="cari"
               class="form-control"
               style="max-width: 320px;"
               placeholder="Cari nama pelanggan..."
               value="{{ $cari }}">

        <button type="submit"
                class="btn btn-primary">
            <i class="bi bi-search me-1"></i>
            Cari
        </button>

    </form>

    {{-- TABEL --}}
    <div class="table-responsive">

        <table class="table order-table align-middle">

            <thead>
                <tr>
                    <th>No. Order</th>
                    <th>Pelanggan</th>
                    <th>Jadwal</th>
                    <th>Lokasi</th>
                    <th>Tim</th>
                    <th>Total Harga</th>
                    <th>Status Pengerjaan</th>
                    <th>Status Bayar</th>
                    <th>aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($orders as $order)

                    <tr>
                        <td class="fw-semibold">
                            #{{ $order->id_order }}
                        </td>

                        <td>
                            {{ $order->nama_pelanggan }}
                        </td>

                        <td class="text-nowrap">
                            {{ \Carbon\Carbon::parse($order->waktu_mulai)->format('d/m/Y') }}

                            <div class="text-secondary small">
                                {{ \Carbon\Carbon::parse($order->waktu_mulai)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($order->waktu_selesai)->format('H:i') }}
                            </div>
                        </td>

                        <td>
                            {{ $order->lokasi_pengerjaan }}
                        </td>

                        <td>
                            {{ $tim[$order->id_order] ?? 'Belum ditugaskan' }}
                        </td>

                        <td class="fw-semibold text-nowrap">
                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                        </td>

                        <td>
                            @if ($order->status_pengerjaan === 'Completed')

                                <span class="badge bg-success">
                                    Completed
                                </span>

                            @elseif ($order->status_pengerjaan === 'On Progress')

                                <span class="badge bg-primary">
                                    On Progress
                                </span>

                            @else

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            @endif
                        </td>

                        <td>
                            @if ($order->status_bayar === 'Lunas')

                                <span class="badge bg-success">
                                    Lunas
                                </span>

                            @elseif ($order->status_bayar === 'DP')

                                <span class="badge bg-info text-dark">
                                    DP
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Belum Bayar
                                </span>

                            @endif
                        </td>

                        {{-- AKSI PERUBAHAN STATUS ORDER --}}
                        <td>

                            @if ($order->status_pengerjaan === 'Pending')

                                <form
                                    action="{{ route('admin.order.status', $order->id_order) }}"
                                    method="POST"
                                    onsubmit="return confirm('Mulai pengerjaan order ini?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-sm btn-primary text-nowrap">

                                        <i class="bi bi-play-circle me-1"></i>
                                        Mulai Pengerjaan

                                    </button>
                                </form>

                            @elseif ($order->status_pengerjaan === 'On Progress')

                                <form
                                    action="{{ route('admin.order.status', $order->id_order) }}"
                                    method="POST"
                                    onsubmit="return confirm('Selesaikan order dan hitung komisi petugas?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-sm btn-success text-nowrap">

                                        <i class="bi bi-check-circle me-1"></i>
                                        Selesaikan

                                    </button>
                                </form>

                            @else

                                <span class="badge bg-success-subtle text-success">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Selesai
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9"
                            class="text-center text-secondary py-5">

                            <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>

                            Belum ada data order.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-3">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection