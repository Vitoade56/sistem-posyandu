<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\ImmunizationController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('children.index');
});

// CRUD Data Balita
Route::resource('children', ChildController::class);

// CRUD Data Imunisasi
Route::resource('immunizations', ImmunizationController::class);
