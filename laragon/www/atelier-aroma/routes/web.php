<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PosController;
use App\Http\Controllers\AuthController;

// 1. Root URL: Me-redirect secara manual tanpa middleware yang bentrok
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('pos.index');
    }
    return redirect()->route('login');
});

// 2. GUEST ROUTES (Hanya untuk pengguna yang BELUM Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.perform');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.perform');
});

// 3. AUTH ROUTES (Hanya untuk pengguna yang SUDAH Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // POS Kasir Utama
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/checkout', [PosController::class, 'checkout'])->name('pos.checkout');

    // Halaman Lainnya
    Route::get('/transactions', [PosController::class, 'transactions'])->name('pos.transactions');
    Route::get('/stock', [PosController::class, 'stock'])->name('pos.stock');
    Route::post('/stock/update', [PosController::class, 'updateStock'])->name('pos.stock.update');
    Route::get('/reports', [PosController::class, 'reports'])->name('pos.reports');
});