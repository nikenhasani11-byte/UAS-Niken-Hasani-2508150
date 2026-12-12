<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\RiwayatPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index()
    {
        return response()->json(Pembayaran::with('pesanan.user')->latest()->paginate(20));
    }

    public function updateStatus(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'status_pembayaran' => ['required', 'in:berhasil,ditolak,gagal'],
        ]);

        DB::transaction(function () use ($request, $pembayaran, $data) {
            $pembayaran->update($data);
            $order = $pembayaran->pesanan;

            if ($data['status_pembayaran'] === 'berhasil' && $order->status_pesanan === 'menunggu_pembayaran') {
                $order->update(['status_pesanan' => 'dibayar']);
                RiwayatPesanan::create([
                    'pesanan_id' => $order->id,
                    'status_sebelumnya' => 'menunggu_pembayaran',
                    'status_baru' => 'dibayar',
                    'catatan' => 'Pembayaran telah diverifikasi admin.',
                    'diubah_oleh' => $request->user()->id,
                ]);
            }
        });

        return response()->json(['message' => 'Status pembayaran berhasil diperbarui.', 'pembayaran' => $pembayaran->fresh()]);
    }
}
