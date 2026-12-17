@extends('layouts.owner')

@section('title', 'Dashboard Owner')

@push('styles')
<style>
    .hero-banner {
        background: linear-gradient(135deg, #f4f9ff 0%, #e1efff 55%, #cfe4ff 100%);
        border-radius: 20px;
        border: 1px solid #d7e7ff;
        padding: 1.5rem 2rem;
        min-height: 118px;
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }

    .hero-banner::after {
        content: "";
        position: absolute;
        right: -40px;
        bottom: -40px;
        width: 260px;
        height: 140px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.14) 0%, rgba(59, 130, 246, 0) 70%);
        pointer-events: none;
    }

    .hero-icon-box {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1d6fe8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.7rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(29, 111, 232, 0.12);
    }

    .stat-card {
        background: linear-gradient(180deg, #ffffff 0%, #f9fbff 100%);
        border-radius: 18px;
        border: 1px solid #e8eff8;
        padding: 1.25rem 1.35rem;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        color: #ffffff;
        flex-shrink: 0;
    }

    .stat-icon-blue { background: linear-gradient(135deg, #2589f5 0%, #1d6fe8 100%); }
    .stat-icon-green { background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); }
    .stat-icon-red { background: linear-gradient(135deg, #f87171 0%, #ef4444 100%); }

    .pct-badge {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.2rem 0.5rem;
        border-radius: 999px;
    }

    .pct-up { background-color: #dcfce7; color: #15803d; }
    .pct-down { background-color: #fee2e2; color: #b91c1c; }
    .pct-neutral { background-color: #f1f5f9; color: #475569; }

    .dash-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #eef2f7;
        padding: 1.25rem 1.35rem;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        height: 100%;
    }

    .dash-card-title {
        font-size: 0.98rem;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Kalender */
    .cal-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.25rem;
        text-align: center;
    }

    .cal-day-name {
        font-size: 0.74rem;
        font-weight: 600;
        color: #64748b;
        padding-bottom: 0.35rem;
    }

    .cal-cell {
        position: relative;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.82rem;
        font-weight: 500;
        cursor: pointer;
        border: none;
        background: transparent;
        color: #1e293b;
        transition: background-color 0.15s;
    }

    .cal-cell:hover:not(.cal-muted) {
        background-color: #eff6ff;
    }

    .cal-cell.cal-muted {
        color: #cbd5e1;
        cursor: default;
    }

    .cal-cell.cal-today {
        background-color: #1d6fe8;
        color: #ffffff;
        font-weight: 700;
    }

    .cal-cell.cal-selected:not(.cal-today) {
        background-color: #dbeafe;
        color: #1d4ed8;
        font-weight: 700;
    }

    .cal-dot {
        position: absolute;
        bottom: 3px;
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background-color: #2589f5;
    }

    .cal-today .cal-dot {
        background-color: #ffffff;
    }

    /* Status Karyawan */
    .emp-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e0f2fe;
        color: #0369a1;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .status-pill {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.28rem 0.7rem;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        white-space: nowrap;
    }

    .status-tersedia { background-color: #dcfce7; color: #15803d; }
    .status-bertugas { background-color: #fef3c7; color: #b45309; }
    .status-tidak-tersedia { background-color: #fee2e2; color: #b91c1c; }
    .status-belum { background-color: #f1f5f9; color: #475569; }

    /* Tugas Menunggu */
    .task-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.7rem 0.85rem;
        border-radius: 12px;
        background-color: #f8fafc;
        border: 1px solid #eef2f7;
    }

    .task-pill-blue { background-color: #dbeafe; color: #1d4ed8; }
    .task-pill-amber { background-color: #fef3c7; color: #b45309; }
    .task-pill-green { background-color: #dcfce7; color: #15803d; }
</style>
@endpush

@section('content')
    <!-- Banner Header -->
    <div class="hero-banner mb-4">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon-box">
                    <i class="bi bi-house-door-fill"></i>
                </div>
                <div>
                    <h1 class="h4 fw-bold text-dark mb-0">Dashboard Owner</h1>
                    <p class="text-secondary small mb-0">SIM-SDMK Delta Home Cleaning Madiun</p>
                </div>
            </div>

            <!-- Dekorasi Rumah & Kebersihan -->
            <div class="d-none d-md-block">
                <svg width="210" height="68" viewBox="0 0 210 68" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M126 30L158 8L190 30V62H126V30Z" fill="#FFFFFF" stroke="#93C5FD" stroke-width="2"/>
                    <path d="M120 32L158 6L196 32" stroke="#3B82F6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="148" y="40" width="20" height="22" rx="3" fill="#DBEAFE" stroke="#60A5FA" stroke-width="1.5"/>
                    <rect x="132" y="36" width="10" height="10" rx="2" fill="#E0F2FE"/>
                    <rect x="174" y="36" width="10" height="10" rx="2" fill="#E0F2FE"/>
                    <path d="M88 54L104 20" stroke="#60A5FA" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M80 56L94 46L98 58L82 60L80 56Z" fill="#93C5FD"/>
                    <circle cx="64" cy="24" r="3" fill="#60A5FA" fill-opacity="0.6"/>
                    <circle cx="74" cy="14" r="2" fill="#3B82F6" fill-opacity="0.5"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Empat Kartu Statistik -->
    <div class="row g-3 mb-4">
        <!-- Total Order -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon stat-icon-blue">
                        <i class="bi bi-calendar2-check"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-medium">Total Order</div>
                        <div class="fs-4 fw-bold text-dark">{{ number_format($totalOrder, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="text-end">
                    @if(!is_null($pctOrder))
                        <span class="pct-badge {{ $pctOrder >= 0 ? 'pct-up' : 'pct-down' }}">
                            {{ $pctOrder >= 0 ? '▲ +' : '▼ ' }}{{ $pctOrder }}%
                        </span>
                    @else
                        <span class="pct-badge pct-neutral">Bulan ini</span>
                    @endif
                    <svg class="d-block mt-2 ms-auto" width="68" height="24" viewBox="0 0 68 24" fill="none">
                        <path d="M2 20C12 18 18 10 28 14C38 18 48 6 66 4" stroke="#2589f5" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Karyawan -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon stat-icon-green">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-medium">Total Karyawan</div>
                        <div class="fs-4 fw-bold text-dark">{{ number_format($totalKaryawan, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="text-end">
                    <span class="pct-badge pct-up">Aktif</span>
                    <svg class="d-block mt-2 ms-auto" width="68" height="24" viewBox="0 0 68 24" fill="none">
                        <path d="M2 18C14 16 24 16 34 12C44 8 54 10 66 5" stroke="#22c55e" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon stat-icon-blue">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-medium">Total Pendapatan</div>
                        <div class="fs-5 fw-bold text-dark">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="text-end">
                    @if(!is_null($pctPendapatan))
                        <span class="pct-badge {{ $pctPendapatan >= 0 ? 'pct-up' : 'pct-down' }}">
                            {{ $pctPendapatan >= 0 ? '▲ +' : '▼ ' }}{{ $pctPendapatan }}%
                        </span>
                    @else
                        <span class="pct-badge pct-neutral">Bulan ini</span>
                    @endif
                    <svg class="d-block mt-2 ms-auto" width="68" height="24" viewBox="0 0 68 24" fill="none">
                        <path d="M2 20C16 14 26 16 38 10C50 4 58 8 66 3" stroke="#2589f5" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Pengeluaran -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon stat-icon-red">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-medium">Total Pengeluaran</div>
                        <div class="fs-5 fw-bold text-dark">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="text-end">
                    @if(!is_null($pctPengeluaran))
                        <span class="pct-badge {{ $pctPengeluaran <= 0 ? 'pct-up' : 'pct-down' }}">
                            {{ $pctPengeluaran >= 0 ? '▲ +' : '▼ ' }}{{ $pctPengeluaran }}%
                        </span>
                    @else
                        <span class="pct-badge pct-neutral">Bulan ini</span>
                    @endif
                    <svg class="d-block mt-2 ms-auto" width="68" height="24" viewBox="0 0 68 24" fill="none">
                        <path d="M2 16C14 19 24 12 36 15C48 18 56 10 66 8" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 2: Kalender, Ketersediaan Karyawan, Grafik -->
    <div class="row g-3 mb-4">
        <!-- Kalender Order Layanan -->
        <div class="col-12 col-lg-4 col-xl-3">
            <div class="dash-card d-flex flex-column">
                <div class="dash-card-title mb-3">
                    <i class="bi bi-calendar3 text-primary"></i>
                    <span>Kalender Order Layanan</span>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-2">
                    <button type="button" class="btn btn-sm btn-light rounded-circle" id="calPrev" aria-label="Bulan sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <span class="fw-bold small text-dark" id="calMonthYear"></span>
                    <button type="button" class="btn btn-sm btn-light rounded-circle" id="calNext" aria-label="Bulan berikutnya">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>

                <div class="cal-grid mb-1">
                    <div class="cal-day-name">Sen</div>
                    <div class="cal-day-name">Sel</div>
                    <div class="cal-day-name">Rab</div>
                    <div class="cal-day-name">Kam</div>
                    <div class="cal-day-name">Jum</div>
                    <div class="cal-day-name">Sab</div>
                    <div class="cal-day-name">Min</div>
                </div>
                <div class="cal-grid" id="calDays"></div>

                <div class="mt-3 pt-2 border-top small" id="calOrderDetail">
                    <span class="text-muted">Klik tanggal untuk melihat daftar order.</span>
                </div>
            </div>
        </div>

        <!-- Ketersediaan Karyawan -->
        <div class="col-12 col-lg-4 col-xl-4">
            <div class="dash-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="dash-card-title">
                        <i class="bi bi-people text-primary"></i>
                        <span>Ketersediaan Karyawan</span>
                    </div>
                </div>

                @forelse($karyawanList as $karyawan)
                    <div class="d-flex align-items-center justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="d-flex align-items-center gap-3">
                            <div class="emp-avatar">{{ $karyawan['inisial'] }}</div>
                            <div>
                                <div class="fw-semibold small text-dark">{{ $karyawan['nama'] }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">{{ $karyawan['posisi'] }}</div>
                            </div>
                        </div>
                        <span class="status-pill {{ $karyawan['badge_class'] }}">
                            <i class="bi bi-circle-fill" style="font-size: 0.45rem;"></i>
                            {{ $karyawan['status'] }}
                        </span>
                    </div>
                @empty
                    <div class="text-center text-muted py-4 small">
                        <i class="bi bi-people fs-3 d-block mb-2 text-secondary opacity-50"></i>
                        Belum ada data karyawan aktif.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Grafik Pendapatan & Pengeluaran -->
        <div class="col-12 col-lg-4 col-xl-5">
            <div class="dash-card d-flex flex-column">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="dash-card-title">
                        <i class="bi bi-bar-chart-fill text-primary"></i>
                        <span>Perbandingan Pendapatan &amp; Pengeluaran</span>
                    </div>
                </div>
                <div class="flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 230px; position: relative;">
                    @if(array_sum($chartPendapatan) == 0 && array_sum($chartPengeluaran) == 0)
                        <div class="text-center text-muted small py-4">
                            <i class="bi bi-bar-chart fs-2 d-block mb-2 text-primary opacity-50"></i>
                            Belum ada transaksi keuangan dalam 6 bulan terakhir.
                        </div>
                    @else
                        <canvas id="financeChart"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 3: Tugas Menunggu & Transaksi Terbaru -->
    <div class="row g-3">
        <!-- Tugas Menunggu -->
        <div class="col-12 col-lg-4">
            <div class="dash-card">
                <div class="dash-card-title mb-3">
                    <i class="bi bi-clipboard2-check text-primary"></i>
                    <span>Tugas Menunggu</span>
                </div>

                <div class="d-flex flex-column gap-2">
                    <div class="task-row">
                        <div>
                            <div class="fw-semibold small text-dark">Order Pending</div>
                            <div class="text-muted" style="font-size: 0.76rem;">Order baru menunggu penanganan</div>
                        </div>
                        <span class="status-pill task-pill-blue">{{ $orderPendingCount }} Order</span>
                    </div>

                    <div class="task-row">
                        <div>
                            <div class="fw-semibold small text-dark">Belum Ada Penugasan</div>
                            <div class="text-muted" style="font-size: 0.76rem;">Order belum memiliki petugas</div>
                        </div>
                        <span class="status-pill task-pill-amber">{{ $orderTanpaPenugasanCount }} Order</span>
                    </div>

                    <div class="task-row">
                        <div>
                            <div class="fw-semibold small text-dark">Pembayaran Belum Lunas</div>
                            <div class="text-muted" style="font-size: 0.76rem;">Status Belum Bayar atau DP</div>
                        </div>
                        <span class="status-pill task-pill-green">{{ $orderBelumLunasCount }} Order</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaksi Terbaru -->
        <div class="col-12 col-lg-8">
            <div class="dash-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="dash-card-title">
                        <i class="bi bi-arrow-left-right text-primary"></i>
                        <span>Transaksi Terbaru</span>
                    </div>
                </div>

                @if($transaksiTerbaru->isEmpty())
                    <div class="text-center text-muted py-4 small">
                        <i class="bi bi-receipt fs-2 d-block mb-2 text-secondary opacity-50"></i>
                        Belum ada transaksi kas yang tercatat.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead style="background-color: #eff6ff;">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Jenis</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksiTerbaru as $trx)
                                    @php
                                        $jenis = $trx->kategori->jenis ?? 'Masuk';
                                        $isMasuk = $jenis === 'Masuk';
                                    @endphp
                                    <tr>
                                        <td class="text-nowrap">{{ $trx->tanggal->translatedFormat('d M Y') }}</td>
                                        <td>{{ $trx->keterangan ?: '-' }}</td>
                                        <td>{{ $trx->kategori->nama_kategori ?? '-' }}</td>
                                        <td class="fw-semibold text-nowrap">Rp {{ number_format((float) $trx->nominal, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="status-pill {{ $isMasuk ? 'status-tersedia' : 'status-tidak-tersedia' }}">
                                                {{ $isMasuk ? 'Kas Masuk' : 'Kas Keluar' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    // 1. Kalender Order Layanan Interaktif
    (function () {
        const ordersByDate = @json($calendarOrders);
        const bulanNama = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const today = new Date();
        let currentMonth = today.getMonth();
        let currentYear = today.getFullYear();
        let selectedDateKey = null;

        const monthYearEl = document.getElementById('calMonthYear');
        const daysEl = document.getElementById('calDays');
        const detailEl = document.getElementById('calOrderDetail');

        function formatDateKey(year, month, day) {
            const m = String(month + 1).padStart(2, '0');
            const d = String(day).padStart(2, '0');
            return `${year}-${m}-${d}`;
        }

        function renderDetail(dateKey) {
            const items = ordersByDate[dateKey] || [];
            if (items.length === 0) {
                detailEl.innerHTML = `<span class="text-muted">Tidak ada order pada ${dateKey}.</span>`;
                return;
            }
            const listHtml = items.map(item => `
                <div class="d-flex justify-content-between align-items-center py-1">
                    <div>
                        <div class="fw-semibold text-dark">${item.nama_pelanggan}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">${item.jam}</div>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">${item.status}</span>
                </div>
            `).join('');
            detailEl.innerHTML = `<div class="fw-semibold mb-1 text-primary">Order (${dateKey})</div>${listHtml}`;
        }

        function renderCalendar() {
            monthYearEl.textContent = `${bulanNama[currentMonth]} ${currentYear}`;
            daysEl.innerHTML = '';

            const firstDay = new Date(currentYear, currentMonth, 1);
            const startOffset = (firstDay.getDay() + 6) % 7; // Senin = 0
            const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
            const prevMonthDays = new Date(currentYear, currentMonth, 0).getDate();

            for (let i = startOffset - 1; i >= 0; i--) {
                const cell = document.createElement('button');
                cell.type = 'button';
                cell.className = 'cal-cell cal-muted';
                cell.textContent = prevMonthDays - i;
                daysEl.appendChild(cell);
            }

            for (let d = 1; d <= daysInMonth; d++) {
                const dateKey = formatDateKey(currentYear, currentMonth, d);
                const cell = document.createElement('button');
                cell.type = 'button';
                cell.className = 'cal-cell';
                cell.textContent = d;

                const isToday = d === today.getDate() && currentMonth === today.getMonth() && currentYear === today.getFullYear();
                if (isToday) {
                    cell.classList.add('cal-today');
                }
                if (selectedDateKey === dateKey) {
                    cell.classList.add('cal-selected');
                }

                if (ordersByDate[dateKey] && ordersByDate[dateKey].length > 0) {
                    const dot = document.createElement('span');
                    dot.className = 'cal-dot';
                    cell.appendChild(dot);
                }

                cell.addEventListener('click', function () {
                    selectedDateKey = dateKey;
                    renderCalendar();
                    renderDetail(dateKey);
                });

                daysEl.appendChild(cell);
            }
        }

        document.getElementById('calPrev').addEventListener('click', function () {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            renderCalendar();
        });

        document.getElementById('calNext').addEventListener('click', function () {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendar();
        });

        renderCalendar();
    })();

    // 2. Chart.js Pendapatan & Pengeluaran
    (function () {
        const ctx = document.getElementById('financeChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    {
                        label: 'Pendapatan',
                        data: @json($chartPendapatan),
                        backgroundColor: '#2589f5',
                        borderRadius: 6,
                        barPercentage: 0.72,
                        categoryPercentage: 0.65
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($chartPengeluaran),
                        backgroundColor: '#2dd4bf',
                        borderRadius: 6,
                        barPercentage: 0.72,
                        categoryPercentage: 0.65
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 8
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const val = context.parsed.y || 0;
                                return `${context.dataset.label}: Rp ${val.toLocaleString('id-ID')}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return 'Rp ' + Number(value).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    })();
</script>
@endpush
