<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll', function (Blueprint $table) {
            $table->id('id_payroll');
            $table->foreignId('id_karyawan')->constrained('karyawan', 'id_karyawan')->restrictOnDelete();
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->integer('jumlah_hari_penuh')->default(0);
            $table->integer('jumlah_setengah_hari')->default(0);
            $table->decimal('total_upah', 12, 2)->default(0);
            $table->decimal('total_komisi', 12, 2)->default(0);
            $table->decimal('potongan', 12, 2)->default(0);
            $table->decimal('total_gaji', 12, 2)->default(0);
            $table->enum('status_bayar', ['Belum Dibayar', 'Dibayar'])->default('Belum Dibayar');
            $table->date('tanggal_bayar')->nullable();
            $table->unique(['id_karyawan', 'periode_mulai', 'periode_selesai']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll');
    }
};
