<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\PerawatController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\JadwalDokterController;

// ===========================
// REDIRECT AWAL
// ===========================
Route::get('/', function () {
    return redirect('/login');
});

// ===========================
// LOGIN & REGISTER
// ===========================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// ===========================
// PASIEN
// ===========================
Route::get('/index', [AppointmentController::class, 'index'])->name('index');
Route::get('/janji', [AppointmentController::class, 'janji'])->name('appointments.janji');
Route::post('/janji', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/thankyou/{id}', [AppointmentController::class, 'thankyou'])->name('appointments.thankyou');
Route::get('/cetak/{id}', [AppointmentController::class, 'cetak'])->name('appointments.cetak');

Route::get('/home', function () {
    return redirect()->route('index');
});

// ===========================
// ADMIN
// ===========================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::get('/doctor', [DoctorController::class, 'index'])->name('doctor.index');
    Route::post('/doctor', [DoctorController::class, 'store'])->name('doctor.store');
    Route::put('/doctor/{id}', [DoctorController::class, 'update'])->name('doctor.update');
    Route::delete('/doctor/{id}', [DoctorController::class, 'destroy'])->name('doctor.destroy');

    Route::get('/doctor/get', [DoctorController::class, 'getDoctors'])->name('doctor.get');

    Route::get('/jadwal', [JadwalDokterController::class, 'index'])->name('jadwal.index');

    Route::get('/janji-temu', [AdminController::class, 'janjiTemu'])->name('janji');
    Route::post('/janji-temu/store', [AdminController::class, 'storeJanji'])->name('janji.store');
    Route::post('/janji-temu/update/{id}', [AdminController::class, 'updateJanji'])->name('janji_temu.update');

    Route::get('/laporan-bulanan', [AdminController::class, 'laporanBulanan'])->name('laporan');

    Route::get('/laporan/bulanan/pdf', [AdminController::class, 'exportLaporanBulananPdf'])->name('laporan-bulanan-pdf');

    Route::view('/manajemen-user', 'admin.manajemen_user')->name('user');
    Route::view('/notifikasi', 'admin.notifikasi')->name('notif');
    Route::view('/pesan', 'admin.pesan')->name('pesan');
});

// ===========================
// PERAWAT — FIXED VERSION
// ===========================
Route::middleware(['auth', 'role:perawat'])
    ->prefix('perawat')
    ->name('perawat.')
    ->group(function () {

        // Redirect otomatis ke daftar janji
        Route::get('/', function () {
            return redirect()->route('perawat.appointments');
        });

        // daftar janji temu pasien
        Route::get('/appointments', [PerawatController::class, 'index'])->name('appointments');

        // update status janji (PERAWAT)
        Route::post('/appointments/update/{id}', [PerawatController::class, 'updateStatus'])
    ->name('updateStatus');
});

// ===========================
// HALAMAN TAMBAHAN
// ===========================
Route::get('/artikel', function () {
    return view('artikel');
});
Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

