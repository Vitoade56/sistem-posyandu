<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\ImmunizationController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('children.index');
});

// ---- Fitur Balita ----
Route::get('/', fn () => redirect()->route('children.index'));
Route::resource('children', ChildController::class);

// ---- Monitoring Gizi Balita (Anggota 2) ----
Route::prefix('gizi')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\GrowthRecordController::class, 'dashboard'])->name('growth-records.dashboard');
    Route::get('/children/{child}/history', [\App\Http\Controllers\GrowthRecordController::class, 'history'])->name('growth-records.history');
    Route::resource('growth-records', \App\Http\Controllers\GrowthRecordController::class);
});

// CRUD Data Balita
Route::resource('children', ChildController::class);

// CRUD Data Imunisasi
Route::resource('immunizations', ImmunizationController::class);
