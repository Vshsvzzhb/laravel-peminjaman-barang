<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// 1. Landing Page
Route::get('/', function () {
    return view('auth.login');
});

// 2. Proteksi Semua Route dengan Middleware Auth
Route::middleware(['auth', 'verified'])->group(function () {

    // --- Dashboard ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- Manajemen Inventory (Barang) ---
    Route::resource('barang', BarangController::class);
    Route::put('/barang/{id}/tambah-stok', [BarangController::class, 'tambahStok'])->name('barang.tambahStok');
    Route::put('/barang/{id}/kurangi', [BarangController::class, 'kurangiStok'])->name('barang.kurangi');

    // --- Transaksi Peminjaman ---
    // Bagian Peminjaman di web.php
    Route::get('/pinjam', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/pinjam', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/riwayat', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::put('/kembali/{id}', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');
    // --- Profile User ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
