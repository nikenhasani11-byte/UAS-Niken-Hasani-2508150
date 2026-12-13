<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\RiwayatPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
{
    $pesanan = DB::table('pesanan')
        ->leftJoin('users', 'users.id', '=', 'pesanan.id_pengguna')
        ->select(
            'pesanan.*',
            'users.nama as nama_pelanggan'
        )
        ->orderByDesc('pesanan.created_at')
        ->paginate(20);

    return view('admin.pesanan.index', compact('pesanan'));
}

    public function show(Pesanan $pesanan)
    {
        return response()->json($pesanan->load(
            'user:id,name,email', 'detailPesanan.desain', 'pembayaran', 'permintaanDesain', 'riwayat'
        ));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status_pesanan' => ['required', 'in:menunggu_pembayaran,dibayar,diproses,revisi,selesai,dibatalkan'],
            'catatan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($request, $pesanan, $data) {
            $pesanan = Pesanan::whereKey($pesanan->id)->lockForUpdate()->firstOrFail();
            $previous = $pesanan->status_pesanan;
            $next = $data['status_pesanan'];

            if ($previous === 'dibatalkan' && $next !== 'dibatalkan') {
                abort(422, 'Pesanan yang sudah dibatalkan tidak dapat diaktifkan kembali.');
            }

            if ($previous !== 'dibatalkan' && $next === 'dibatalkan') {
                $details = $pesanan->detailPesanan()->with('desain')->lockForUpdate()->get();
                foreach ($details as $detail) {
                    $detail->desain?->increment('stok', $detail->jumlah);
                }
            }

            $pesanan->update(['status_pesanan' => $next]);

            RiwayatPesanan::create([
                'pesanan_id' => $pesanan->id,
                'status_sebelumnya' => $previous,
                'status_baru' => $next,
                'catatan' => $data['catatan'] ?? null,
                'diubah_oleh' => $request->user()->id,
            ]);
        });

        return response()->json([
            'message' => 'Status pesanan berhasil diperbarui.',
            'pesanan' => $pesanan->fresh(),
        ]);
    }
}
