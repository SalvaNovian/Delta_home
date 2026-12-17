@extends('layouts.owner')

@section('title', 'Penggajian & Slip Gaji')

@push('styles')
<style>
    .gaji-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 24px;
    }

    .gaji-card {
        background: white;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
    }

    .gaji-table th {
        background: #edf4ff;
        color: #334155;
        padding: 14px;
        font-size: 13px;
        white-space: nowrap;
    }

    .gaji-table td {
        padding: 14px;
        font-size: 13px;
        vertical-align: middle;
    }

    .gaji-table tbody tr:hover {
        background: #f8fbff;
    }

    .gaji-total {
        background: #f0f6ff;
        border-radius: 12px;
        padding: 18px;
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="gaji-header d-flex justify-content-between align-items-center">
    <div>
        <h2 class="fw-bold mb-2">
            Penggajian & Slip Gaji
        </h2>

        <p class="text-secondary mb-0">
            Hitung upah otomatis dari kehadiran dan komisi
        </p>
    </div>

    <span class="badge bg-white text-primary border rounded-pill px-4 py-2">
        Owner
    </span>
</div>
{{-- PESAN BERHASIL --}}
@if (session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
    </div>
@endif

{{-- FILTER --}}
<div class="gaji-card">

    <h5 class="fw-bold mb-4">
        <i class="bi bi-calendar-check text-primary me-2"></i>
        Hitung Gaji Karyawan
    </h5>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="GET"
          action="{{ route('owner.penggajian.index') }}">

        <input type="hidden" name="hitung" value="1">

        <div class="row g-3 align-items-end">

            <div class="col-md-3">
                <label class="form-label fw-semibold">
                    Periode Mulai
                </label>

                <input type="date"
                       name="periode_mulai"
                       class="form-control"
                       value="{{ $mulai }}"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">
                    Periode Selesai
                </label>

                <input type="date"
                       name="periode_selesai"
                       class="form-control"
                       value="{{ $selesai }}"
                       required>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    Karyawan
                </label>

                <select name="id_karyawan"
                        class="form-select">

                    <option value="">Semua Karyawan</option>

                    @foreach ($daftarKaryawan as $pegawai)
                        <option value="{{ $pegawai->id_karyawan }}"
                            @selected((string) $idKaryawan === (string) $pegawai->id_karyawan)>
                            {{ $pegawai->nama_karyawan }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-2">
                <button type="submit"
                        class="btn btn-primary w-100">

                    <i class="bi bi-calculator me-1"></i>
                    Hitung Gaji

                </button>
            </div>

        </div>
    </form>
</div>

{{-- HASIL PERHITUNGAN --}}
<div class="gaji-card">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-table text-primary me-2"></i>
        Hasil Perhitungan Gaji
    </h5>

    @if ($sudahHitung)

        <p class="text-secondary small">
            Periode: {{ $mulai }} sampai {{ $selesai }}
        </p>

        <div class="table-responsive">
            <table class="table gaji-table align-middle">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Penuh</th>
                        <th>1/2 Hari</th>
                        <th>Upah</th>
                        <th>Komisi</th>
                        <th>Potongan</th>
                        <th>Total Gaji</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($hasil as $item)
                        <tr>
                            <td class="fw-semibold">
                                {{ $item->nama_karyawan }}
                            </td>

                            <td>{{ $item->penuh }}</td>
                            <td>{{ $item->setengah }}</td>

                            <td>
                                Rp {{ number_format($item->upah, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($item->komisi, 0, ',', '.') }}
                            </td>

                            {{-- POTONGAN --}}
                            <td>
                                @if ($item->tersimpan)

                                    Rp {{ number_format($item->potongan, 0, ',', '.') }}

                                @else

                                    <form
                                        id="form-slip-{{ $item->id_karyawan }}"
                                        method="POST"
                                        action="{{ route('owner.penggajian.store') }}"
                                    >
                                        @csrf

                                        <input type="hidden"
                                            name="id_karyawan"
                                            value="{{ $item->id_karyawan }}">

                                        <input type="hidden"
                                            name="periode_mulai"
                                            value="{{ $mulai }}">

                                        <input type="hidden"
                                            name="periode_selesai"
                                            value="{{ $selesai }}">

                                        <input type="number"
                                            name="potongan"
                                            class="form-control form-control-sm js-potongan"
                                            value="0"
                                            min="0"
                                            max="{{ $item->total_gaji }}"
                                            step="0.01"
                                            data-id="{{ $item->id_karyawan }}"
                                            data-gaji-kotor="{{ $item->total_gaji }}"
                                            style="min-width: 125px;"
                                            required>
                                    </form>

                                @endif
                            </td>

                            {{-- TOTAL GAJI --}}
                            <td class="fw-bold text-primary">
                                <span
                                    class="js-total-gaji"
                                    id="total-{{ $item->id_karyawan }}"
                                    data-nilai="{{ $item->total_gaji }}"
                                >
                                    Rp {{ number_format($item->total_gaji, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if ($item->tersimpan)

                                    @if ($item->status_bayar === 'Dibayar')
                                        <span class="badge bg-success">
                                            Dibayar
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Belum Dibayar
                                        </span>
                                    @endif

                                @else
                                    <span class="badge bg-secondary">
                                        Pratinjau
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td>

                            @if ($item->tersimpan)

                                @if ($item->status_bayar === 'Dibayar')

                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Sudah Dibayar
                                    </span>

                                @else

                                    <form
                                        action="{{ route('owner.penggajian.bayar', $item->id_payroll) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin gaji karyawan ini sudah dibayarkan?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm btn-success text-nowrap">

                                            <i class="bi bi-cash-coin me-1"></i>
                                            Tandai Dibayar

                                        </button>
                                    </form>
                                @endif
                            @else   

                                    <button
                                        type="submit"
                                        form="form-slip-{{ $item->id_karyawan }}"
                                        class="btn btn-sm btn-primary text-nowrap"
                                    >
                                        <i class="bi bi-save me-1"></i>
                                        Simpan Slip
                                    </button>

                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9"
                                class="text-center text-muted py-4">
                                Tidak ada karyawan yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="gaji-total d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
            <span class="fw-semibold">Total Gaji Karyawan</span>

            <h5 class="text-primary fw-bold mb-0">
                Rp {{ number_format($hasil->sum('total_gaji'), 0, ',', '.') }}
            </h5>
        </div>

        <div class="d-flex gap-2 flex-wrap mt-4">
            <button class="btn btn-primary" disabled>
                <i class="bi bi-check-circle me-1"></i>
                Tandai Dibayar
            </button>

            <button class="btn btn-outline-primary" disabled>
                <i class="bi bi-printer me-1"></i>
                Cetak Slip Gaji (PDF)
            </button>
        </div>

        <p class="text-secondary small mt-3 mb-0">
            Hasil ini masih pratinjau. Penyimpanan slip,
            pengisian potongan, pembayaran, dan cetak PDF
            akan diaktifkan pada tahap berikutnya.
        </p>

    @else

        <div class="text-center text-secondary py-5">
            <i class="bi bi-calculator fs-1 d-block mb-3"></i>

            Pilih periode dan klik Hitung Gaji
            untuk melihat rekap penggajian.
        </div>

    @endif

</div>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.js-potongan').forEach(function (input) {

    input.addEventListener('input', function () {

        const id = this.dataset.id;
        const gajiKotor = Number(this.dataset.gajiKotor);
        const potongan = Math.max(0, Number(this.value) || 0);

        const total = Math.max(0, gajiKotor - potongan);

        const elemen = document.getElementById('total-' + id);

        elemen.dataset.nilai = total;
        elemen.textContent = 'Rp ' +
            new Intl.NumberFormat('id-ID', {
                maximumFractionDigits: 2
            }).format(total);

        // Perbarui total seluruh karyawan
        let totalSemua = 0;

        document.querySelectorAll('.js-total-gaji')
            .forEach(function (item) {
                totalSemua += Number(item.dataset.nilai);
            });

        const ringkasan = document.getElementById('total-semua');

        if (ringkasan) {
            ringkasan.textContent = 'Rp ' +
                new Intl.NumberFormat('id-ID', {
                    maximumFractionDigits: 2
                }).format(totalSemua);
        }
    });
});
</script>
@endpush