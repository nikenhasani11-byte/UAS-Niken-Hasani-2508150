<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPesanan extends Model
{
    protected $table = 'riwayat_pesanan';

    protected $fillable = ['pesanan_id', 'status_sebelumnya', 'status_baru', 'catatan', 'diubah_oleh'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function pengubah()
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }
}
