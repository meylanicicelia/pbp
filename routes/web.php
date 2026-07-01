<?php

use App\Http\Controllers\HotelController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// Halaman utama (Landing)
Route::get('/', function () {
    return view('welcome');
});

// Proteksi Autentikasi (Hanya bisa diakses setelah Login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Utama setelah Login
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Modul CRUD 1: Pengelolaan Hotel
    Route::resource('hotels', HotelController::class);

    // Modul CRUD 2: Reservasi Kamar
    Route::resource('reservations', ReservationController::class);
});

require __DIR__.'/auth.php';