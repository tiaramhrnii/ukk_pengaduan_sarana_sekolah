<?php

use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// --- 1. REDIRECT HALAMAN UTAMA ---
Route::get('/', function () {
    return redirect()->route('login');
});

// --- 2. GUEST ROUTES (Akses sebelum Login) ---
Route::middleware(['guest'])->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// --- 3. AUTH ROUTES (Wajib Login) ---
Route::middleware(['auth'])->group(function () {
    
    // Proses Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- FITUR SISWA ---
    Route::prefix('siswa')->group(function () {
        // Dashboard Siswa
        Route::get('/dashboard', [SiswaController::class, 'index'])->name('siswa.index');
        
        // Simpan Aspirasi
        Route::post('/aspirasi/simpan', [SiswaController::class, 'store'])->name('aspirasi.store');

        // Tanggapi Balik Feedback Admin
        Route::post('/aspirasi/tanggapi/{id}', [SiswaController::class, 'tanggapi'])->name('aspirasi.tanggapi');
    });

    // --- FITUR ADMIN ---
    Route::prefix('admin')->group(function () {
        // Dashboard Admin (Daftar Aspirasi & Filter)
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        
        // Update Status & Tanggapan Admin 
        Route::put('/update/{id}', [AdminController::class, 'update'])->name('admin.update');

        // Manajemen Kategori
        Route::post('/kategori', [AdminController::class, 'storeKategori'])->name('admin.kategori.store');
        Route::delete('/kategori/{id}', [AdminController::class, 'destroyKategori'])->name('admin.kategori.destroy');

        // Cetak Laporan
        Route::get('/cetak-laporan', [AdminController::class, 'cetakLaporan'])->name('admin.cetak');
    });
    
});