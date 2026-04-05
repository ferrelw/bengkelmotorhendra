<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\LayananController;

/*
|--------------------------------------------------------------------------
| Web Routes — Bengkel Motor Hendra
|--------------------------------------------------------------------------
*/

// ── Public Routes ──────────────────────────────────────────────
Route::get('/', [BookingController::class, 'index'])->name('home');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

// ── Admin Auth Routes ───────────────────────────────────────────
Route::get('/admin/login',   [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login',  [AdminLoginController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// ── Admin Protected Routes (harus login) ───────────────────────
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD Layanan
    Route::resource('layanan', LayananController::class);
});
