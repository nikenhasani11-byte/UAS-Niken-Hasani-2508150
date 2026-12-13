<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Total seluruh pesanan milik customer
        $totalPesanan = DB::table('pesanan')
            ->where('id_pengguna', $userId)
            ->count();

        // Pesanan yang sudah selesai
        $pesananSelesai = DB::table('pesanan')
            ->where('id_pengguna', $userId)
            ->where('status_pesanan', 'selesai')
            ->count();

        // Pesanan yang belum selesai
        $pesananBelumSelesai = DB::table('pesanan')
            ->where('id_pengguna', $userId)
            ->where('status_pesanan', '!=', 'selesai')
            ->count();

        // Total nilai seluruh pesanan
        $totalNilaiPesanan = DB::table('pesanan')
            ->where('id_pengguna', $userId)
            ->sum('total_harga');

        // Lima pesanan terbaru
        $pesananTerbaru = DB::table('pesanan')
            ->leftJoin(
                'desain',
                'pesanan.id_desain',
                '=',
                'desain.id_desain'
            )
            ->where('pesanan.id_pengguna', $userId)
            ->select(
                'pesanan.*',
                'desain.gambar_desain'
            )
            ->orderByDesc('pesanan.created_at')
            ->limit(5)
            ->get();

        return view('user.dashboard-user', compact(
            'totalPesanan',
            'pesananSelesai',
            'pesananBelumSelesai',
            'totalNilaiPesanan',
            'pesananTerbaru'
        ));
    }
}
