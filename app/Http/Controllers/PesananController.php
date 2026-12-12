<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    // Menampilkan daftar pesanan
    public function index()
    {
        $pesanan = DB::table('pesanan')
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'pesanan.id_pengguna'
            )
            ->select(
                'pesanan.*',
                'users.nama as nama_pelanggan'
            )
            ->orderByDesc('pesanan.created_at')
            ->paginate(20);

        return view('admin.pesanan.index', compact('pesanan'));
    }

    // Menyimpan pesanan dan gambar referensi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pengguna' => 'required|exists:users,id',
            'id_desain' => 'required|exists:desain,id_desain',
            'jumlah' => 'required|integer|min:1',

            'konsep_desain' => 'nullable|string',
            'deskripsi_permintaan' => 'nullable|string',
            'tanggal_deadline' => 'nullable|date',

            'gambar_referensi' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload gambar referensi
        $gambar = null;

        if ($request->hasFile('gambar_referensi')) {
            $gambar = $request->file('gambar_referensi')
                ->store('referensi-pesanan', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $gambar) {

                // Mengambil data desain
                $desain = DB::table('desain')
                    ->where('id_desain', $validated['id_desain'])
                    ->lockForUpdate()
                    ->first();

                if (!$desain) {
                    throw ValidationException::withMessages([
                        'id_desain' => 'Produk desain tidak ditemukan.',
                    ]);
                }

                $jumlah = (int) $validated['jumlah'];

                // Memeriksa stok
                if ($desain->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Stok produk tidak mencukupi.',
                    ]);
                }

                // Menghitung total harga
                $harga = (float) $desain->harga;
                $totalHarga = $harga * $jumlah;

                // Membuat kode pesanan
                $kodePesanan = 'ORD-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(4));

                // Menyimpan pesanan
                $idPesanan = DB::table('pesanan')->insertGetId([
                    'kode_pesanan' => $kodePesanan,
                    'id_pengguna' => $validated['id_pengguna'],
                    'id_desain' => $desain->id_desain,
                    'nama_desain' => $desain->nama_desain,
                    'harga' => $harga,
                    'jumlah' => $jumlah,
                    'total_harga' => $totalHarga,
                    'status_pesanan' => 'menunggu_pembayaran',
                    'created_at' => now(),
                    'updated_at' => now(),
                ], 'id_pesanan');

                // Mengurangi stok produk
                DB::table('desain')
                    ->where('id_desain', $desain->id_desain)
                    ->decrement('stok', $jumlah);

                // Menyimpan permintaan desain dan gambar
                DB::table('request')->insert([
                    'id_pesanan' => $idPesanan,
                    'konsep_desain' => $validated['konsep_desain'] ?? null,
                    'deskripsi_permintaan' => $validated['deskripsi_permintaan'] ?? null,
                    'gambar_referensi' => $gambar,
                    'tanggal_deadline' => $validated['tanggal_deadline'] ?? null,
                ]);
            });

        } catch (\Throwable $e) {

            // Menghapus file jika penyimpanan database gagal
            if ($gambar) {
                Storage::disk('public')->delete($gambar);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil ditambahkan!');
    }
}
