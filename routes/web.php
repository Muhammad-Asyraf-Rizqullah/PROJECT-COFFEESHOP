<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

// ================================================================
// AUTH ROUTES (guest only)
// ================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout (perlu login)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ================================================================
// PROTECTED ROUTES (harus login)
// ================================================================
Route::middleware('auth')->group(function () {

    // Redirect root ke dashboard
    Route::get('/', fn() => redirect()->route('dashboard'));

    // ── Dashboard ────────────────────────────────────────────────
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Menu ─────────────────────────────────────────────────────
    Route::resource('menu', MenuController::class);

    // Toggle status menu (AJAX)
    Route::patch('/menu/{menu}/toggle-status', [MenuController::class, 'toggleStatus'])
        ->name('menu.toggle-status');

    // ── Barang ───────────────────────────────────────────────────
    Route::resource('barang', BarangController::class);

    // Update stok saja (restock)
    Route::patch('/barang/{barang}/update-stok', [BarangController::class, 'updateStok'])
        ->name('barang.update-stok');
});
