<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\produkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ManajpesenController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('register');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::middleware('admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard.admin');
        Route::get('/pesanan', [ManajpesenController::class, 'index'])->name('admin.orders.index');
        Route::get('/pesanan/{id}', [ManajpesenController::class, 'show'])->name('admin.orders.show');
        Route::post('/pesanan/{id}/status', [ManajpesenController::class, 'updateStatus'])->name('admin.orders.status');

        Route::resource('/produks', produkController::class);
    });

    Route::middleware(['auth', 'pelanggan'])->group(function () {
        Route::get('/pelanggan/home', [HomeController::class, 'index'])->name('pelanggan.home');
        Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
        Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
        Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
        Route::get('/riwayat', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/pelanggan/checkout',[CheckoutController::class, 'index'])->name('pelanggan.checkout');
    });


    Route::get('/profil', [ProfileController::class, 'showProfile'])->name('profile.show');
    Route::post('/profil', [ProfileController::class, 'updateProfile'])->name('profile.update');
});
