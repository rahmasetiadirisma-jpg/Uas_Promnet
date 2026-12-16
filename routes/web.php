<?php

use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\KeranjangController;


// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');

Route::get('/katalog-buku', [HomeController::class, 'katalogBuku'])->name('user.katalog-buku');

// ===== KERANJANG BELANJA ===== //

Route::get('/keranjang', [KeranjangController::class, 'index'])
    ->name('user.keranjang.index');

Route::post('/keranjang/tambah/{buku}', [KeranjangController::class, 'tambah'])
    ->name('user.keranjang.tambah');

Route::patch('/keranjang/update/{buku}', [KeranjangController::class, 'update'])
    ->name('user.keranjang.update');

Route::delete('/keranjang/hapus/{buku}', [KeranjangController::class, 'hapus'])
    ->name('user.keranjang.hapus');

Route::get('/pesanan-berhasil', [KeranjangController::class, 'sukses'])
    ->name('user.keranjang.sukses');

// ===== CHECKOUT KERANJANG ===== //

Route::get('/checkout-keranjang', [KeranjangController::class, 'checkout'])
    ->name('user.keranjang.checkout');

Route::post('/checkout-keranjang', [KeranjangController::class, 'prosesCheckout'])
    ->name('user.keranjang.prosesCheckout');

// ===== PEMESANAN PELANGGAN ===== //
Route::get('/pesan/{buku}', [PesananController::class, 'create'])
    ->name('user.pesanan.create');

Route::post('/pesan/{buku}', [PesananController::class, 'store'])
    ->name('user.pesanan.store');


// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');


// ===== PROFILE USER ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== POV ADMIN ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('buku', BukuController::class);

    // Manajemen Penjualan
    Route::get('/penjualan', [PenjualanController::class, 'index'])
        ->name('penjualan.index');

    Route::patch(
        '/penjualan/{kodePesanan}/status',
        [PenjualanController::class, 'updateStatus']
    )->name('penjualan.updateStatus');


    // Detail Penjualan
    Route::get('/penjualan/{kodePesanan}', [PenjualanController::class, 'show'])
        ->name('penjualan.show');

    // Update Status Pesanan
    Route::patch(
        '/penjualan/{kodePesanan}/status',
        [PenjualanController::class, 'updateStatus']
    )->name('penjualan.updateStatus');
});



// ===== ROUTE AUTHENTICATION BREEZE ===== //
require __DIR__ . '/auth.php';
