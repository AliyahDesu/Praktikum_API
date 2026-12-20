<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CakeController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

Route::apiResource('cakes', CakeController::class)
    ->only(['index', 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('cakes', CakeController::class)
        ->except(['index', 'show']);
});
