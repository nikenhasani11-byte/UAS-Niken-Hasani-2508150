<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    // MENAMPILKAN ORDER LIST
    public function index()
    {
        $pesanan = DB::table('pesanan as p')
            ->leftJoin('users as u', 'p.id_pengguna', '=', 'u.id')
            ->leftJoin('request as r', 'p.id_pesanan', '=', 'r.id_pesanan')
            ->select(
                'p.id_pesanan',
                'p.kode_pesanan',
                'u.nama as nama_pelanggan',
                'u.email',
                'p.nama_desain as nama_produk',
                'r.deskripsi as deskripsi_pesanan',
                'p.total_harga',
                'p.status_pengerjaan'
            )
            ->orderByDesc('p.created_at')
            ->paginate(10);

        return view('admin.pesanan.index', compact('pesanan'));
    }

    // MELIHAT DETAIL REQUEST CUSTOMER
   // MELIHAT DETAIL REQUEST CUSTOMER
    public function detail($id)
    {
        $detail = DB::table('pesanan as p')
            ->leftJoin('users as u', 'p.id_pengguna', '=', 'u.id')
            ->leftJoin('request as r', 'p.id_pesanan', '=', 'r.id_pesanan')
            ->select(
                'p.id_pesanan',
                'p.kode_pesanan',
                'p.nama_desain',
                'p.harga',
                'p.jumlah',
                'p.total_harga',
                'p.status_pesanan',
                'p.status_pengerjaan',
                'u.nama as nama_pelanggan',
                'u.email',
                'r.id_permintaan',
                'r.deskripsi',
                'r.palet_warna',
                'r.gambar_referensi',
                'r.tanggal_deadline'
            )
            ->where('p.id_pesanan', $id)
            ->first();

        if (!$detail) {
            abort(404);
        }

        return view('admin.pesanan.detail', compact('detail'));
    }

    // MENGUBAH STATUS PENGERJAAN
    // MENGUBAH STATUS PENGERJAAN
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status_pengerjaan' => 'required|in:sedang_diproses,selesai'
        ]);

        DB::table('pesanan')
            ->where('id_pesanan', $id)
            ->update([
                'status_pengerjaan' => $validated['status_pengerjaan'],
                'updated_at' => now()
            ]);

        return redirect()
            ->route('admin.pesanan.index')
            ->with('success', 'Status pengerjaan berhasil diperbarui.');
    }
}