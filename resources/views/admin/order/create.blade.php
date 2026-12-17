
@extends('layouts.admin')

@section('title', 'Tambah Order')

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

    .order-card h5 {
        font-weight: 700;
        margin-bottom: 22px;
    }

    .order-card .form-label {
        font-weight: 600;
        font-size: 14px;
    }

    .layanan-table th {
        background: #edf4ff;
        padding: 13px;
        white-space: nowrap;
    }

    .layanan-table td {
        padding: 13px;
        vertical-align: middle;
    }

    .petugas-item {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 10px;
    }

    .total-box {
        background: #edf4ff;
        border-radius: 12px;
        padding: 18px;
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
<div class="order-header d-flex justify-content-between align-items-center">
    <div>
        <h2 class="fw-bold mb-2">Tambah Order</h2>

        <p class="text-secondary mb-0">
            Buat order pelanggan dan jadwalkan tim kebersihan
        </p>
    </div>

    <span class="badge bg-white text-primary border rounded-pill px-4 py-2">
        Admin
    </span>
</div>

{{-- PESAN ERROR --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Order belum berhasil disimpan.</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ route('admin.order.store') }}">

    @csrf

    {{-- DATA PELANGGAN --}}
    <div class="order-card">
        <h5>
            <i class="bi bi-person text-primary me-2"></i>
            Data Pelanggan
        </h5>

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Nama Pelanggan *</label>

                <input type="text"
                       name="nama_pelanggan"
                       class="form-control"
                       value="{{ old('nama_pelanggan') }}"
                       maxlength="100"
                       required>
            </div>

            <div class="col-md-6">
                <label class="form-label">No. Telepon</label>

                <input type="text"
                       name="no_telepon_pelanggan"
                       class="form-control"
                       value="{{ old('no_telepon_pelanggan') }}"
                       maxlength="15">
            </div>

            <div class="col-12">
                <label class="form-label">Lokasi Pengerjaan *</label>

                <textarea name="lokasi_pengerjaan"
                          class="form-control"
                          rows="2"
                          required>{{ old('lokasi_pengerjaan') }}</textarea>
            </div>

        </div>
    </div>

    {{-- JADWAL --}}
    <div class="order-card">
        <h5>
            <i class="bi bi-calendar-event text-primary me-2"></i>
            Jadwal Pengerjaan
        </h5>

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Waktu Mulai *</label>

                <input type="datetime-local"
                       name="waktu_mulai"
                       class="form-control"
                       value="{{ old('waktu_mulai') }}"
                       required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Waktu Selesai *</label>

                <input type="datetime-local"
                       name="waktu_selesai"
                       class="form-control"
                       value="{{ old('waktu_selesai') }}"
                       required>
            </div>

        </div>

        <p class="text-secondary small mt-3 mb-0">
            Sistem memeriksa bentrok jadwal petugas saat
            tombol Simpan Order ditekan.
        </p>
    </div>

    {{-- PILIH LAYANAN --}}
    <div class="order-card">
        <h5>
            <i class="bi bi-bucket text-primary me-2"></i>
            Pilih Layanan
        </h5>

        <p class="text-secondary small">
            Masukkan jumlah pekerjaan pada layanan yang dipilih.
            Isi 0 untuk layanan yang tidak digunakan.
        </p>

        <div class="table-responsive">
            <table class="table layanan-table align-middle">
                <thead>
                    <tr>
                        <th>Nama Layanan</th>
                        <th>Kategori</th>
                        <th>Harga Satuan</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($layananAktif as $layanan)
                        <tr class="js-baris-layanan"
                            data-harga="{{ $layanan->tarif_jasa }}">

                            <td class="fw-semibold">
                                {{ $layanan->nama_layanan }}
                            </td>

                            <td>
                                {{ $layanan->kategori }}
                            </td>

                            <td class="text-nowrap">
                                Rp {{ number_format($layanan->tarif_jasa, 0, ',', '.') }}
                            </td>

                            <td>
                                <input
                                    type="number"
                                    name="layanan[{{ $layanan->id_layanan }}]"
                                    class="form-control form-control-sm js-qty"
                                    value="{{ old('layanan.' . $layanan->id_layanan, 0) }}"
                                    min="0"
                                    max="999"
                                    step="1"
                                    style="width: 90px;"
                                    required>
                            </td>

                            <td class="fw-semibold text-nowrap js-subtotal">
                                Rp 0
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5"
                                class="text-center text-secondary py-4">
                                Belum ada layanan aktif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="row g-3 mt-2">
            <div class="col-md-6">
                <label class="form-label">Diskon (Rp)</label>

                <input type="number"
                       name="diskon"
                       id="diskon"
                       class="form-control"
                       value="{{ old('diskon', 0) }}"
                       min="0"
                       step="0.01"
                       required>
            </div>

            <div class="col-md-6">
                <div class="total-box">
                    <div class="text-secondary small">
                        Total Harga Setelah Diskon
                    </div>

                    <h4 class="fw-bold text-primary mb-0 mt-2"
                        id="totalHarga">
                        Rp 0
                    </h4>

                    <small class="text-danger d-none"
                           id="peringatanDiskon">
                        Diskon melebihi total harga layanan.
                    </small>
                </div>
            </div>
        </div>

    </div>

    {{-- PILIH PETUGAS --}}
    <div class="order-card">
        <h5>
            <i class="bi bi-people text-primary me-2"></i>
            Pilih Petugas
        </h5>

        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Pilih minimal satu petugas.

            Sistem akan memeriksa jadwal dan absensi
            sebelum menyimpan order.

            Petugas yang sedang Izin, Sakit, Cuti,
            atau Alpha tidak dapat ditugaskan.
        </div>

        <div class="row">
            @forelse ($karyawanAktif as $pegawai)
                <div class="col-md-6">
                    <div class="petugas-item">
                        <div class="form-check">

                            <input type="checkbox"
                                   name="petugas[]"
                                   value="{{ $pegawai->id_karyawan }}"
                                   class="form-check-input"
                                   id="petugas-{{ $pegawai->id_karyawan }}"
                                   @checked(in_array(
                                       (string) $pegawai->id_karyawan,
                                       array_map('strval', old('petugas', []))
                                   ))>

                            <label class="form-check-label"
                                   for="petugas-{{ $pegawai->id_karyawan }}">

                                <strong>{{ $pegawai->nama_karyawan }}</strong>

                                <span class="d-block text-secondary small">
                                    {{ $pegawai->posisi }}
                                </span>
                            </label>

                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <p class="text-secondary">
                        Belum ada karyawan aktif.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- CATATAN --}}
    <div class="order-card">
        <h5>
            <i class="bi bi-chat-left-text text-primary me-2"></i>
            Catatan Order
        </h5>

        <textarea name="catatan"
                  class="form-control"
                  rows="3"
                  placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
    </div>

    {{-- TOMBOL --}}
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="{{ route('admin.order.index') }}"
           class="btn btn-light border px-4">
            <i class="bi bi-arrow-left me-1"></i>
            Batal
        </a>

        <button type="submit"
                class="btn btn-primary px-4"
                @disabled($layananAktif->isEmpty() || $karyawanAktif->isEmpty())>

            <i class="bi bi-check-circle me-1"></i>
            Simpan Order
        </button>

    </div>

</form>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const barisLayanan = document.querySelectorAll('.js-baris-layanan');
    const inputDiskon = document.getElementById('diskon');
    const totalHarga = document.getElementById('totalHarga');
    const peringatan = document.getElementById('peringatanDiskon');

    const formatRupiah = (nilai) => {
        return 'Rp ' + new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 2
        }).format(nilai);
    };

    function hitungTotal() {
        let total = 0;

        barisLayanan.forEach(function (baris) {
            const harga = Number(baris.dataset.harga);
            const qty = Math.max(
                0,
                Number(baris.querySelector('.js-qty').value) || 0
            );

            const subtotal = harga * qty;

            baris.querySelector('.js-subtotal').textContent =
                formatRupiah(subtotal);

            total += subtotal;
        });

        const diskon = Math.max(
            0,
            Number(inputDiskon.value) || 0
        );

        peringatan.classList.toggle('d-none', diskon <= total);

        totalHarga.textContent = formatRupiah(
            Math.max(0, total - diskon)
        );
    }

    document.querySelectorAll('.js-qty').forEach(function (input) {
        input.addEventListener('input', hitungTotal);
    });

    inputDiskon.addEventListener('input', hitungTotal);

    hitungTotal();
});
</script>
@endpush