<?php

namespace App\Http\Controllers;

use App\Models\Desain;

class ProductController extends Controller
{
    public function show($id)
    {
        $desain = Desain::with('kategori')
            ->findOrFail($id);

        return view('user.desain.show', compact('desain'));
    }
}