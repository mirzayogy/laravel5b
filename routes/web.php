<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});


// Harus login
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::view('/tables', 'tables')->name('tables');
    Route::view('/edit', 'edit')->name('edit');
    Route::view('/datatables', 'datatables')->name('datatables');

    Route::resource('periode', PeriodeController::class)->except('show');
    Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

    Route::resource('prodi', ProdiController::class)->except('show');
    Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

    Route::resource('praktikum', PraktikumController::class)->except('show');

    // Harus login DAN level admin
    Route::middleware('level:admin')->group(function () {
        Route::resource('user', UserController::class)->except('show');
    });
});


// Route::view('/welcome', 'welcome')->name('welcome');
// Route::view('/', 'dashboard')->name('dashboard');
// Route::view('/tables', 'tables')->name('tables');
// Route::view('/datatables', 'datatables')->name('datatables');
// Route::view('/edit', 'edit')->name('edit');

// Route::resource('periode', PeriodeController::class);
// Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

// Route::resource('prodi', ProdiController::class)->except('show');
// Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

// Route::resource('praktikum', PraktikumController::class)->except('show');
