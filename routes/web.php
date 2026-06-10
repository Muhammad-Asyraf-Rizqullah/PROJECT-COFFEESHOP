<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MenuController;

// Rute Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('proses.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Riwayat Transaksi
    Route::get('/transaksi/riwayat', [TransaksiController::class, 'index'])->name('transaksi.riwayat');

    // Order Kasir
    Route::get('/order/kasir', [OrderController::class, 'index'])->name('order.kasir');

    // Stok Gudang (CRUD)
    Route::get('/stok/gudang',      [StokController::class, 'index'])->name('stok.gudang');
    Route::get('/stok/tambah',      [StokController::class, 'create'])->name('stok.create');
    Route::post('/stok',            [StokController::class, 'store'])->name('stok.store');
    Route::get('/stok/{id}/edit',   [StokController::class, 'edit'])->name('stok.edit');
    Route::put('/stok/{id}',        [StokController::class, 'update'])->name('stok.update');
    Route::delete('/stok/{id}',     [StokController::class, 'destroy'])->name('stok.destroy');

    // FIX: Menu (CRUD lengkap — edit, update, destroy sebelumnya tidak ada)
    Route::get('/menu',             [MenuController::class, 'index'])->name('menu.index');
    Route::post('/menu',            [MenuController::class, 'store'])->name('menu.store');
    Route::get('/menu/{id}/edit',   [MenuController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{id}',        [MenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{id}',     [MenuController::class, 'destroy'])->name('menu.destroy');
});

Route::get('/', function () {
    return redirect()->route('login');
});