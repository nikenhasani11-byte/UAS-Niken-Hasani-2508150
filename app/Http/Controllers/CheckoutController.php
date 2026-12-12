<?php

namespace App\Http\Controllers;

use App\Models\Desain;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\RiwayatPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return response()->json(['message' => 'Keranjang masih kosong.'], 422);
        }

        try {
            $order = DB::transaction(function () use ($cart, $request) {
                $products = Desain::whereIn('id', array_keys($cart))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $total = 0;
                $lines = [];

                foreach ($cart as $id => $quantity) {
                    $product = $products->get((int) $id);
                    $quantity = (int) $quantity;

                    if (!$product || $quantity < 1 || $quantity > $product->stok) {
                        throw new RuntimeException('Stok produk berubah atau tidak mencukupi. Periksa kembali keranjang.');
                    }

                    $unitPrice = (float) $product->harga;
                    $subtotal = $unitPrice * $quantity;
                    $total += $subtotal;
                    $lines[] = compact('product', 'quantity', 'unitPrice', 'subtotal');
                }

                $order = Pesanan::create([
                    'user_id' => $request->user()->id,
                    'kode_pesanan' => 'RPK-' . now()->format('ymdHis') . '-' . Str::upper(Str::random(4)),
                    'tanggal_pesanan' => now(),
                    'total_harga' => $total,
                    'status_pesanan' => 'menunggu_pembayaran',
                    'catatan' => $request->input('catatan'),
                ]);

                foreach ($lines as $line) {
                    DetailPesanan::create([
                        'pesanan_id' => $order->id,
                        'desain_id' => $line['product']->id,
                        'jumlah' => $line['quantity'],
                        'harga_satuan' => $line['unitPrice'],
                        'subtotal' => $line['subtotal'],
                    ]);

                    $line['product']->decrement('stok', $line['quantity']);
                }

                RiwayatPesanan::create([
                    'pesanan_id' => $order->id,
                    'status_sebelumnya' => null,
                    'status_baru' => 'menunggu_pembayaran',
                    'catatan' => 'Pesanan dibuat oleh pelanggan.',
                    'diubah_oleh' => $request->user()->id,
                ]);

                return $order->load('detailPesanan.desain');
            });
        } catch (RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        session()->forget('cart');

        return response()->json([
            'message' => 'Checkout berhasil. Stok produk telah diperbarui.',
            'pesanan' => $order,
        ], 201);
    }
}
