<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Buku Kas</title>

    <style>
        @page {
            margin: 28px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #26354a;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #1769e8;
            padding-bottom: 14px;
            margin-bottom: 22px;
        }

        .header h2 {
            color: #12346b;
            font-size: 19px;
            margin: 0 0 7px;
        }

        .header p {
            color: #64748b;
            margin: 0;
        }

        .judul {
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 18px;
        }

        .filter-info {
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .summary {
            width: 100%;
            border-spacing: 8px;
            margin-bottom: 22px;
        }

        .summary td {
            width: 33.33%;
            background: #edf4ff;
            border: 1px solid #dce5f0;
            padding: 14px;
        }

        .summary .label {
            font-size: 10px;
            color: #64748b;
        }

        .summary .nilai {
            margin-top: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #12346b;
        }

        .transaksi {
            width: 100%;
            border-collapse: collapse;
        }

        .transaksi th {
            background: #1769e8;
            color: white;
            padding: 10px 8px;
            border: 1px solid #dce5f0;
            text-align: left;
        }

        .transaksi td {
            border: 1px solid #dce5f0;
            padding: 9px 8px;
            vertical-align: top;
            overflow-wrap: break-word;
        }

        .transaksi tr:nth-child(even) td {
            background: #f5f8ff;
        }

        .transaksi thead {
            display: table-header-group;
        }

        .transaksi tr {
            page-break-inside: avoid;
        }

        .kanan {
            text-align: right;
        }

        .footer {
            margin-top: 30px;
            font-size: 9px;
            color: #64748b;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <h2>DELTA HOME CLEANING MADIUN</h2>
        <p>Sistem Informasi Manajemen SDM dan Keuangan</p>
    </div>

    <div class="judul">
        LAPORAN BUKU KAS DAN KEUANGAN
    </div>

    {{-- INFORMASI FILTER --}}
    <div class="filter-info">
        <strong>Periode:</strong>
        {{ \Carbon\Carbon::parse($mulai)->format('d/m/Y') }}
        s/d
        {{ \Carbon\Carbon::parse($selesai)->format('d/m/Y') }}

        <br>

        <strong>Kategori:</strong>
        {{ $namaKategori }}
    </div>

    {{-- RINGKASAN --}}
    <table class="summary">
        <tr>
            <td>
                <div class="label">TOTAL PEMASUKAN</div>
                <div class="nilai">
                    Rp {{ number_format($pemasukan, 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="label">TOTAL PENGELUARAN</div>
                <div class="nilai">
                    Rp {{ number_format($pengeluaran, 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="label">LABA BERSIH</div>
                <div class="nilai">
                    Rp {{ number_format($labaBersih, 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    {{-- TABEL TRANSAKSI --}}
    <table class="transaksi">
        <thead>
            <tr>
                <th width="13%">Tanggal</th>
                <th width="17%">Kategori</th>
                <th width="32%">Keterangan</th>
                <th width="15%" class="kanan">Masuk</th>
                <th width="15%" class="kanan">Keluar</th>
                <th width="8%">Nota</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($transaksi as $item)
                <tr>
                    <td>
                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        {{ $item->nama_kategori }}
                    </td>

                    <td>
                        {{ $item->keterangan ?: '-' }}
                    </td>

                    <td class="kanan">
                        @if ($item->jenis === 'Masuk')
                            Rp {{ number_format($item->nominal, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>

                    <td class="kanan">
                        @if ($item->jenis === 'Keluar')
                            Rp {{ number_format($item->nominal, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        {{ $item->foto_nota ? 'Ada' : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        <p>
            Jumlah Transaksi:
            <strong>{{ $transaksi->count() }}</strong>
        </p>

        <p>
            Dicetak pada:
            {{ now()->format('d/m/Y H:i') }}
        </p>

        <p>
            Laporan ini dihasilkan oleh SIM-SDMK
            Delta Home Cleaning Madiun.
        </p>
    </div>

</body>
</html>
