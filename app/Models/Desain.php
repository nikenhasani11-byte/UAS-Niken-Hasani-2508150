<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Desain extends Model
{
    protected $table = 'desain';

    protected $primaryKey = 'id_desain';

    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
        'gambar_desain',
        'status',
    ];

    public $incrementing = true;

    protected $keyType = 'int';
    
    // Relasi dengan kategori
    public function kategori()
    {
        return $this->belongsTo(
            Kategori::class,
            'id_kategori',
            'id_kategori'
        );
    }

    // Relasi dengan pesanan
    public function detailPesanan()
    {
        return $this->hasMany(
            Pesanan::class,
            'id_desain',
            'id_desain'
        );
    }
}

