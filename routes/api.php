<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SpotController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/items',      [SpotController::class, 'index']);
    Route::get('/items/{id}', [SpotController::class, 'show']);

    Route::post('/favorites', [FavoriteController::class, 'store']);
    Route::get('/favorites',  [FavoriteController::class, 'index']);
});