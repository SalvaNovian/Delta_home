<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan', function (Blueprint $table) {
            $table->id('id_penugasan');
            $table->foreignId('id_order')->constrained('orders', 'id_order')->cascadeOnDelete();
            $table->foreignId('id_karyawan')->constrained('karyawan', 'id_karyawan')->restrictOnDelete();
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');
            $table->decimal('komisi', 12, 2)->default(0);
            $table->unique(['id_order', 'id_karyawan']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penugasan');
    }
};
