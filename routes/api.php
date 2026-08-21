<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KomikController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('kategori', KategoriController::class);
    Route::apiResource('komiks', KomikController::class);
    Route::apiResource('anggota', AnggotaController::class);
    Route::post('/peminjaman', [PeminjamanController::class, 'store']);
});
