<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\RuangController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Peminjam\KeranjangController;
use App\Http\Controllers\Peminjam\PengajuanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== POV USER (terbuka untuk umum) ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/daftar-ruang', [HomeController::class, 'daftarRuang'])->name('user.daftar-ruang');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

// ===== PROFIL (semua yang sudah login) ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== POV PEMINJAM (wajib login DAN role user) ===== //
Route::prefix('peminjam')->name('peminjam.')->middleware(['auth', 'role:user'])->group(function () {
    Route::resource('keranjang', KeranjangController::class)->only(['index', 'store', 'destroy']);
    Route::resource('pengajuan', PengajuanController::class)->only(['index', 'store']);
});

// ===== POV ADMIN (wajib login DAN role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('ruang', RuangController::class);
    Route::resource('kategori', KategoriController::class)->except('show');
    Route::resource('peminjaman', PeminjamanController::class);
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
});

// ===== ROUTE LOGIN, REGISTER, LOGOUT, LUPA PASSWORD (dari Breeze) ===== //
require __DIR__ . '/auth.php';