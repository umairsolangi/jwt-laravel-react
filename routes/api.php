<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']); // ✅ Add this

// Profile route with JWT auth
Route::middleware('auth:api')->get('/profile', [AuthController::class, 'profile']);