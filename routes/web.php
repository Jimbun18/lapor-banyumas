<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Import semua Controller yang kita buat
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Warga\PengaduanController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes (Lapor Banyumas)
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. AREA PUBLIK (Bisa diakses tanpa login)
// ==========================================

// Halaman Depan (Landing Page)
Route::get('/', [PublicController::class, 'index'])->name('home');

// Halaman Statis (Tentang, Cara, FAQ)
Route::get('/tentang', [PublicController::class, 'tentang'])->name('tentang');
Route::get('/cara-melapor', [PublicController::class, 'cara'])->name('cara');
Route::get('/faq', [PublicController::class, 'faq'])->name('faq');

// Halaman Pantau Laporan
Route::get('/laporan-publik', [PublicController::class, 'laporan'])->name('laporan.publik');

// Halaman Detail Laporan (Supaya bisa dibaca publik)
Route::get('/laporan/{id}', [PublicController::class, 'show'])->name('laporan.show');


// ==========================================
// 2. AREA WARGA (Harus Login)
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Warga
    Route::get('/dashboard', [PengaduanController::class, 'index'])->name('dashboard');

    // Fitur Membuat Pengaduan
    Route::get('/pengaduan/buat', function () {
    $categories = \App\Models\Category::all(); // Ambil semua kategori
    return view('warga.create', compact('categories'));
})->name('pengaduan.create');
    
    Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');

    // Kirim Komentar (Hanya user login yang bisa komen)
    Route::post('/laporan/{id}/komentar', [PublicController::class, 'storeComment'])->name('laporan.comment');

    // Profil User (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ==========================================
// 3. AREA ADMIN (Login + Role Admin)
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Update Status Laporan
    Route::patch('/complaint/{id}/status', [AdminDashboardController::class, 'updateStatus'])->name('update-status');

    // Export Excel
    Route::get('/export', [AdminDashboardController::class, 'export'])->name('export');

    // CMS Pengaturan Website (Judul, Warna, Teks)
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Kelola Kategori (Tambah & Hapus)
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Kelola Pengguna (Blokir Akun)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{id}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
});

// Load file auth bawaan (Login, Register, Logout)
require __DIR__.'/auth.php';