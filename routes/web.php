<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Halaman login dan registrasi
Route::middleware('guest')->group(function () {

    Route::get('/login/admin', [AuthController::class, 'adminLogin'])
        ->name('login.admin');

    Route::get('/login/wisatawan', [AuthController::class, 'wisatawanLogin'])
        ->name('login.wisatawan');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'storeRegister'])
        ->name('register.process');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Khusus Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

    });

// Khusus Wisatawan
Route::middleware(['auth', 'role:wisatawan'])
    ->prefix('wisatawan')
    ->name('wisatawan.')
    ->group(function () {

    Route::get('/login/wisatawan', [AuthController::class, 'wisatawanLogin'])
    ->name('login.wisatawan');

        Route::get('/dashboard', function () {
            return view('wisatawan.dashboard');
        })->name('dashboard');

    });