<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Home Page
Route::get('/', [VendorController::class, 'index'])->name('home');

// Login System Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('/vendor/register', [VendorController::class, 'create'])->name('vendor.register');
Route::post('/vendor/register', [VendorController::class, 'store'])->name('vendor.register.store');

Route::get('/customer/register', [CustomerController::class, 'create'])->name('customer.register');
Route::post('/customer/register', [CustomerController::class, 'store'])->name('customer.register.store');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Customer Dashboard
    Route::get('/customer/dashboard', [DashboardController::class, 'customerIndex'])
        ->name('customer.dashboard');

    // Vendor Dashboard
    Route::get('/vendor/dashboard', [DashboardController::class, 'vendorIndex'])
        ->name('vendor.dashboard');

    // Service Management
    Route::get('/service/create', [ServiceController::class, 'create'])
        ->name('service.create');

    Route::post('/service/store', [ServiceController::class, 'store'])
        ->name('service.store');
});