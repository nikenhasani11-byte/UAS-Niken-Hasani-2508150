<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Poster',
            'Media Sosial',
            'ID Card',
            'Banner',
            'Infografis',
        ] as $nama) {
            Kategori::firstOrCreate(['nama_kategori' => $nama]);
        }
    }
}
