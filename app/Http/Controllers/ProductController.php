<?php

namespace App\Http\Controllers;

use App\Models\Desain;

class ProductController extends Controller
{
    public function show(Desain $desain)
    {
        return response()->json($desain->load('kategori'));
    }
}
