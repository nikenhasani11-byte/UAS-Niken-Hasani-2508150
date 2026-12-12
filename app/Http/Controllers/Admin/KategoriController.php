<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return response()->json(Kategori::withCount('desain')->orderBy('nama_kategori')->paginate(25));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori,nama_kategori']]);

        return response()->json(['message' => 'Kategori berhasil dibuat.', 'kategori' => Kategori::create($data)], 201);
    }

    public function show(Kategori $kategori)
    {
        return response()->json($kategori->load('desain'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori,nama_kategori,' . $kategori->id],
        ]);
        $kategori->update($data);

        return response()->json(['message' => 'Kategori berhasil diperbarui.', 'kategori' => $kategori]);
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->desain()->exists()) {
            return response()->json(['message' => 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.'], 422);
        }

        $kategori->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus.']);
    }
}
