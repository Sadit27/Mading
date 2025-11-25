<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/public/artikel/{artikel}', [HomeController::class, 'showArtikel'])->name('artikel.show.public');
Route::get('/public/artikel/{artikel}/download', [HomeController::class, 'downloadArtikelPdf'])->name('artikel.download.pdf');
Route::get('/public/kategori/{kategori}', [HomeController::class, 'showKategori'])->name('kategori.show.public');

// Like Routes (requires auth)
Route::middleware('auth')->group(function () {
    Route::post('/artikel/{artikel}/like', [App\Http\Controllers\LikeController::class, 'toggle'])->name('artikel.like');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/search', [DashboardController::class, 'search'])->name('dashboard.search');
    
    // Artikel Routes
    Route::get('/verifikasi', [App\Http\Controllers\ArtikelController::class, 'verifikasi'])->name('artikel.verifikasi');
    Route::resource('artikel', App\Http\Controllers\ArtikelController::class);
    Route::patch('/artikel/{artikel}/status', [App\Http\Controllers\ArtikelController::class, 'updateStatus'])->name('artikel.updateStatus');
    
    // Moderasi Routes (Admin & Guru only)
    Route::post('/artikel/{artikel}/approve', [App\Http\Controllers\ArtikelController::class, 'approve'])->name('artikel.approve');
    Route::post('/artikel/{artikel}/reject', [App\Http\Controllers\ArtikelController::class, 'reject'])->name('artikel.reject');
    
    // Kategori Routes
    Route::resource('kategori', App\Http\Controllers\KategoriController::class)->except(['show']);
    // Users Routes (Admin only)
    Route::resource('users', App\Http\Controllers\UserController::class);
    
    // Laporan Routes
    Route::get('/laporan', [App\Http\Controllers\LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/pdf', [App\Http\Controllers\LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
    
    // Notification Routes
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
});