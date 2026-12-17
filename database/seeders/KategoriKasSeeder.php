<?php

namespace Database\Seeders;

use App\Models\KategoriKas;
use Illuminate\Database\Seeder;

class KategoriKasSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriList = [
            ['nama_kategori' => 'DP Jasa', 'jenis' => 'Masuk'],
            ['nama_kategori' => 'Pelunasan Jasa', 'jenis' => 'Masuk'],
            ['nama_kategori' => 'Chemical', 'jenis' => 'Keluar'],
            ['nama_kategori' => 'BBM', 'jenis' => 'Keluar'],
            ['nama_kategori' => 'Servis Alat', 'jenis' => 'Keluar'],
            ['nama_kategori' => 'Gaji', 'jenis' => 'Keluar'],
            ['nama_kategori' => 'Lain-lain', 'jenis' => 'Keluar'],
        ];

        foreach ($kategoriList as $item) {
            KategoriKas::firstOrCreate(
                [
                    'nama_kategori' => $item['nama_kategori'],
                    'jenis' => $item['jenis'],
                ]
            );
        }
    }
}
