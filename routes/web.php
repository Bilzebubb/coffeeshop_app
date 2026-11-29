<?php

use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Login, register & logout (laravel/ui)
Auth::routes(['reset' => false, 'confirm' => false, 'verify' => false]);

// Publik
Route::get('/', [MenuController::class, 'home'])->name('home');
Route::redirect('/home', '/');
Route::redirect('/about', '/#tentang');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

Route::get('/reservasi', [ReservationController::class, 'create'])->name('reservation');
Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservation.store');
Route::redirect('/reservation', '/reservasi');

Route::get('/kontak', [ContactController::class, 'create'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');
Route::redirect('/contact', '/kontak');

// Keranjang (disimpan di session) & checkout; mengirim pesanan wajib login
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/decrease/{id}', [CartController::class, 'decrease'])->name('cart.decrease');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/order/form', [OrderController::class, 'form'])->name('order.form');

// Pelanggan (wajib login)
Route::middleware('auth')->group(function () {
    Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('order.history');
});

// Admin (wajib login sebagai admin)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('menus', AdminMenuController::class)->except('show');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update_status');
    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');
});
