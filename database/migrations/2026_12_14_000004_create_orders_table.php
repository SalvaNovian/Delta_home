<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id('id_order');
            $table->string('nama_pelanggan', 100);
            $table->string('no_telepon_pelanggan', 15)->nullable();
            $table->text('lokasi_pengerjaan');
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');
            $table->enum('status_pengerjaan', ['Pending', 'On Progress', 'Completed'])->default('Pending');
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->enum('status_bayar', ['Belum Bayar', 'DP', 'Lunas'])->default('Belum Bayar');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
