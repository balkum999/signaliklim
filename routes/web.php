<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\Bencana\LaporanController;
use App\Http\Controllers\Bencana\VerifikasiController;
/*Route::get('/', function () {
    return view('welcome');
});
*/
// Halaman Peta Publik & API Data Spasial
Route::get('/', [PetaController::class, 'index'])->name('peta.index');
Route::get('/peta/data', [PetaController::class, 'getDataSpasial'])->name('peta.data');

// Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout & Master Wilayah (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Khusus Admin untuk CRUD Master Wilayah
    Route::middleware('role:admin')->group(function () {
        Route::resource('wilayah', WilayahController::class)->except(['show']);
    });
});

#require __DIR__.'/udara.php';
#require __DIR__.'/bencana.php';
// Route Pelaporan Warga (Semua user yang sudah login)
Route::middleware(['auth'])->prefix('bencana')->name('bencana.')->group(function () {
    Route::get('/lapor', [LaporanController::class, 'create'])->name('lapor');
    Route::post('/lapor', [LaporanController::class, 'store'])->name('store');
    Route::get('/riwayat', [LaporanController::class, 'index'])->name('riwayat');
    Route::delete('/laporan/{laporan}', [LaporanController::class, 'destroy'])->name('destroy');

    // Panel Moderasi & Penerbitan Alert (Khusus Admin & Petugas)
    Route::middleware(['role:admin,petugas'])->group(function () {
        Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
        Route::post('/verifikasi/{laporan}', [VerifikasiController::class, 'proses'])->name('verifikasi.proses');
    });
});