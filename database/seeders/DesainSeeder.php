<?php

namespace Database\Seeders;

use App\Models\Desain;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class DesainSeeder extends Seeder
{
    public function run(): void
    {
        $contoh = [
            [
                'nama' => 'Infografis',
                'deskripsi' => 'Infografis adalah penyajian informasi, data, atau pengetahuan secara visual yang menggabungkan teks singkat dan elemen grafis.',
                'harga' => 50000,
                'kategori' => 'Poster',
            ],
            [
                'nama' => 'Poster Kegiatan',
                'deskripsi' => 'Poster kegiatan adalah media publikasi visual (berupa gabungan gambar dan teks) yang dibuat untuk menginformasikan sekaligus mengajak orang banyak agar hadir atau ikut serta dalam suatu acara. ',
                'harga' => 20000,
                'kategori' => 'Poster',
            ],
            [
                'nama' => 'ID Card Organisasi',
                'deskripsi' => 'ID card adalah kartu resmi yang memuat informasi identitas seseorang untuk menunjukkan status, peran, atau hak aksesnya di suatu tempat atau acara.',
                'harga' => 12000,
                'kategori' => 'ID Card',
            ],
            [
                'nama' => 'Poster Promosi',
                'deskripsi' => 'Poster promosi adalah media visual yang dirancang khusus untuk memperkenalkan, menarik minat, dan mendorong audiens membeli produk, menggunakan jasa, atau memanfaatkan penawaran tertentu.',
                'harga' => 15000,
                'kategori' => 'Poster',
            ],
            [
                'nama' => 'Banner Kegiatan',
                'deskripsi' => 'Banner kegiatan adalah media publikasi visual (berupa gabungan gambar dan teks) yang dibuat untuk menginformasikan sekaligus mengajak orang banyak agar hadir atau ikut serta dalam suatu acara.',
                'harga' => 25000,
                'kategori' => 'Banner & Spanduk',
            ],
        ];

        foreach ($contoh as $item) {

            // Mencari kategori berdasarkan nama
            $kategori = Kategori::where(
                'nama_kategori',
                $item['kategori']
            )->first();

            // Menyimpan data desain
            Desain::firstOrCreate(
                [
                    'nama_desain' => $item['nama'],
                ],
                [
                    'id_kategori' => $kategori?->id_kategori,
                    'deskripsi' => $item['deskripsi'],
                    'harga' => $item['harga'],
                    'stok' => 20,
                    'gambar_desain' => null,
                    'status' => 'aktif',
                ]
            );
        }
    }
}