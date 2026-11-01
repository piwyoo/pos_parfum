<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PosController;
use App\Http\Controllers\AuthController;

// 1. Route Autentikasi (Halaman Login & Process)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 2. Route POS (Hanya bisa diakses jika SUDAH LOGIN)
Route::middleware(['auth'])->group(function () {
    Route::get('/', [PosController::class, 'index'])->name('pos.index');
    Route::post('/checkout', [PosController::class, 'checkout'])->name('pos.checkout');

    Route::get('/transactions', [PosController::class, 'transactions'])->name('pos.transactions');
    Route::get('/stock', [PosController::class, 'stock'])->name('pos.stock');
    Route::post('/stock/update', [PosController::class, 'updateStock'])->name('pos.stock.update');
    Route::get('/reports', [PosController::class, 'reports'])->name('pos.reports');
});