<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kas_transaksi', function (Blueprint $table) {
            $table->id('id_kas');
            $table->foreignId('id_kategori')->constrained('kategori_kas', 'id_kategori')->restrictOnDelete();
            $table->foreignId('id_order')->nullable()->constrained('orders', 'id_order')->nullOnDelete();
            $table->foreignId('id_payroll')->nullable()->constrained('payroll', 'id_payroll')->nullOnDelete();
            $table->dateTime('tanggal');
            $table->decimal('nominal', 12, 2);
            $table->text('keterangan')->nullable();
            $table->string('foto_nota', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_transaksi');
    }
};
