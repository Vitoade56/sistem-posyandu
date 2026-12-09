<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChildController;

Route::get('/', function () {

    return view('welcome');
});

Route::get('/', fn () => redirect()->route('children.index'));
Route::resource('children', ChildController::class);