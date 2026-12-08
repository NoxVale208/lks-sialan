
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenyewaanController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication - tanpa login
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// Halaman yang wajib login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // CRUD Kendaraan
    Route::resource('kendaraans', KendaraanController::class);

    // CRUD Pelanggan
    Route::resource('pelanggans', PelangganController::class);

    // CRUD Penyewaan
    Route::resource('penyewaans', PenyewaanController::class);

});
