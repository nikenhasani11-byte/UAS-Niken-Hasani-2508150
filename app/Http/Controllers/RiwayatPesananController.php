<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPesanan;
use Illuminate\Http\Request;

class RiwayatPesananController extends Controller
{
    public function index(Request $request)
    {
        $history = RiwayatPesanan::with('pesanan:id,kode_pesanan,status_pesanan')
            ->whereHas('pesanan', fn ($query) => $query->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(20);

        return response()->json($history);
    }
}
