<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Panggil Controller untuk Pelanggan
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

// Panggil Controller untuk Admin (Gunakan alias 'as' agar nama tidak bentrok)
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route otentikasi bawaan Laravel (Login, Register, Logout)
// Catatan: Jika kamu pakai Laravel UI, biarkan baris ini. 
// Jika pakai Laravel Breeze, biasanya ada require __DIR__.'/auth.php'; di paling bawah.
Auth::routes([
    'reset' => false,   // Matikan fitur lupa password
    'confirm' => false, // Matikan fitur konfirmasi password
    'verify' => false,  // Matikan fitur verifikasi email
]);

// ==========================================
// 1. RUTE PUBLIK (Bisa diakses tanpa login)
// ==========================================

// Halaman Statis
Route::get('/', function () { return view('home'); });
Route::get('/home', function () { return view('home'); })->name('home');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');

// Katalog Menu Pelanggan
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

// Sistem Keranjang Belanja (Disimpan di Session)
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');


// ==========================================
// 2. RUTE PELANGGAN (Wajib Login)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Proses Checkout
    Route::get('/order/form', [OrderController::class, 'form'])->name('order.form');
    Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
    
    // Lihat Riwayat Pesanan
    Route::get('/orders', [OrderController::class, 'index'])->name('order.history');
    
});


// ==========================================
// 3. RUTE ADMIN (Wajib Login Area Admin)
// ==========================================
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    
    // Halaman Dashboard Utama
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Kelola Menu (Otomatis membuat rute index, create, store, edit, update, destroy)
    Route::resource('menus', AdminMenuController::class);
    
    // Kelola Pesanan Masuk
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update_status');
    
});