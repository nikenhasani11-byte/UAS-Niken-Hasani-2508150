<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Desain;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class DesainController extends Controller
{
    public function index()
    {
        $designs = Desain::with('kategori')
            ->latest()
            ->paginate(10);

        return view('admin.desain.index', compact('designs'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        $desain = new Desain();

        return view('admin.desain.create', compact(
            'kategori',
            'desain'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validatedProductData($request);

        if ($request->hasFile('gambar_produk')) {

            $gambar = $request->file('gambar_produk');

            $data['gambar_desain'] = $gambar->store(
                'desain',
                'public'
            );
        }

        Desain::create($data);

        return redirect()
            ->route('admin.desain.index')
            ->with('success', 'Produk desain berhasil ditambahkan.');
    }

    public function show($id)
    {
        $desain = Desain::with('kategori')
            ->findOrFail($id);

        return view('admin.desain.show', compact('desain'));
    }

    public function edit(string $id)
    {
        $desain = Desain::findOrFail($id);

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.desain.edit', compact(
            'desain',
            'kategori'
        ));
    }


public function update(Request $request, $id)
{
    // Mengambil data produk berdasarkan ID
    $desain = Desain::findOrFail($id);

    // Validasi data produk
    $data = $this->validatedProductData($request, $desain);

    // Jika ada gambar baru yang diunggah
    if ($request->hasFile('gambar_produk')) {

        $gambarLama = $desain->gambar_desain;

        // Simpan gambar baru
        $data['gambar_desain'] = $request
            ->file('gambar_produk')
            ->store('desain', 'public');

        // Hapus gambar lama setelah gambar baru tersimpan
        if ($gambarLama) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($gambarLama);
        }
    }

    // Perbarui data produk
    $desain->update($data);

    return redirect()
        ->route('admin.desain.index')
        ->with('success', 'Produk desain berhasil diperbarui.');
}


    public function destroy(string $desain)
    {
        $product = Desain::findOrFail($desain);

        if ($product->detailPesanan()->exists()) {
            return redirect()->route('admin.desain.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah tercatat dalam pesanan.');
        }

        if ($product->gambar_produk) {
            Storage::disk('public')->delete($product->gambar_produk);
        }

        $product->delete();

        return redirect()->route('admin.desain.index')
            ->with('success', 'Produk desain berhasil dihapus.');
    }


        private function validatedProductData(Request $request, ?Desain $product = null): array
        {
            // Menyesuaikan field dengan struktur tabel desain
            $payload = [
                'id_kategori' => $request->input('id_kategori'),
                'nama_produk' => $request->input('nama_produk'),
                'deskripsi' => $request->input('deskripsi'),
                'harga' => $request->input('harga'),
                'stok' => $request->input('stok'),
                'gambar_desain' => $product?->gambar_desain,
                'status' => ((int) $request->input('stok', 0) > 0)
                    ? 'tersedia'
                    : 'habis',
            ];

            // Validasi data produk
            $validator = Validator::make($payload, [
                'id_kategori' => [
                    'required',
                    'integer',
                    'exists:kategori,id_kategori',
                ],
                'nama_produk' => [
                    'required',
                    'string',
                    'max:150',
                ],
                'deskripsi' => [
                    'nullable',
                    'string',
                ],
                'harga' => [
                    'required',
                    'numeric',
                    'min:0',
                ],
                'stok' => [
                    'required',
                    'integer',
                    'min:0',
                ],
                'gambar_desain' => [
                    'nullable',
                    'string',
                    'max:255',
                ],
                'status' => [
                    'required',
                    'in:tersedia,habis',
                ],
            ], [
                'id_kategori.required' => 'Kategori wajib dipilih.',
                'nama_produk.required' => 'Nama produk wajib diisi.',
                'harga.required' => 'Harga produk wajib diisi.',
                'stok.required' => 'Stok produk wajib diisi.',
            ]);

            $data = $validator->validate();

            // Validasi upload gambar
            if ($request->hasFile('gambar_produk')) {
                $request->validate([
                'gambar_produk' => [
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],
            ]);
        }

            return $data;
        }

}
