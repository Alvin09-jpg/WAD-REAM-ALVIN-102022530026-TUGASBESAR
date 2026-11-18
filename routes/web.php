<?php

use App\Http\Controllers\AlamatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route untuk TAMU (belum login) -> middleware 'guest'
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Route yang WAJIB LOGIN -> middleware 'auth'
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- Boleh diakses ADMIN dan USER: lihat daftar + tambah data ---
    Route::redirect('/', '/form');
    Route::get('/form', [ProfilController::class, 'create'])->name('form');

    Route::resource('profil', ProfilController::class)->only(['index', 'store']);
    Route::resource('alamat', AlamatController::class)->only(['index', 'store']);

    // --- Hanya ADMIN: edit + hapus data ---
    Route::middleware('role:admin')->group(function () {
        Route::resource('profil', ProfilController::class)->only(['edit', 'update', 'destroy']);
        Route::resource('alamat', AlamatController::class)->only(['edit', 'update', 'destroy']);
    });
});
