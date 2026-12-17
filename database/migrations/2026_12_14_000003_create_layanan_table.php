<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->id('id_layanan');
            $table->enum('kategori', ['Pembersihan Tempat', 'Pembersihan Barang']);
            $table->string('nama_layanan', 100);
            $table->decimal('tarif_jasa', 12, 2);
            $table->decimal('komisi_standar', 10, 2);
            $table->enum('status_aktif', ['Aktif', 'Non-Aktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
