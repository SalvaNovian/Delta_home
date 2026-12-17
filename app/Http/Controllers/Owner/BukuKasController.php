<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class BukuKasController extends Controller
{
    public function index(Request $request): View
    {
        // Hanya Owner yang boleh mengakses
        abort_unless(
            $request->user()?->role === 'Owner',
            403
        );

        // Validasi filter
        $filter = $request->validate([
            'mulai' => [
                'nullable',
                'date_format:Y-m-d',
            ],
            'selesai' => [
                'nullable',
                'date_format:Y-m-d',
            ],
            'id_kategori' => [
                'nullable',
                'integer',
                Rule::exists('kategori_kas', 'id_kategori'),
            ],
        ]);

        // Default periode bulan berjalan
        $mulai = $filter['mulai']
            ?? now()->startOfMonth()->toDateString();

        $selesai = $filter['selesai']
            ?? now()->endOfMonth()->toDateString();

        if ($mulai > $selesai) {
            throw ValidationException::withMessages([
                'selesai' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            ]);
        }

        $idKategori = $filter['id_kategori'] ?? null;

        // Daftar kategori untuk filter
        $kategori = DB::table('kategori_kas')
            ->orderBy('nama_kategori')
            ->get();

        // Query dasar untuk transaksi kas
        $query = DB::table('kas_transaksi as kas')
            ->join(
                'kategori_kas as kat',
                'kas.id_kategori',
                '=',
                'kat.id_kategori'
            )
            ->whereBetween('kas.tanggal', [
                $mulai . ' 00:00:00',
                $selesai . ' 23:59:59',
            ]);

        // Filter kategori bila dipilih
        if ($idKategori !== null) {
            $query->where('kas.id_kategori', $idKategori);
        }

        // Ringkasan keuangan sesuai filter
        $ringkasan = (clone $query)
            ->selectRaw("
                COALESCE(SUM(
                    CASE WHEN kat.jenis = 'Masuk'
                    THEN kas.nominal ELSE 0 END
                ), 0) AS pemasukan
            ")
            ->selectRaw("
                COALESCE(SUM(
                    CASE WHEN kat.jenis = 'Keluar'
                    THEN kas.nominal ELSE 0 END
                ), 0) AS pengeluaran
            ")
            ->first();

        $pemasukan = (float) $ringkasan->pemasukan;
        $pengeluaran = (float) $ringkasan->pengeluaran;
        $labaBersih = $pemasukan - $pengeluaran;

        // Daftar transaksi kas
        $transaksi = (clone $query)
            ->select(
                'kas.id_kas',
                'kas.tanggal',
                'kas.keterangan',
                'kas.nominal',
                'kas.foto_nota',
                'kat.nama_kategori',
                'kat.jenis'
            )
            ->orderByDesc('kas.tanggal')
            ->orderByDesc('kas.id_kas')
            ->paginate(10)
            ->withQueryString();

        return view('owner.buku_kas.index', compact(
            'kategori',
            'transaksi',
            'mulai',
            'selesai',
            'idKategori',
            'pemasukan',
            'pengeluaran',
            'labaBersih'
        ));
    }

// Ekspor laporan Buku Kas ke PDF
public function exportPdf(Request $request)
{
    // Hanya Owner yang boleh mengekspor laporan
    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    // Validasi filter
    $filter = $request->validate([
        'mulai' => [
            'nullable',
            'date_format:Y-m-d',
        ],
        'selesai' => [
            'nullable',
            'date_format:Y-m-d',
        ],
        'id_kategori' => [
            'nullable',
            'integer',
            Rule::exists('kategori_kas', 'id_kategori'),
        ],
    ]);

    // Default bulan berjalan
    $mulai = $filter['mulai']
        ?? now()->startOfMonth()->toDateString();

    $selesai = $filter['selesai']
        ?? now()->endOfMonth()->toDateString();

    if ($mulai > $selesai) {
        throw ValidationException::withMessages([
            'selesai' =>
                'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);
    }

    $idKategori = $filter['id_kategori'] ?? null;

    // Nama kategori untuk judul laporan
    $namaKategori = $idKategori !== null
        ? DB::table('kategori_kas')
            ->where('id_kategori', $idKategori)
            ->value('nama_kategori')
        : 'Semua Kategori';

    // Query yang sama dengan halaman Buku Kas
    $query = DB::table('kas_transaksi as kas')
        ->join(
            'kategori_kas as kat',
            'kas.id_kategori',
            '=',
            'kat.id_kategori'
        )
        ->whereBetween('kas.tanggal', [
            $mulai . ' 00:00:00',
            $selesai . ' 23:59:59',
        ]);

    // Filter kategori
    if ($idKategori !== null) {
        $query->where('kas.id_kategori', $idKategori);
    }

    // Hitung total pemasukan dan pengeluaran
    $ringkasan = (clone $query)
        ->selectRaw("
            COALESCE(SUM(
                CASE WHEN kat.jenis = 'Masuk'
                THEN kas.nominal ELSE 0 END
            ), 0) AS pemasukan
        ")
        ->selectRaw("
            COALESCE(SUM(
                CASE WHEN kat.jenis = 'Keluar'
                THEN kas.nominal ELSE 0 END
            ), 0) AS pengeluaran
        ")
        ->first();

    $pemasukan = (float) $ringkasan->pemasukan;
    $pengeluaran = (float) $ringkasan->pengeluaran;
    $labaBersih = $pemasukan - $pengeluaran;

    // Ambil seluruh transaksi sesuai filter
    // Tidak menggunakan paginate untuk PDF
    $transaksi = (clone $query)
        ->select(
            'kas.id_kas',
            'kas.tanggal',
            'kas.keterangan',
            'kas.nominal',
            'kas.foto_nota',
            'kat.nama_kategori',
            'kat.jenis'
        )
        ->orderBy('kas.tanggal')
        ->orderBy('kas.id_kas')
        ->get();

    // Membuat dokumen PDF
    $pdf = Pdf::loadView(
        'owner.buku_kas.pdf',
        compact(
            'mulai',
            'selesai',
            'namaKategori',
            'transaksi',
            'pemasukan',
            'pengeluaran',
            'labaBersih'
        )
    )->setPaper('a4', 'landscape');

    // Unduh laporan
    return $pdf->download(
        'Laporan-Buku-Kas-' .
        $mulai . '-sd-' . $selesai . '.pdf'
    );
}
// Menampilkan bukti nota transaksi kas
public function lihatNota(Request $request, int $id_kas)
{
    // Hanya Owner yang dapat membuka nota
    abort_unless(
        $request->user()?->role === 'Owner',
        403
    );

    // Cari transaksi kas
    $kas = DB::table('kas_transaksi')
        ->where('id_kas', $id_kas)
        ->first();

    abort_if($kas === null, 404);

    // Ambil lokasi file nota
    $path = trim((string) $kas->foto_nota);

    // Pastikan path aman dan tidak kosong
    abort_if(
        $path === '' ||
        str_starts_with($path, '/') ||
        str_contains($path, '..') ||
        str_contains($path, '\\') ||
        str_contains($path, '://'),
        404
    );

    // Asumsi: nota disimpan pada disk private "local"
    $disk = Storage::disk('local');

    // Pastikan file benar-benar tersedia
    abort_unless(
        $disk->exists($path),
        404,
        'File bukti nota tidak ditemukan.'
    );

    // Hanya izinkan file gambar atau PDF
    $mime = $disk->mimeType($path);

    abort_unless(
        in_array($mime, [
            'image/jpeg',
            'image/png',
            'image/webp',
            'application/pdf'
        ], true),
        415,
        'Format bukti nota tidak didukung.'
    );

    // Tampilkan file langsung di browser
    return $disk->response(
        $path,
        basename($path),
        [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
        ],
        'inline'
    );
}
}
