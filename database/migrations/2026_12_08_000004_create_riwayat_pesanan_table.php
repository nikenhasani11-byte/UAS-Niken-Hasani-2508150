<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('riwayat_pesanan')) {
            Schema::create('riwayat_pesanan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
                $table->string('status_sebelumnya', 40)->nullable();
                $table->string('status_baru', 40);
                $table->text('catatan')->nullable();
                $table->foreignId('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->index(['pesanan_id', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pesanan');
    }
};
