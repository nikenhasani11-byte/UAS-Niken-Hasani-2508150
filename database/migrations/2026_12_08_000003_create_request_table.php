<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('request')) {
            Schema::create('request', function (Blueprint $table) {
                $table->id('id_permintaan');
                $table->foreignId('id_pesanan')->constrained('pesanan', 'id')->cascadeOnDelete();
                $table->string('konsep_desain', 150);
                $table->text('deskripsi_permintaan');
                $table->string('gambar_referensi')->nullable();
                $table->date('tanggal_deadline');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('request');
    }
};
