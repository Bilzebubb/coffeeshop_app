<?php

use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Login, register & logout (laravel/ui)
Auth::routes(['reset' => false, 'confirm' => false, 'verify' => false]);

// Publik
Route::get('/', [MenuController::class, 'home'])->name('home');
Route::redirect('/home', '/');
Route::redirect('/about', '/#tentang');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

Route::get('/kontak', [ContactController::class, 'create'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');
Route::redirect('/contact', '/kontak');

// Pesan di meja: QR tiap meja membuka /meja/{nomor}. Tamu boleh memesan tanpa login.
Route::get('/meja/{nomor}', [OrderController::class, 'table'])->whereNumber('nomor')->name('table.scan');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/decrease/{id}', [CartController::class, 'decrease'])->name('cart.decrease');
Route::get('/order/form', [OrderController::class, 'form'])->name('order.form');
Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
Route::get('/pesanan', [OrderController::class, 'index'])->name('order.history');
Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('order.show');
Route::redirect('/orders', '/pesanan');

// Admin (wajib login sebagai admin)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('menus', AdminMenuController::class)->except('show');
    Route::patch('/menus/{menu}/available', [AdminMenuController::class, 'toggleAvailable'])->name('menus.available');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update_status');
    Route::patch('/orders/{order}/paid', [AdminOrderController::class, 'markPaid'])->name('orders.paid');
    Route::resource('promos', AdminPromoController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::view('/qr-meja', 'admin.tables')->name('tables');
    Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');
});
