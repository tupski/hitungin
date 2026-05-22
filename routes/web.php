<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\KalkulatorController;

Route::get('/', function () {
    return view('welcome');
});

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Login routes (accessible without authentication)
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    // Protected admin routes (require authentication)
    Route::middleware('admin')->group(function () {
        // Logout route
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');

        // Dashboard route
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        // Placeholder routes for menu items (will be implemented in later tasks)
        Route::resource('kategori', KategoriController::class)->except(['show']);
        Route::resource('kalkulator', KalkulatorController::class)->except(['show']);
        Route::get('artikel', fn() => redirect()->route('admin.dashboard'))->name('artikel.index');
        Route::get('halaman', fn() => redirect()->route('admin.dashboard'))->name('halaman.index');
        Route::get('slot-iklan', fn() => redirect()->route('admin.dashboard'))->name('slot-iklan.index');
        Route::get('pengaturan', fn() => redirect()->route('admin.dashboard'))->name('pengaturan.index');
    });
});
