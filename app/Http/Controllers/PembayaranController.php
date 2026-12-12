<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function store(Request $request, Pesanan $pesanan)
    {
        abort_unless($pesanan->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'metode_pembayaran' => ['required', 'string', 'max:50'],
            'bukti_pembayaran' => ['nullable', 'image', 'max:5120'],
            'referensi_gateway' => ['nullable', 'string', 'max:150'],
        ]);

        if ($pesanan->status_pesanan === 'dibatalkan' || $pesanan->status_pesanan === 'selesai') {
            return response()->json(['message' => 'Pesanan ini tidak menerima pembayaran lagi.'], 422);
        }

        if ($request->hasFile('bukti_pembayaran')) {
            $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        }

        $payment = Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'metode_pembayaran' => $data['metode_pembayaran'],
            'jumlah_bayar' => $pesanan->total_harga,
            'status_pembayaran' => 'menunggu_verifikasi',
            'referensi_gateway' => $data['referensi_gateway'] ?? null,
            'bukti_pembayaran' => $data['bukti_pembayaran'] ?? null,
            'tanggal_pembayaran' => now(),
        ]);

        return response()->json([
            'message' => 'Data pembayaran berhasil dikirim dan menunggu verifikasi admin.',
            'pembayaran' => $payment,
        ], 201);
    }
}
