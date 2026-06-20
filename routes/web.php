<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');
Route::get('/admin', [AuthController::class, 'admin'])->middleware('auth')->name('admin.dashboard');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');

// Admin product management (CRUD)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::resource('products', ProductController::class);
});

// Produk untuk user, beri nama route agar bisa dipakai di redirect
Route::get('/product', [ProductController::class, 'showToUser'])->name('product.index');

// Tambah produk ke keranjang dari user
Route::post('/cart/add/{id}', [ProductController::class, 'addToCart'])->name('cart.add');

// Cart routes (hanya untuk user yang login)
Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');

    Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/keranjang/hapus/{product}', [CartController::class, 'remove'])->name('cart.remove');

    Route::post('/cart/increase/{id}', [CartController::class, 'increase'])->name('cart.increase');
    Route::post('/cart/decrease/{id}', [CartController::class, 'decrease'])->name('cart.decrease');
});

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/token', [CheckoutController::class, 'token'])->name('checkout.token');

    // Tambahan untuk hasil pembayaran pop-up
    Route::get('/payment/success', function () {
        return view('user.payment_success');
    })->name('payment.success');

    Route::get('/payment/pending', function () {
        return view('user.payment_pending');
    })->name('payment.pending');
});

use App\Http\Controllers\UserController;

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
});

use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\OrderController;

// Admin route
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/orders', [App\Http\Controllers\AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/{id}', [App\Http\Controllers\AdminOrderController::class, 'show'])->name('admin.orders.show');
});

// Pelanggan route
Route::middleware(['auth'])->group(function () {
    Route::get('/order', [OrderController::class, 'myOrders'])->name('order.index');
    Route::get('/order/{id}', [OrderController::class, 'show'])->name('order.show');
});


use App\Http\Controllers\DashboardController;
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('admin.dashboard');

use App\Http\Controllers\MidtransCallbackController;
Route::post('/midtrans/notification', [MidtransCallbackController::class, 'handle']);