<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanDesain extends Model
{
    protected $table = 'request';
    protected $primaryKey = 'id_permintaan';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan', 'konsep_desain', 'deskripsi_permintaan', 'gambar_referensi', 'tanggal_deadline',
    ];

    protected function casts(): array
    {
        return ['tanggal_deadline' => 'date'];
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }
}
