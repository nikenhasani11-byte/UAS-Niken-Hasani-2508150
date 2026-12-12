<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pembayaran')) {
            Schema::create('pembayaran', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
                $table->string('metode_pembayaran', 50);
                $table->decimal('jumlah_bayar', 12, 2);
                $table->enum('status_pembayaran', [
                    'menunggu_verifikasi', 'berhasil', 'ditolak', 'gagal',
                ])->default('menunggu_verifikasi');
                $table->string('referensi_gateway', 150)->nullable();
                $table->string('bukti_pembayaran')->nullable();
                $table->dateTime('tanggal_pembayaran')->nullable();
                $table->timestamps();
                $table->index(['pesanan_id', 'status_pembayaran']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
