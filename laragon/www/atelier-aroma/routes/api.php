<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RacikController;

Route::post('/register', [AuthController::class, 'apiRegister']);
Route::post('/login', [AuthController::class, 'apiLogin']);

Route::get('/bahan-racikan', [RacikController::class, 'getBahan']);
Route::middleware('auth:sanctum')->post('/checkout-racikan', [RacikController::class, 'checkout']);