<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\ImmunizationController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\AuthController;

// ---- Authentication ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ---- Halaman yang membutuhkan login ----
Route::middleware('auth')->group(function () {

    // Halaman utama
    Route::get('/', function () {
        return redirect()->route('children.index');
    });

    // ---- Monitoring Gizi Balita ----
    Route::prefix('gizi')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\GrowthRecordController::class, 'dashboard'])->name('growth-records.dashboard');
        Route::get('/children/{child}/history', [\App\Http\Controllers\GrowthRecordController::class, 'history'])->name('growth-records.history');
        Route::resource('growth-records', \App\Http\Controllers\GrowthRecordController::class);
    });

    // CRUD Data Balita
    Route::resource('children', ChildController::class);

    // CRUD Data Imunisasi
    Route::resource('immunizations', ImmunizationController::class);

<<<<<<< HEAD

// ---- Dashboard utama (Anggota 4 + Anggota 1) ----
Route::get('/beranda', \App\Http\Controllers\MainDashboardController::class)->name('main-dashboard');
=======
    // ---- Konsultasi Bidan ----
    Route::resource('consultations', ConsultationController::class);
});
>>>>>>> 902a0866ad81a746a45dd93eb2d449a2a1d28c96
