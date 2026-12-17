@extends('layouts.admin')

@section('title', 'Input Absensi')

@push('styles')
<style>
    .absensi-header {
        background: linear-gradient(110deg, #f7fbff, #d7e8ff);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 24px;
    }

    .absensi-card {
        background: white;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 5px 22px rgba(31,72,130,.06);
    }

    .absensi-table th {
        background: #edf4ff;
        color: #334155;
        font-size: 13px;
        padding: 14px;
        white-space: nowrap;
    }

    .absensi-table td {
        padding: 12px;
        font-size: 13px;
        vertical-align: middle;
    }

    .absensi-table .form-control,
    .absensi-table .form-select {
        min-width: 125px;
    }

    @media (max-width: 768px) {
        .absensi-header,
        .absensi-card {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="absensi-header d-flex justify-content-between align-items-center gap-3">
    <div>
        <h2 class="fw-bold mb-2">Input Absensi</h2>
        <p class="text-secondary mb-0">
            Catat kehadiran harian karyawan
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

{{-- PESAN ERROR --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Data absensi belum dapat disimpan.</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- FILTER TANGGAL --}}
<div class="absensi-card">
    <h5 class="fw-bold mb-3">
        <i class="bi bi-calendar3 text-primary me-2"></i>
        Pilih Tanggal Absensi
    </h5>

    <form method="GET"
          action="{{ route('admin.absensi.index') }}">

        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    Tanggal
                </label>

                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ $tanggal }}"
                       required>
            </div>

            <div class="col-md-2">
                <button type="submit"
                        class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>
                    Tampilkan
                </button>
            </div>
        </div>
    </form>
</div>

{{-- DAFTAR ABSENSI --}}
<div class="absensi-card">

    <h5 class="fw-bold mb-2">
        <i class="bi bi-people text-primary me-2"></i>
        Daftar Kehadiran Karyawan
    </h5>

    <p class="text-secondary small mb-4">
        Tanggal:
        {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
    </p>

    @if ($karyawan->isNotEmpty())

        <form method="POST"
              action="{{ route('admin.absensi.store') }}"
              id="formAbsensi">

            @csrf

            <input type="hidden"
                   name="tanggal"
                   value="{{ $tanggal }}">

            <div class="table-responsive">
                <table class="table absensi-table align-middle">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Status Kehadiran</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Jenis Hari</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($karyawan as $pegawai)
                            <tr>
                                <td>
                                    <div class="fw-semibold">
                                        {{ $pegawai->nama_karyawan }}
                                    </div>
                                    <small class="text-secondary">
                                        {{ $pegawai->posisi }}
                                    </small>
                                </td>

                                {{-- STATUS KEHADIRAN --}}
                                <td>
                                    <select
                                        name="absensi[{{ $pegawai->id_karyawan }}][status_kehadiran]"
                                        class="form-select form-select-sm js-status"
                                        required
                                    >
                                        <option value="">
                                            Pilih Status
                                        </option>

                                        @foreach (['Hadir', 'Izin', 'Sakit', 'Cuti', 'Alpha'] as $status)
                                            <option value="{{ $status }}"
                                                @selected(
                                                    old(
                                                        'absensi.' . $pegawai->id_karyawan . '.status_kehadiran',
                                                        $pegawai->status_kehadiran
                                                    ) === $status
                                                )>
                                                {{ $status }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                {{-- JAM MASUK --}}
                                <td>
                                    <input
                                        type="time"
                                        name="absensi[{{ $pegawai->id_karyawan }}][jam_checkin]"
                                        class="form-control form-control-sm js-detail-hadir"
                                        value="{{ old(
                                            'absensi.' . $pegawai->id_karyawan . '.jam_checkin',
                                            $pegawai->jam_checkin
                                                ? substr($pegawai->jam_checkin, 0, 5)
                                                : ''
                                        ) }}"
                                    >
                                </td>

                                {{-- JAM PULANG --}}
                                <td>
                                    <input
                                        type="time"
                                        name="absensi[{{ $pegawai->id_karyawan }}][jam_checkout]"
                                        class="form-control form-control-sm js-detail-hadir"
                                        value="{{ old(
                                            'absensi.' . $pegawai->id_karyawan . '.jam_checkout',
                                            $pegawai->jam_checkout
                                                ? substr($pegawai->jam_checkout, 0, 5)
                                                : ''
                                        ) }}"
                                    >
                                </td>

                                {{-- JENIS HARI --}}
                                <td>
                                    <select
                                        name="absensi[{{ $pegawai->id_karyawan }}][jenis_hari]"
                                        class="form-select form-select-sm js-detail-hadir"
                                    >
                                        <option value="">Pilih</option>

                                        @foreach (['Penuh', 'Setengah'] as $jenis)
                                            <option value="{{ $jenis }}"
                                                @selected(
                                                    old(
                                                        'absensi.' . $pegawai->id_karyawan . '.jenis_hari',
                                                        $pegawai->jenis_hari
                                                    ) === $jenis
                                                )>
                                                {{ $jenis }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                {{-- KETERANGAN --}}
                                <td>
                                    <input
                                        type="text"
                                        name="absensi[{{ $pegawai->id_karyawan }}][keterangan]"
                                        class="form-control form-control-sm"
                                        maxlength="255"
                                        placeholder="Opsional"
                                        value="{{ old(
                                            'absensi.' . $pegawai->id_karyawan . '.keterangan',
                                            $pegawai->keterangan
                                        ) }}"
                                    >
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle me-2"></i>
                Untuk status Hadir, isi jam masuk, jam pulang,
                dan jenis hari. Acuan awal: sampai 4 jam
                disarankan Setengah, selebihnya Penuh.
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit"
                        class="btn btn-primary px-4">
                    <i class="bi bi-save me-2"></i>
                    Simpan Absensi
                </button>
            </div>
        </form>

    @else

        <div class="text-center py-5 text-secondary">
            <i class="bi bi-people fs-1 d-block mb-2"></i>
            Belum ada karyawan aktif.
        </div>

    @endif
</div>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.js-status').forEach(function (select) {

    function aturInput() {
        const baris = select.closest('tr');
        const hadir = select.value === 'Hadir';

        baris.querySelectorAll('.js-detail-hadir')
            .forEach(function (field) {
                field.disabled = !hadir;
                field.required = hadir;
            });
    }

    select.addEventListener('change', aturInput);
    aturInput();
});
</script>
@endpush