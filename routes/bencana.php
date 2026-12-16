<?php

use App\Http\Controllers\Bencana\LaporanController;
use App\Http\Controllers\Bencana\VerifikasiController;
use Illuminate\Support\Facades\Route;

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