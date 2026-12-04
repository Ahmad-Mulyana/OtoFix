<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\ServiceOrderController;
use App\Http\Controllers\ServiceTypeController;

Route::get('/', fn () => redirect()->route('login'));

Auth::routes();

// Admin & Kasir
Route::middleware(['auth'])->group(function () {
    Route::get('/home', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('customers', CustomerController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('service-orders', ServiceOrderController::class)->only(['index', 'store', 'update', 'destroy']);
});

// Khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('mechanics', MechanicController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('service-types', ServiceTypeController::class)->only(['index', 'store', 'update', 'destroy']);
});
