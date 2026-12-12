<?php

namespace App\Http\Controllers;

use App\Models\Desain;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $ids = array_map('intval', array_keys($cart));
        $products = Desain::whereIn('id', $ids)->get()->keyBy('id');
        $items = [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $product = $products->get((int) $id);
            if (!$product) {
                continue;
            }

            $subtotal = (float) $product->harga * (int) $quantity;
            $total += $subtotal;
            $items[] = [
                'desain' => $product,
                'jumlah' => (int) $quantity,
                'subtotal' => $subtotal,
            ];
        }

        return response()->json(['items' => $items, 'total' => $total]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'id_produk' => ['required', 'integer', 'exists:desain,id'],
            'jumlah' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Desain::findOrFail($data['id_produk']);
        $jumlah = (int) ($data['jumlah'] ?? 1);
        $cart = session('cart', []);
        $newQuantity = (int) ($cart[$product->id] ?? 0) + $jumlah;

        if ($newQuantity > $product->stok) {
            return back()->with('error', 'Jumlah produk melebihi stok yang tersedia.');
        }

        $cart[$product->id] = $newQuantity;
        session(['cart' => $cart]);

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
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

    public function remove(int $desain)
    {
        $cart = session('cart', []);
        unset($cart[$desain]);
        session(['cart' => $cart]);

        return response()->json(['message' => 'Produk dihapus dari keranjang.', 'cart' => $cart]);
    }
}
