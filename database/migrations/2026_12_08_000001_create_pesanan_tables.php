<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pesanan')) {
            Schema::create('pesanan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('kode_pesanan', 40)->unique();
                $table->dateTime('tanggal_pesanan')->useCurrent();
                $table->decimal('total_harga', 12, 2)->default(0);
                $table->enum('status_pesanan', [
                    'menunggu_pembayaran', 'dibayar', 'diproses', 'revisi', 'selesai', 'dibatalkan',
                ])->default('menunggu_pembayaran');
                $table->text('catatan')->nullable();
                $table->timestamps();
                $table->index(['user_id', 'status_pesanan']);
            });
        }

        // Satu pesanan dapat berisi beberapa produk desain dalam keranjang.
        if (!Schema::hasTable('detail_pesanan')) {
            Schema::create('detail_pesanan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
                $table->foreignId('desain_id')->constrained('desain')->restrictOnDelete();
                $table->unsignedInteger('jumlah')->default(1);
                $table->decimal('harga_satuan', 12, 2);
                $table->decimal('subtotal', 12, 2);
                $table->timestamps();
                $table->unique(['pesanan_id', 'desain_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
    }
};
