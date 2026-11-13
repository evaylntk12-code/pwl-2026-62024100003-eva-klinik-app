<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegistrationController;

/* Route publik (boleh dibuka siapa saja) */

// Halaman awal diarahkan ke login. Nama 'home' tetap dipertahankan
// supaya link lama yang memakai route('home') tidak error.
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::get('/klinik', function () {
    return 'Sistem Informasi Klinik';
});

Route::get('/tentang', function () {
    return 'Sistem Informasi Klinik <br> Dikembangkan menggunakan Laravel';
});

/* Route untuk tamu (BELUM login) */
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

/* Route terproteksi (SUDAH login) */
Route::middleware('auth')->group(function () {

    // Logout (wajib POST)
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD
    Route::resource('pasien', PatientController::class);
    Route::resource('dokter', DoctorController::class);
    Route::resource('poli', PoliController::class);

    // Pendaftaran
    Route::get('/pendaftaran', [RegistrationController::class, 'index'])->name('pendaftaran.index');

    // Jadwal
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/{hari}', [ScheduleController::class, 'show']);
});