<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\JadwalDokterController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\RekamMedisController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::resource('dokter', DokterController::class);
Route::resource('layanan', LayananController::class);
Route::resource('jadwal_dokter', JadwalDokterController::class);
Route::resource('pasien', PasienController::class);
Route::resource('reservasi', ReservasiController::class);
Route::resource('rekam_medis', RekamMedisController::class);