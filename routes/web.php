<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\Bencana\LaporanController;
use App\Http\Controllers\Bencana\VerifikasiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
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

// Fitur Pengguna Terautentikasi
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Edit Profil & Ubah Password (Semua Role)
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('wilayah', WilayahController::class)->except(['show']);

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});

require __DIR__.'/udara.php';
require __DIR__.'/bencana.php';
