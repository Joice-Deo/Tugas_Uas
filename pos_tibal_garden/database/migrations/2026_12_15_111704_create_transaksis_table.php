<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan')->unique();
            $table->string('nama_pelanggan')->default('Umum');
            $table->unsignedBigInteger('user_id'); // ID Kasir yang melayani
            $table->enum('metode_pembayaran', ['Tunai', 'QRIS']); // SRS BR-003
            $table->integer('total_bayar');
            $table->integer('uang_diterima')->default(0);
            $table->integer('kembalian')->default(0);
            $table->integer('keep_change')->default(0); // Kembalian tidak diambil (SRS FR-006)
            $table->string('status')->default('Lunas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
