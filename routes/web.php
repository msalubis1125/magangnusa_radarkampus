<?php

use App\Http\Controllers\AdminProdi\AdminProdiVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Company\CompanyOpportunityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OpportunityController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - MAGANGNUSA
|--------------------------------------------------------------------------
*/

// Beranda & Katalog Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/peluang', [OpportunityController::class, 'index'])->name('peluang.index');
Route::get('/peluang/{id}', [OpportunityController::class, 'show'])->name('peluang.show');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/demo-login/{role}', [LoginController::class, 'demoLogin'])->name('demo.login');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// 1. Modul Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'mahasiswa'])->name('dashboard');
});

// 2. Modul Admin Program Studi
Route::middleware(['auth', 'role:admin_prodi'])->prefix('admin-prodi')->name('admin-prodi.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminProdi'])->name('dashboard');
    Route::get('/verifikasi', [AdminProdiVerificationController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi/{id}', [AdminProdiVerificationController::class, 'show'])->name('verifikasi.show');
    Route::post('/verifikasi/{id}/setujui', [AdminProdiVerificationController::class, 'approve'])->name('verifikasi.approve');
    Route::post('/verifikasi/{id}/tolak', [AdminProdiVerificationController::class, 'reject'])->name('verifikasi.reject');
});

// 3. Modul Perusahaan / Mitra Industri
Route::middleware(['auth', 'role:perusahaan'])->prefix('perusahaan')->name('perusahaan.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'perusahaan'])->name('dashboard');
    Route::get('/peluang/baru', [CompanyOpportunityController::class, 'create'])->name('peluang.create');
    Route::post('/peluang', [CompanyOpportunityController::class, 'store'])->name('peluang.store');
    Route::get('/peluang/{id}/edit', [CompanyOpportunityController::class, 'edit'])->name('peluang.edit');
    Route::put('/peluang/{id}', [CompanyOpportunityController::class, 'update'])->name('peluang.update');
});

// 4. Modul Admin Sistem
Route::middleware(['auth', 'role:admin_sistem'])->prefix('admin-sistem')->name('admin-sistem.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminSistem'])->name('dashboard');
});
