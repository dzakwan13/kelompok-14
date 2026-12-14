<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FanController;
use App\Http\Controllers\FanHistoryController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Route untuk pengunjung yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/fans', [FanController::class, 'index'])
        ->name('fans.index');

    Route::get('/fans/create', [FanController::class, 'create'])
        ->name('fans.create');

    Route::post('/fans', [FanController::class, 'store'])
        ->name('fans.store');

    Route::get('/fans/{fan}/edit', [FanController::class, 'edit'])
        ->name('fans.edit');

    Route::put('/fans/{fan}', [FanController::class, 'update'])
        ->name('fans.update');

    Route::delete('/fans/{fan}', [FanController::class, 'destroy'])
        ->name('fans.destroy');

    Route::get('/fans/{fan}', [FanController::class, 'show'])
        ->name('fans.show');

    Route::get('/histories', [FanHistoryController::class, 'index'])
        ->name('histories.index');

});
