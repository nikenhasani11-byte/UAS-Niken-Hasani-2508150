<?php

namespace App\Http\Controllers;

use App\Models\Desain;
use Illuminate\Http\Request;

class CartController extends Controller
{
    
    public function index()
    {
        $cart = session()->get('cart', []);

        $ids = array_keys($cart);

        $designs = Desain::whereIn('id_desain', $ids)
            ->get()
            ->keyBy('id_desain');

        $cartItems = collect($cart)->map(function ($item, $id) use ($designs) {

            $desain = $designs->get($id);

            if (!$desain) {
                return null;
            }

            $jumlah = (int) $item['jumlah'];

            return [
                'desain' => $desain,
                'jumlah' => $jumlah,
                'subtotal' => $desain->harga * $jumlah,
            ];

        })->filter();

        $total = $cartItems->sum('subtotal');

        return view('user.cart.index', compact(
            'cartItems',
            'total'
        ));
    }
    
    public function add(Request $request)
    {
        $validated = $request->validate([
            'id_desain' => [
                'required',
                'integer',
                'exists:desain,id_desain',
            ],
            'jumlah' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $desain = Desain::findOrFail($validated['id_desain']);

        // Periksa ketersediaan produk
        if ($desain->status !== 'tersedia' || $desain->stok < 1) {
            return back()->with('error', 'Produk sudah habis.');
        }

        $jumlah = (int) $validated['jumlah'];

        // Ambil keranjang dari session
        $cart = session()->get('cart', []);

        $id = (string) $desain->id_desain;

        // Periksa jumlah produk yang sudah ada di keranjang
        $jumlahLama = (int) ($cart[$id]['jumlah'] ?? 0);

        $jumlahBaru = $jumlahLama + $jumlah;

        // Periksa stok
        if ($jumlahBaru > $desain->stok) {
            return back()->with(
                'error',
                'Jumlah pembelian melebihi stok yang tersedia.'
            );
        }

        // Simpan produk ke keranjang
        $cart[$id] = [
            'id_desain' => $desain->id_desain,
            'nama_produk' => $desain->nama_produk,
            'harga' => $desain->harga,
            'gambar_desain' => $desain->gambar_desain,
            'jumlah' => $jumlahBaru,
        ];

        session()->put('cart', $cart);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }


    public function update(Request $request, int $desain)
    {
        $data = $request->validate(['jumlah' => ['required', 'integer', 'min:1', 'max:99']]);
        $product = Desain::findOrFail($desain);

        if ($data['jumlah'] > $product->stok) {
            return response()->json(['message' => 'Jumlah melebihi stok yang tersedia.'], 422);
        }

        $cart = session('cart', []);
        $cart[$product->id] = $data['jumlah'];
        session(['cart' => $cart]);

        return response()->json(['message' => 'Keranjang diperbarui.', 'cart' => $cart]);
    }

    public function remove($desain)
    {
        // Ambil data keranjang
        $cart = session()->get('cart', []);

        // Ubah ID menjadi string agar sesuai dengan key session
        $id = (string) $desain;

        // Periksa apakah produk tersedia di keranjang
        if (!isset($cart[$id])) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        // Hapus produk dari keranjang
        unset($cart[$id]);

        // Simpan kembali session keranjang
        session()->put('cart', $cart);

        // Kembali ke halaman keranjang
        return redirect()
            ->route('cart.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

}
