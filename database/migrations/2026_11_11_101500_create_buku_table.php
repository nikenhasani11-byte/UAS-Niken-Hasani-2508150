<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('desain')) {
            Schema::create('desain', function (Blueprint $table) {

                // Primary Key
                $table->id('id_desain');

                // Relasi ke tabel kategori
                $table->foreignId('id_kategori')
                    ->nullable()
                    ->constrained('kategori', 'id_kategori')
                    ->nullOnDelete();

                // Informasi desain
                $table->string('nama_desain', 150);
                $table->text('deskripsi')->nullable();
                $table->decimal('harga', 12, 2)->default(0);
                $table->unsignedInteger('stok')->default(0);
                $table->string('gambar_desain')->nullable();

                // Status desain
                $table->string('status', 30)->nullable();

                // Waktu pembuatan dan perubahan data
                $table->timestamps();

                // Index
                $table->index(['id_kategori', 'nama_desain']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('desain');
    }
};