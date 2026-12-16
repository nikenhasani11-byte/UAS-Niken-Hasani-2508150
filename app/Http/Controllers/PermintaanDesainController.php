<?php

namespace App\Http\Controllers;

use App\Models\PermintaanDesain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PermintaanDesainController extends Controller
{
    protected $table = 'request';

    protected $primaryKey = 'id_permintaan';

    protected $fillable = [
        'id_pesanan',
        'konsep_desain',
        'deskripsi_permintaan',
        'gambar_referensi',
        'tanggal_deadline',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_deadline' => 'date',
        ];
    }
}