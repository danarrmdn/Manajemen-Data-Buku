<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Rute Awal -> Login
Route::get('/', fn () => redirect('/login'));

// Rute Login & Logout
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// --- SEMUA RUTE DI BAWAH INI MEMERLUKAN LOGIN ---
Route::middleware('auth')->group(function () {

    // Logika Pengalihan Setelah Login
    Route::get('/dashboard', function () {
        $user = request()->user();
        if ($user->role == 'admin') {
            return redirect()->route('admin.buku.index');
        }
        if ($user->role == 'operator') {
            return redirect()->route('operator.buku.index');
        }
        if ($user->role == 'supervisor') {
            return redirect()->route('supervisor.dashboard');
        }
        if ($user->role == 'pengguna') {
            return redirect()->route('user.dashboard');
        }
        return redirect('/login');
    })->name('dashboard');

    // --- Rute untuk ADMIN ---
    Route::middleware('check_role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('kategori', KategoriController::class);
        Route::resource('penerbit', PenerbitController::class);
        Route::resource('buku', BukuController::class);
    });

    // --- Rute untuk OPERATOR ---
    Route::middleware('check_role:operator')->prefix('operator')->name('operator.')->group(function () {
        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
        Route::get('/kategori/{kategori}', [KategoriController::class, 'show'])->name('kategori.show');
        Route::get('/penerbit', [PenerbitController::class, 'index'])->name('penerbit.index');
        Route::get('/penerbit/{penerbit}', [PenerbitController::class, 'show'])->name('penerbit.show');
        Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
        Route::get('/buku/{buku}', [BukuController::class, 'show'])->name('buku.show');
    });

    // --- Rute untuk SUPERVISOR ---
    Route::middleware('check_role:supervisor')->prefix('supervisor')->name('supervisor.')->group(function () {
        Route::get('dashboard', [SupervisorController::class, 'index'])->name('dashboard');
        Route::post('kategori/{kategori}/validasi', [SupervisorController::class, 'validasiKategori'])->name('kategori.validasi');
        Route::post('penerbit/{penerbit}/validasi', [SupervisorController::class, 'validasiPenerbit'])->name('penerbit.validasi');
    });

    // --- Rute untuk PENGGUNA BIASA ---
    Route::middleware('check_role:pengguna')->name('user.')->group(function () {
        Route::get('/beranda', [UserController::class, 'index'])->name('dashboard');
        Route::get('/buku/{buku}', [UserController::class, 'show'])->name('buku.show');
    });
});