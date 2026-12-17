<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id('id_absensi');
            $table->foreignId('id_karyawan')->constrained('karyawan', 'id_karyawan')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('status_kehadiran', ['Hadir', 'Izin', 'Sakit', 'Cuti', 'Alpha']);
            $table->enum('jenis_hari', ['Penuh', 'Setengah'])->nullable();
            $table->time('jam_checkin')->nullable();
            $table->time('jam_checkout')->nullable();
            $table->string('keterangan', 255)->nullable();
            $table->unique(['id_karyawan', 'tanggal']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
