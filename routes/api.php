<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AuthController;

// Route Terbuka (Bisa diakses tanpa login)
Route::post('/login', [AuthController::class, 'login']);

// Route Terproteksi (Wajib menggunakan Bearer Token)
Route::middleware('auth:sanctum')->group(function () {
    // Profil dan Logout
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Rute Baru untuk Ringkasan Dashboard (Harus ditaruh di atas apiResource agar tidak bentrok)
    Route::get('/dashboard-summary', [BarangController::class, 'dashboardSummary']);
    
    // Rute CRUD Barang (Sekarang sudah aman di dalam middleware)
    Route::apiResource('barang', BarangController::class);
});