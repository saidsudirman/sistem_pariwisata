<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\Wisatawan\AboutController;
use App\Http\Controllers\Wisatawan\BookingHistoryController;
use App\Http\Controllers\Wisatawan\DashboardController as WisatawanDashboardController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/paket-wisata', [PackageController::class, 'index'])
    ->name('packages.index');

Route::get('/paket-wisata/{slug}', [PackageController::class, 'show'])
    ->name('packages.show');
Route::get('/destinasi', [DestinationController::class, 'index'])
    ->name('destinations.index');

Route::get('/destinasi/{slug}', [DestinationController::class, 'show'])
    ->name('destinations.show');

        Route::get('/tentang', [AboutController::class, 'index'])
    ->name('about');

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

    Route::resource('kategori', CategoryController::class)
    ->except(['show'])

    ->parameters(['kategori' => 'category'])
    ->names('categories');

    Route::resource('destinasi', AdminDestinationController::class)
    ->except(['show'])
    ->parameters(['destinasi' => 'destination'])
    ->names('destinations');

    Route::resource('paket-wisata', AdminPackageController::class)
    ->except(['show'])
    ->parameters(['paket-wisata' => 'package'])
    ->names('packages');
    Route::resource('pemesanan', AdminBookingController::class)
    ->only(['index', 'show'])
    ->parameters(['pemesanan' => 'booking'])
    ->names('bookings');

Route::patch('pemesanan/{booking}/terima', [AdminBookingController::class, 'accept'])
    ->name('bookings.accept');

Route::patch('pemesanan/{booking}/tolak', [AdminBookingController::class, 'reject'])
    ->name('bookings.reject');

Route::patch('pemesanan/{booking}/selesai', [AdminBookingController::class, 'complete'])
    ->name('bookings.complete');
    });

// Khusus Wisatawan
Route::middleware(['auth', 'role:wisatawan'])
    ->prefix('wisatawan')
    ->name('wisatawan.')
    ->group(function () {
        

    Route::post('/riwayat-pemesanan/{id}/batalkan', [BookingHistoryController::class, 'cancel'])
    ->name('bookings.cancel');

    Route::get('/riwayat-pemesanan', [BookingHistoryController::class, 'index'])
    ->name('bookings.index');

Route::get('/riwayat-pemesanan/{id}', [BookingHistoryController::class, 'show'])
    ->name('bookings.show');

    Route::get('/pemesanan/{slug}', [BookingController::class, 'create'])
    ->name('bookings.create');

Route::post('/pemesanan/{slug}', [BookingController::class, 'store'])
    ->name('bookings.store');

    Route::get('/login/wisatawan', [AuthController::class, 'wisatawanLogin'])
    ->name('login.wisatawan');

Route::get('/dashboard', [WisatawanDashboardController::class, 'index'])
    ->name('dashboard');


    });