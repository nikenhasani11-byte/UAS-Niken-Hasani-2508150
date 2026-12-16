<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Desain;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung seluruh desain
        $totalDesain = Desain::count();

        // Menghitung pesanan yang sudah selesai
        $pesananSelesai = DB::table('pesanan')
            ->where('status_pengerjaan', 'selesai')
            ->count();

        // Menghitung pesanan yang masih dalam proses
       // Menghitung seluruh pesanan yang belum selesai
        $pesananBerjalan = DB::table('pesanan')
            ->where(function ($query) {
                $query->whereNull('status_pengerjaan')
                    ->orWhere('status_pengerjaan', '!=', 'selesai');
            })
            ->count();

        // Menghitung total pendapatan dari pembayaran berhasil
        $totalPendapatan = DB::table('pesanan')
        ->where('status_pengerjaan', 'selesai')
        ->sum('total_harga');

        $totalRequest = DB::table('request')->count();
        $requestTerbaru = DB::table('request')
        ->orderByDesc('created_at')
        ->limit(5)
        ->get();

        return view('admin.dashboard', compact(
            'totalDesain',
            'pesananSelesai',
            'pesananBerjalan',
            'totalPendapatan',
            'requestTerbaru'
        ));
    }
}
