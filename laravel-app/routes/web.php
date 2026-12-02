<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\NurseAccountController;
use App\Http\Controllers\Admin\QueueHistoryController as AdminQueueHistoryController;
use App\Http\Controllers\Admin\SystemInfoController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Perawat\DashboardController as PerawatDashboardController;
use App\Http\Controllers\Perawat\QueueHistoryController as PerawatQueueHistoryController;
use App\Http\Controllers\Perawat\QueueProcessController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - JANTERA (JANTung Evaluasi Risiko Antrean)
|--------------------------------------------------------------------------
*/

// Root redirect
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('perawat.dashboard');
    }
    return redirect()->route('login');
});

// Autentikasi Pengguna
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Lupa & Reset Kata Sandi
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Profil Pengguna (bisa diakses Admin & Perawat)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Area Role Perawat
Route::middleware(['auth', 'role:perawat'])->prefix('perawat')->as('perawat.')->group(function () {
    Route::get('/dashboard', [PerawatDashboardController::class, 'index'])->name('dashboard');

    // Pendaftaran Pasien Uji Baru
    Route::post('/pasien/store', [QueueProcessController::class, 'storePatient'])->name('pasien.store');

    // Proses & Hasil Evaluasi Antrean
    Route::get('/antrean/proses', [QueueProcessController::class, 'create'])->name('antrean.proses');
    Route::get('/antrean/cari-pasien', [QueueProcessController::class, 'searchPatient'])->name('antrean.search');
    Route::post('/antrean/proses', [QueueProcessController::class, 'process'])->name('antrean.proses.store');
    Route::get('/antrean/hasil/{id}', [QueueProcessController::class, 'showResult'])->name('antrean.hasil');

    // Riwayat Antrean
    Route::get('/antrean/riwayat', [PerawatQueueHistoryController::class, 'index'])->name('antrean.riwayat');
    Route::get('/antrean/riwayat/{id}', [PerawatQueueHistoryController::class, 'show'])->name('antrean.riwayat.show');
});

// Area Role Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Manajemen Akun Perawat
    Route::get('/perawat', [NurseAccountController::class, 'index'])->name('perawat.index');
    Route::get('/perawat/create', [NurseAccountController::class, 'create'])->name('perawat.create');
    Route::post('/perawat', [NurseAccountController::class, 'store'])->name('perawat.store');
    Route::get('/perawat/{id}/edit', [NurseAccountController::class, 'edit'])->name('perawat.edit');
    Route::put('/perawat/{id}', [NurseAccountController::class, 'update'])->name('perawat.update');
    Route::delete('/perawat/{id}', [NurseAccountController::class, 'destroy'])->name('perawat.destroy');
    Route::patch('/perawat/{id}/toggle-status', [NurseAccountController::class, 'toggleStatus'])->name('perawat.toggle-status');

    // Statistik Antrean
    Route::get('/statistik', [AdminDashboardController::class, 'statistik'])->name('statistik');
    Route::get('/statistik/cetak', [AdminDashboardController::class, 'cetakStatistik'])->name('statistik.cetak');

    // Riwayat Antrean Global & Cetak Tiket Antrean (Admin)
    Route::get('/antrean/riwayat', [AdminQueueHistoryController::class, 'index'])->name('antrean.riwayat');
    Route::get('/antrean/riwayat/{id}', [AdminQueueHistoryController::class, 'show'])->name('antrean.riwayat.show');
    Route::get('/antrean/hasil/{id}', [AdminQueueHistoryController::class, 'show'])->name('antrean.hasil');
    Route::put('/antrean/{id}', [AdminQueueHistoryController::class, 'update'])->name('antrean.update');
    Route::delete('/antrean/{id}', [AdminQueueHistoryController::class, 'destroy'])->name('antrean.destroy');

    // Informasi Model & Batasan Sistem
    Route::get('/informasi-sistem', [SystemInfoController::class, 'index'])->name('informasi-sistem');
});
