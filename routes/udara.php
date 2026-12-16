<?php

use App\Http\Controllers\Udara\LogUdaraController;
use App\Http\Controllers\Udara\MitigasiController;
use App\Http\Controllers\Udara\StasiunController;
use Illuminate\Support\Facades\Route;

// Halaman Grafik Tren Kualitas Udara (Dapat diakses publik/warga)
Route::get('/udara/grafik', [LogUdaraController::class, 'grafik'])->name('udara.grafik');

// Manajemen Modul Kualitas Udara (Khusus Admin & Petugas)
Route::middleware(['auth', 'role:admin,petugas'])->prefix('udara')->name('udara.')->group(function () {
    Route::resource('stasiun', StasiunController::class)->except(['show']);

    Route::get('log', [LogUdaraController::class, 'index'])->name('log.index');
    Route::get('log/create', [LogUdaraController::class, 'create'])->name('log.create');
    Route::post('log', [LogUdaraController::class, 'store'])->name('log.store');
    Route::delete('log/{log}', [LogUdaraController::class, 'destroy'])->name('log.destroy');

    Route::get('mitigasi', [MitigasiController::class, 'index'])->name('mitigasi.index');
    Route::get('mitigasi/{mitigasi}/edit', [MitigasiController::class, 'edit'])->name('mitigasi.edit');
    Route::put('mitigasi/{mitigasi}', [MitigasiController::class, 'update'])->name('mitigasi.update');
});