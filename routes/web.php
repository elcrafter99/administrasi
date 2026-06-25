<?php

use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\JadwalDokterController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// 1. Rute Publik (Landing Page / Redirect ke Login)
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. Rute Terproteksi Otentikasi (Harus Login)
Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {

    // --- AKSES SEMUA ROLE (Super Admin, Petugas, Direktur) ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rute Profile Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- AKSES DATA MEDIS UTAMA (Bisa Diakses Bersama) ---
    // Diatur di dalam Controller/View menggunakan @role untuk pembatasan tombol aksinya
    Route::resource('dokter', DokterController::class);
    Route::resource('poli', PoliController::class);
    Route::resource('jadwal', JadwalDokterController::class);
    Route::resource('pasien', PasienController::class);

    // --- AKSES KHUSUS SUPER ADMIN ---
    Route::middleware(['role:Super Admin'])->group(function () {
        Route::resource('user', UserController::class);
    });

    // --- AKSES KHUSUS SUPER ADMIN & DIREKTUR (Pelaporan) ---
    Route::middleware(['role:Super Admin|Direktur'])->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
        Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
    });

    // --- AKSES TRANSAKSI: SUPER ADMIN & PETUGAS PENDAFTARAN ---
    Route::middleware(['role:Super Admin|Petugas Pendaftaran|Dokter'])->group(function () {
        Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
        Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
        Route::patch('/pendaftaran/{pendaftaran}/status', [PendaftaranController::class, 'updateStatus'])->name('pendaftaran.updateStatus');
        
        Route::get('/pendaftaran/{id}/karcis', [PendaftaranController::class, 'cetakKarcis'])->name('pendaftaran.karcis');
        Route::get('/pendaftaran/{id}/bukti', [PendaftaranController::class, 'cetakBukti'])->name('pendaftaran.bukti');
    });
});

require __DIR__.'/auth.php';