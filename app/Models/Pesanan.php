<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    public function desain()
    {
        return $this->belongsTo(
            Desain::class,
            'id_desain',
            'id_desain'
        );
    }
}