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
use App\Http\Controllers\PesananController as UserPesananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RiwayatPesananController;
use App\Http\Controllers\CustomerDashboardController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// ==========================================
// HALAMAN PENGUNJUNG
// ==========================================

Route::get('/', [HomeController::class, 'beranda'])
    ->name('user.beranda');
Route::get('/products', [HomeController::class, 'katalogDesain'])
    ->name('katalog.index');
Route::get('/produk', function () {
    return redirect()->route('user.products');
})->middleware(['auth', 'role:pelanggan']);
Route::get('/produk/{desain}', [ProductController::class, 'show'])
    ->name('product.show');
Route::get('/katalog-design', [HomeController::class, 'katalogDesain'])
    ->name('user.katalog-design');

// Alias route lama
Route::get('/katalog-buku', [HomeController::class, 'katalogBuku'])
    ->name('user.katalog-buku');


// ==========================================
// KERANJANG
// ==========================================

Route::get('/keranjang', [CartController::class, 'index'])
    ->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])
    ->name('cart.add');
Route::put('/keranjang/{desain}', [CartController::class, 'update'])
    ->name('cart.update');
Route::delete('/keranjang/{desain}', [CartController::class, 'remove'])
    ->name('cart.remove');

// ==========================================
// DASHBOARD
// ==========================================

Route::get('/dashboard', function () {

    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.dashboard');

})->middleware('auth')->name('dashboard');


Route::get('/katalog-desain', [HomeController::class, 'katalogDesain'])
    ->middleware(['auth', 'role:pelanggan'])
    ->name('user.products');


// ==========================================
// AREA CUSTOMER
// ==========================================

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Checkout dan pembayaran
    Route::get('/checkout', [CheckoutController::class, 'create'])
        ->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');
    Route::get('/pembayaran/{kodePesanan}', [CheckoutController::class, 'payment'])
        ->name('checkout.payment');

    // Pesanan milik customer
    Route::get('/pesanan-saya', [UserPesananController::class, 'index'])
        ->name('user.pesanan.index');
    Route::get('/pesanan-saya/{pesanan}', [UserPesananController::class, 'show'])
        ->name('user.pesanan.show');

    // Request desain customer
    Route::post('/request-desain', [PermintaanDesainController::class, 'store'])
        ->name('request-desain.store');

    // Pembayaran customer
    Route::post('/pesanan-saya/{pesanan}/pembayaran', [PembayaranController::class, 'store'])
        ->name('pembayaran.store');

    // Riwayat pesanan
    Route::get('/riwayat-pesanan', [RiwayatPesananController::class, 'index'])
        ->name('user.riwayat-pesanan');

});


// ==========================================
// AREA ADMIN
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // ==================================
        // ORDER LIST ADMIN
        // ==================================

        Route::get('/pesanan', [AdminPesananController::class, 'index'])
            ->name('pesanan.index');

        // Lihat detail request dari customer
        Route::get('/pesanan/{id}/detail', [AdminPesananController::class, 'detail'])
            ->name('pesanan.detail');

        // Update status pengerjaan
        Route::patch('/pesanan/{id}/status', [AdminPesananController::class, 'updateStatus'])
            ->name('pesanan.updateStatus');

        Route::resource('desain', DesainController::class);

        Route::apiResource('kategori', AdminKategoriController::class);

        Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])
            ->name('pembayaran.index');

        Route::patch('/pembayaran/{pembayaran}/status', [AdminPembayaranController::class, 'updateStatus'])
            ->name('pembayaran.status');

    });

require __DIR__.'/auth.php';

Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])
    ->middleware(['auth', 'role:pelanggan'])
    ->name('user.dashboard');
