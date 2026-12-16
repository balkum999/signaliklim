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

require __DIR__.'/udara.php';
require __DIR__.'/bencana.php';
