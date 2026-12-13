<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DesainController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PermintaanDesainController;
use App\Http\Controllers\PesananController; 
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RiwayatPesananController;
use App\Http\Controllers\CustomerDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// Halaman pengunjung.
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/products', [HomeController::class, 'katalogDesain'])->name('katalog.index');
Route::get('/produk/{desain}', [ProductController::class, 'show'])->name('product.show');
Route::get('/katalog-design', [HomeController::class, 'katalogDesain'])->name('user.katalog-design');
// Alias route lama dipertahankan agar navigasi Blade yang ada tetap aktif.
Route::get('/katalog-buku', [HomeController::class, 'katalogBuku'])->name('user.katalog-buku');

// Keranjang berbasis session.
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::put('/keranjang/{desain}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{desain}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.dashboard');
})->middleware('auth')->name('dashboard');

Route::get('/katalog-desain', [HomeController::class, 'katalogDesain'])
    ->middleware(['auth', 'role:pelanggan'])
    ->name('user.products');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Proses transaksi dan data milik pelanggan.
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan-saya', [PesananController::class, 'index'])->name('user.pesanan.index');
    Route::get('/pesanan-saya/{pesanan}', [PesananController::class, 'show'])->name('user.pesanan.show');
    Route::post('/request-desain', [PermintaanDesainController::class, 'store'])->name('request-desain.store');
    Route::post('/pesanan-saya/{pesanan}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('/riwayat-pesanan', [RiwayatPesananController::class, 'index'])->name('user.riwayat-pesanan');
});

// Area admin: wajib login dan memiliki role admin.
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');

Route::resource('desain', DesainController::class);

    // Endpoint manajemen kategori, pesanan, dan pembayaran untuk admin.
    Route::apiResource('kategori', AdminKategoriController::class);
    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [AdminPesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pesanan}/status', [AdminPesananController::class, 'updateStatus'])->name('pesanan.status');
    Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])->name('pembayaran.index');
    Route::patch('/pembayaran/{pembayaran}/status', [AdminPembayaranController::class, 'updateStatus'])->name('pembayaran.status');
});

require __DIR__.'/auth.php';

Route::get('/customer/dashboard', [
    CustomerDashboardController::class,
    'index'
])->middleware(['auth', 'role:pelanggan'])
  ->name('user.dashboard');
