
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .dashboard-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        height: 100%;
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
    }

    .stat-title {
        color: #64748b;
        font-size: 14px;
        font-weight: 600;
    }

    .stat-card h2 {
        font-size: 32px;
        font-weight: 700;
        margin-top: 12px;
    }

    .dashboard-panel {
        background: #ffffff;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
    }

    .jadwal-card {
        background: #f8fbff;
        border: 1px solid #e0eafb;
        border-radius: 14px;
        padding: 20px;
        height: 100%;
    }

    .shortcut-button {
        padding: 15px;
        border-radius: 12px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .dashboard-header,
        .dashboard-panel {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER DASHBOARD --}}
<div class="dashboard-header">

    <div class="d-flex justify-content-between align-items-center gap-3">

        <div>
            <h2 class="fw-bold mb-2">
                Dashboard Admin
            </h2>

            <p class="text-secondary mb-0">
                Ringkasan operasional hari ini
            </p>
        </div>

        <span class="badge bg-white text-primary border rounded-pill px-4 py-2">
            Admin
        </span>

    </div>

</div>

{{-- SELAMAT DATANG --}}
<div class="mb-4">

    <h5 class="fw-bold">
        Selamat Datang,
        {{ auth()->user()->nama_pengguna ?? 'Admin' }}
    </h5>

    <p class="text-secondary mb-0">
        {{ now()->translatedFormat('l, d F Y') }}
    </p>

</div>

{{-- KARTU STATISTIK --}}
<div class="row g-3 mb-4">

    {{-- ORDER HARI INI --}}
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">

            <div class="stat-title">
                <i class="bi bi-calendar-event text-primary me-2"></i>
                Order Hari Ini
            </div>

            <h2>{{ $orderHariIni }}</h2>

            <small class="text-secondary">
                Order terjadwal hari ini
            </small>

        </div>
    </div>

    {{-- ON PROGRESS --}}
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">

            <div class="stat-title">
                <i class="bi bi-clock-history text-warning me-2"></i>
                On Progress
            </div>

            <h2>{{ $orderProses }}</h2>

            <small class="text-secondary">
                Order sedang dikerjakan
            </small>

        </div>
    </div>

    {{-- KARYAWAN HADIR --}}
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">

            <div class="stat-title">
                <i class="bi bi-people text-success me-2"></i>
                Karyawan Hadir
            </div>

            <h2>{{ $karyawanHadir }}</h2>

            <small class="text-secondary">
                Kehadiran hari ini
            </small>

        </div>
    </div>

    {{-- BELUM LUNAS --}}
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">

            <div class="stat-title">
                <i class="bi bi-exclamation-circle text-danger me-2"></i>
                Belum Lunas
            </div>

            <h2>{{ $belumLunas }}</h2>

            <small class="text-secondary">
                Order belum lunas
            </small>

        </div>
    </div>

</div>

{{-- JADWAL HARI INI --}}
<div class="dashboard-panel">

    <h5 class="fw-bold mb-4">
        <i class="bi bi-calendar-check text-primary me-2"></i>
        Jadwal Hari Ini
    </h5>

    <div class="row g-3">

        @forelse ($jadwal as $order)

            <div class="col-lg-6">

                <div class="jadwal-card">

                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">

                        <div>
                            <h6 class="fw-bold mb-1">
                                Order #{{ $order->id_order }}
                            </h6>

                            <div class="text-secondary small">
                                {{ $order->nama_pelanggan }}
                            </div>
                        </div>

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

                    </div>

                    {{-- WAKTU --}}
                    <p class="small mb-2">
                        <i class="bi bi-clock me-2"></i>

                        {{ \Carbon\Carbon::parse($order->waktu_mulai)->format('H:i') }}
                        -
                        {{ \Carbon\Carbon::parse($order->waktu_selesai)->format('H:i') }}
                    </p>

                    {{-- LOKASI --}}
                    <p class="small mb-2">
                        <i class="bi bi-geo-alt me-2"></i>
                        {{ $order->lokasi_pengerjaan }}
                    </p>

                    {{-- TIM --}}
                    <p class="small mb-3">
                        <i class="bi bi-people me-2"></i>

                        Tim:
                        {{ $tim[$order->id_order] ?? 'Belum ditugaskan' }}
                    </p>

                    <hr>

                    <div class="d-flex justify-content-between flex-wrap gap-2">

                        <span class="small fw-semibold">
                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                        </span>

                        <span class="small text-secondary">
                            Status Bayar:
                            {{ $order->status_bayar }}
                        </span>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="text-center text-secondary py-4">

                    <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>

                    Belum ada jadwal order hari ini.

                </div>
            </div>

        @endforelse

    </div>

</div>


{{-- PINTASAN --}}
<div class="dashboard-panel">

    <h5 class="fw-bold mb-4">
        <i class="bi bi-lightning-charge text-primary me-2"></i>
        Pintasan
    </h5>

    <div class="row g-3">

        {{-- INPUT ABSENSI --}}
        <div class="col-md-4">
            <a href="{{ route('admin.absensi.index') }}"
               class="btn btn-outline-primary w-100 shortcut-button">

                <i class="bi bi-person-check me-2"></i>
                Input Absensi

            </a>
        </div>

        {{-- ORDER BARU --}}
        <div class="col-md-4">
            <a href="{{ route('admin.order.create') }}"
               class="btn btn-outline-primary w-100 shortcut-button">

                <i class="bi bi-plus-circle me-2"></i>
                Order Baru

            </a>
        </div>

        {{-- CATAT PENGELUARAN --}}
        <div class="col-md-4">
            <a href="{{ route('admin.kas.index') }}"
               class="btn btn-outline-primary w-100 shortcut-button">

                <i class="bi bi-wallet2 me-2"></i>
                Catat Pengeluaran

            </a>
        </div>

    </div>

</div>

@endsection
