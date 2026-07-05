<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use Illuminate\Support\Facades\Route;

// ================= DASHBOARD =================
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// ================= BUKU =================
// PENTING: rute /buku/search HARUS didaftarkan SEBELUM /buku/{buku}
// agar "search" tidak dianggap sebagai parameter {buku}.
Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');
Route::resource('buku', BukuController::class);

// ================= ANGGOTA =================
Route::resource('anggota', AnggotaController::class);

// Redirect halaman utama ke dashboard (opsional)
Route::get('/', function () {
    return redirect()->route('dashboard');
});
