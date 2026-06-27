<?php

use App\Http\Controllers\MstJenisIuranController;
use App\Http\Controllers\MstKategoriPengeluaranController;
use App\Http\Controllers\MstRumahController;
use App\Http\Controllers\MstUserController;
use App\Http\Controllers\MstPenghuniController;
use App\Http\Controllers\TrRumahPenghuniController;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::apiResource('users', MstUserController::class);
Route::apiResource('rumah', MstRumahController::class);
Route::apiResource('iuran', MstJenisIuranController::class);
Route::apiResource('kategori-pengeluaran', MstKategoriPengeluaranController::class);
Route::apiResource('penghuni', MstPenghuniController::class);

// tr
Route::apiResource('rumah-penghuni', TrRumahPenghuniController::class);

