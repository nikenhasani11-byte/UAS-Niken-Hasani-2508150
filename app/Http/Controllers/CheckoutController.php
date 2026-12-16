<?php

namespace App\Http\Controllers;

use App\Models\Desain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CheckoutController extends Controller
{

    public function create()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $items = [];

        foreach ($cart as $key => $item) {
            $id = is_array($item)
                ? ($item['id_desain'] ?? $key)
                : $key;

            $jumlah = is_array($item)
                ? ($item['jumlah'] ?? 0)
                : $item;

            $items[] = [
                'id_desain' => (int) $id,
                'jumlah' => (int) $jumlah,
            ];
        }

        $ids = collect($items)
            ->pluck('id_desain')
            ->unique()
            ->all();

        $designs = Desain::whereIn('id_desain', $ids)
            ->get()
            ->keyBy('id_desain');

        $checkoutItems = collect($items)->map(function ($item) use ($designs) {
            $desain = $designs->get($item['id_desain']);

            if (!$desain) {
                return null;
            }

            return [
                'desain' => $desain,
                'jumlah' => $item['jumlah'],
                'subtotal' => $desain->harga * $item['jumlah'],
            ];
        });

        if ($checkoutItems->contains(null)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Ada produk yang tidak ditemukan.');
        }

        $total = $checkoutItems->sum('subtotal');

        return view('user.checkout.index', compact(
            'checkoutItems',
            'total'
        ));
    }
    public function store(Request $request)
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()
            ->route('cart.index')
            ->with('error', 'Keranjang masih kosong.');
    }

    // Validasi permintaan desain
        $validated = $request->validate([
        'deskripsi' => 'required|string',
        'palet_warna' => 'nullable|string|max:150',
        'gambar_referensi' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        'tanggal_deadline' => 'required|date|after_or_equal:today',
    ]);

    // Upload gambar referensi
    $gambarPath = null;

    if ($request->hasFile('gambar_referensi')) {
        $gambarPath = $request->file('gambar_referensi')
            ->store('referensi-desain', 'public');
    }

    $kodePesanan = 'RPK-' . now()->format('ymdHis')
        . '-' . Str::upper(Str::random(4));

    try {

        DB::transaction(function () use (
            $cart,
            $request,
            $validated,
            $kodePesanan,
            $gambarPath
        ) {

            $items = [];

            foreach ($cart as $key => $item) {

                $idDesain = (int) (
                    is_array($item)
                        ? ($item['id_desain'] ?? $key)
                        : $key
                );

                $jumlah = (int) (
                    is_array($item)
                        ? ($item['jumlah'] ?? 0)
                        : $item
                );

                if ($idDesain < 1 || $jumlah < 1) {
                    throw new RuntimeException(
                        'Data keranjang tidak valid.'
                    );
                }

                $items[] = [
                    'id_desain' => $idDesain,
                    'jumlah' => $jumlah,
                ];
            }

            $ids = collect($items)
                ->pluck('id_desain')
                ->unique()
                ->values()
                ->all();

            $products = Desain::whereIn('id_desain', $ids)
                ->lockForUpdate()
                ->get()
                ->keyBy('id_desain');

            foreach ($items as $item) {

                $desain = $products->get($item['id_desain']);
                $jumlah = $item['jumlah'];

                if (!$desain) {
                    throw new RuntimeException(
                        'Produk tidak ditemukan.'
                    );
                }

                if (
                    $desain->status !== 'tersedia' ||
                    $jumlah > $desain->stok
                ) {
                    throw new RuntimeException(
                        'Stok produk ' .
                        $desain->nama_produk .
                        ' tidak mencukupi.'
                    );
                }

                $harga = (float) $desain->harga;
                $subtotal = $harga * $jumlah;

                // 1. Simpan pesanan
                $idPesanan = DB::table('pesanan')->insertGetId([
                    'kode_pesanan' => $kodePesanan,
                    'id_pengguna' => $request->user()->id,
                    'id_desain' => $desain->id_desain,
                    'nama_desain' => $desain->nama_produk,
                    'harga' => $harga,
                    'jumlah' => $jumlah,
                    'total_harga' => $subtotal,
                    'status_pesanan' => 'menunggu_pembayaran',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // 2. Simpan detail ke tabel REQUEST
                    DB::table('request')->insert([
                    'id_pesanan' => $idPesanan,
                    'deskripsi' => $validated['deskripsi'],
                    'palet_warna' => $validated['palet_warna'] ?? null,
                    'gambar_referensi' => $gambarPath,
                    'tanggal_deadline' => $validated['tanggal_deadline'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // 3. Kurangi stok produk
                $stokBaru = (int) $desain->stok - $jumlah;

                $desain->update([
                    'stok' => $stokBaru,
                    'status' => $stokBaru > 0
                        ? 'tersedia'
                        : 'habis',
                ]);
            }
        });

    } catch (RuntimeException $exception) {

        if ($gambarPath) {
            Storage::disk('public')->delete($gambarPath);
        }

        return redirect()
            ->route('cart.index')
            ->with('error', $exception->getMessage());

    } catch (\Throwable $exception) {

        if ($gambarPath) {
            Storage::disk('public')->delete($gambarPath);
        }

        throw $exception;
    }

    session()->forget('cart');

    return redirect()
        ->route('checkout.payment', [
            'kodePesanan' => $kodePesanan
        ])
        ->with(
            'success',
            'Pesanan berhasil dibuat. Silakan lakukan pembayaran.'
        );
}

    public function payment($kodePesanan)
    {
    // Ambil pesanan milik customer yang sedang login
    $pesanan = DB::table('pesanan')
        ->where('kode_pesanan', $kodePesanan)
        ->where('id_pengguna', auth()->id())
        ->get();

    if ($pesanan->isEmpty()) {
        abort(404, 'Pesanan tidak ditemukan.');
    }

    // Menghitung total pembayaran
    $total = $pesanan->sum('total_harga');

    return view('user.pembayaran.index', compact(
        'pesanan',
        'total',
        'kodePesanan'
    ));
}

}