<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ExaminationController;

/* Route publik */
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::get('/klinik', function () {
    return 'Sistem Informasi Klinik';
});

Route::get('/tentang', function () {
    return 'Sistem Informasi Klinik <br> Dikembangkan menggunakan Laravel';
});

/* Tamu (belum login) */
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

/* Sudah login */
Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Semua user yang sudah login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/{hari}', [ScheduleController::class, 'show']);

    // Hanya Admin: manajemen user dan data master
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->only('index');
        Route::resource('dokter', DoctorController::class);
        Route::resource('poli', PoliController::class);
    });

    // Admin, Petugas Pendaftaran, Dokter: melihat daftar pendaftaran
    Route::middleware('role:admin,registration,doctor')->group(function () {
        Route::get('/pendaftaran', [RegistrationController::class, 'index'])->name('pendaftaran.index');
    });

    // Admin dan Petugas Pendaftaran: pasien dan membuat pendaftaran
    Route::middleware('role:admin,registration')->group(function () {
        Route::resource('pasien', PatientController::class);
        Route::get('/pendaftaran/create', [RegistrationController::class, 'create'])->name('pendaftaran.create');
        Route::post('/pendaftaran', [RegistrationController::class, 'store'])->name('pendaftaran.store');
    });

    // Admin dan Dokter: pemeriksaan dan perubahan status pendaftaran
    Route::middleware('role:admin,doctor')->group(function () {
        Route::get('/pemeriksaan', [ExaminationController::class, 'index'])->name('pemeriksaan.index');
        Route::patch('/pendaftaran/{registration}/mulai', [RegistrationController::class, 'mulai'])->name('pendaftaran.mulai');
        Route::patch('/pendaftaran/{registration}/selesai', [RegistrationController::class, 'selesai'])->name('pendaftaran.selesai');
    });
});