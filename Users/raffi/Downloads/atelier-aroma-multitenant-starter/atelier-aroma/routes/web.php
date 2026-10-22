<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PosController;
use App\Http\Controllers\AuthController;

// Guest Route (Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [PosController::class, 'index'])->name('pos.index');
    Route::post('/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('/receipt/{id}', [PosController::class, 'receipt'])->name('pos.receipt');
    Route::get('/reports', [PosController::class, 'reports'])->name('pos.reports');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});