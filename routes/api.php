<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MstJenisIuranController;
use App\Http\Controllers\MstKategoriPengeluaranController;
use App\Http\Controllers\MstRumahController;
use App\Http\Controllers\MstUserController;
use App\Http\Controllers\MstPenghuniController;
use App\Http\Controllers\TrPembayaranController;
use App\Http\Controllers\TrPengeluaranController;
use App\Http\Controllers\TrRumahPenghuniController;
use App\Http\Controllers\TrTagihanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::get('dashboard/summary', [DashboardController::class, 'summary']);
    Route::get('dashboard/detail', [DashboardController::class, 'detail']);

    Route::apiResource('users', MstUserController::class);
    Route::apiResource('rumah', MstRumahController::class);
    Route::apiResource('iuran', MstJenisIuranController::class);
    Route::apiResource('kategori-pengeluaran', MstKategoriPengeluaranController::class);
    Route::apiResource('penghuni', MstPenghuniController::class);



    // tr
    Route::apiResource('rumah-penghuni', TrRumahPenghuniController::class);
    Route::apiResource('tagihan', TrTagihanController::class)->except(['store', 'update']);
    Route::post('tagihan/generate', [TrTagihanController::class, 'generate']);
    Route::post('tagihan/{id}/bayar', [TrTagihanController::class, 'bayar']);
    Route::post('tagihan/{id}/batal-bayar', [TrTagihanController::class, 'batalBayar']);
    Route::apiResource('pembayaran', TrPembayaranController::class)->only(['index', 'show']);
    Route::apiResource('pengeluaran', TrPengeluaranController::class);
});
