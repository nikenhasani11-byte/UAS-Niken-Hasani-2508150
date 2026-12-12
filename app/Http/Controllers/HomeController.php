<?php

namespace App\Http\Controllers;

use App\Models\Desain;
use App\Models\Kategori;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        $designs = Desain::with('kategori')->where('stok', '>', 0)->latest()->take(4)->get();

        return view('user.home', compact('designs'));
    }

    public function katalogDesain(Request $request)
    {
        $query = Desain::with('kategori')->where('stok', '>', 0)->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->integer('kategori'));
        }

        $designs = $query->paginate(9);
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('user.desain.product-grid', compact('designs', 'kategori'));
    }

    // Nama metode lama dipertahankan untuk kompatibilitas route/controller.
    public function katalogBuku(Request $request)
    {
        return $this->katalogDesain($request);
    }
}
