<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

// Slovenski naslovi, angleška imena parametrov za samodejno vezavo modelov.
Route::resource('vozila', VehicleController::class)
    ->parameters(['vozila' => 'vehicle'])->names('vehicles');

Route::resource('servisi', ServiceController::class)
    ->parameters(['servisi' => 'service'])->names('services');
