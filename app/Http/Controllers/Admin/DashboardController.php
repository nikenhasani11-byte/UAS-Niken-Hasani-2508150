<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Desain;
use App\Models\Pembayaran;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDesain = Desain::count();
        $pesananSelesai = Pesanan::where('status_pesanan', 'selesai')->count();
        $pesananBerjalan = Pesanan::whereNotIn('status_pesanan', ['selesai', 'dibatalkan'])->count();
        $totalPendapatan = Pembayaran::where('status_pembayaran', 'berhasil')->sum('jumlah_bayar');

        // Nama variabel lama disediakan untuk dashboard Blade yang dipertahankan.
        $totalBuku = $totalDesain;
        $bukuTersedia = $pesananSelesai;
        $bukuHabis = $pesananBerjalan;
        $totalKategori = $totalPendapatan;

        return view('admin.dashboard', compact(
            'totalBuku', 'bukuTersedia', 'bukuHabis', 'totalKategori',
            'totalDesain', 'pesananSelesai', 'pesananBerjalan', 'totalPendapatan'
        ));
    }
}
