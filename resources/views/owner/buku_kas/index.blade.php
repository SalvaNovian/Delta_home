@extends('layouts.owner')

@section('title', 'Buku Kas & Laporan')

@push('styles')
<style>
    .kas-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 24px;
    }

    .kas-card {
        background: white;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
    }

    .kas-summary {
        background: #fff;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
        height: 100%;
    }

    .kas-summary h3 {
        font-size: 23px;
        font-weight: 700;
        margin-top: 12px;
    }

    .kas-table th {
        background: #edf4ff;
        color: #334155;
        font-size: 13px;
        padding: 14px;
        white-space: nowrap;
    }

    .kas-table td {
        padding: 14px;
        font-size: 13px;
        vertical-align: middle;
    }

    .kas-table tbody tr:hover {
        background: #f8fbff;
    }

    @media (max-width: 768px) {
        .kas-header,
        .kas-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="kas-header d-flex justify-content-between align-items-center gap-3">
    <div>
        <h2 class="fw-bold mb-2">
            Buku Kas & Laporan
        </h2>

        <p class="text-secondary mb-0">
            Seluruh pemasukan, pengeluaran, dan gaji
        </p>
    </div>

    <span class="badge bg-white text-primary border rounded-pill px-4 py-2">
        Owner
    </span>
</div>

{{-- FILTER --}}
<div class="kas-card">

    <h5 class="fw-bold mb-4">
        <i class="bi bi-funnel text-primary me-2"></i>
        Filter Transaksi Kas
    </h5>

    <form method="GET"
          action="{{ route('owner.buku-kas.index') }}">

        <div class="row g-3 align-items-end">

            <div class="col-md-3">
                <label class="form-label fw-semibold">
                    Dari Tanggal
                </label>

                <input type="date"
                       name="mulai"
                       class="form-control"
                       value="{{ $mulai }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">
                    Sampai Tanggal
                </label>

                <input type="date"
                       name="selesai"
                       class="form-control"
                       value="{{ $selesai }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">
                    Kategori
                </label>

                <select name="id_kategori"
                        class="form-select">

                    <option value="">
                        Semua Kategori
                    </option>

                    @foreach ($kategori as $item)
                        <option value="{{ $item->id_kategori }}"
                            @selected((string) $idKategori === (string) $item->id_kategori)>
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <button type="submit"
                            class="btn btn-primary flex-fill">

                        <i class="bi bi-search me-1"></i>
                        Tampilkan
                    </button>
               
                    <button type="submit"
                            formaction="{{ route('owner.buku-kas.pdf') }}"
                            class="btn btn-outline-primary">

                        <i class="bi bi-file-earmark-pdf me-1"></i>
                        Ekspor PDF
                    </button>

                </div>
            </div>

        </div>
    </form>

    @if ($errors->any())
        <div class="alert alert-danger mt-3 mb-0">
            {{ $errors->first() }}
        </div>
    @endif

</div>

{{-- RINGKASAN KEUANGAN --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="kas-summary">
            <div class="text-secondary fw-semibold">
                <i class="bi bi-arrow-down-circle text-success me-2"></i>
                Total Pemasukan
            </div>

            <h3 class="text-success">
                Rp {{ number_format($pemasukan, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="kas-summary">
            <div class="text-secondary fw-semibold">
                <i class="bi bi-arrow-up-circle text-danger me-2"></i>
                Total Pengeluaran
            </div>

            <h3 class="text-danger">
                Rp {{ number_format($pengeluaran, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="kas-summary">
            <div class="text-secondary fw-semibold">
                <i class="bi bi-graph-up-arrow text-primary me-2"></i>
                Laba Bersih
            </div>

            <h3 class="{{ $labaBersih < 0 ? 'text-danger' : 'text-primary' }}">
                Rp {{ number_format($labaBersih, 0, ',', '.') }}
            </h3>
        </div>
    </div>

</div>

{{-- TABEL TRANSAKSI --}}
<div class="kas-card">

    <h5 class="fw-bold mb-4">
        <i class="bi bi-journal-text text-primary me-2"></i>
        Riwayat Transaksi Kas
    </h5>

    <div class="table-responsive">
        <table class="table kas-table align-middle">

            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Nota</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($transaksi as $item)
                    <tr>
                        <td class="text-nowrap">
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $item->nama_kategori }}
                        </td>

                        <td>
                            {{ $item->keterangan ?: '-' }}
                        </td>

                        <td class="text-success fw-semibold text-nowrap">
                            @if ($item->jenis === 'Masuk')
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>

                        <td class="text-danger fw-semibold text-nowrap">
                            @if ($item->jenis === 'Keluar')
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                      
                        {{-- KOLOM BUKTI NOTA --}}
                        <td>
                            @if ($item->foto_nota)

                                <a
                                    href="{{ route('owner.buku-kas.nota', $item->id_kas) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-sm btn-outline-primary text-nowrap"
                                >
                                    <i class="bi bi-eye me-1"></i>
                                    Lihat Nota
                                </a>
                            @else
                                <span class="text-muted">-</span>

                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"
                            class="text-center text-secondary py-5">

                            <i class="bi bi-journal-x fs-2 d-block mb-2"></i>

                            Belum ada transaksi kas pada periode ini.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-3">
        {{ $transaksi->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
