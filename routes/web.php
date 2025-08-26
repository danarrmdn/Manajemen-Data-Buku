<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\SupervisorController;
use Illuminate\Support\Facades\Route;

// Rute Awal: Langsung arahkan ke halaman login
Route::get('/', function () {
    return redirect('/login');
});

// Rute untuk proses Login & Logout
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// SEMUA RUTE DI BAWAH INI MEMERLUKAN LOGIN
Route::middleware('auth')->group(function () {
    
    // Dashboard utama setelah login
    Route::get('/dashboard', function () {
        $user = request()->user(); // Ambil data pengguna

        if (in_array($user->role, ['admin', 'operator'])) {
            return redirect()->route('buku.index');
        }

        if ($user->role == 'supervisor') {
            return redirect()->route('supervisor.dashboard');
        }

        return redirect('/login');
    })->name('dashboard');

    // Rute HANYA untuk Admin (membuat, mengubah, menghapus)
    Route::middleware('check_role:admin')->group(function () {
        Route::resource('kategori', KategoriController::class)->except(['index', 'show']);
        Route::resource('penerbit', PenerbitController::class)->except(['index', 'show']);
        Route::resource('buku', BukuController::class)->except(['index', 'show']);
    });

    // Rute HANYA untuk Supervisor (validasi)
    Route::middleware('check_role:supervisor')->prefix('supervisor')->group(function () {
        Route::get('dashboard', [SupervisorController::class, 'index'])->name('supervisor.dashboard');
        Route::post('kategori/{kategori}/validasi', [SupervisorController::class, 'validasiKategori'])->name('supervisor.kategori.validasi');
        Route::post('penerbit/{penerbit}/validasi', [SupervisorController::class, 'validasiPenerbit'])->name('supervisor.penerbit.validasi');
    });

    // Rute untuk Admin & Operator (melihat daftar & detail)
    Route::middleware('check_role:admin,operator')->group(function () {
        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
        Route::get('/kategori/{kategori}', [KategoriController::class, 'show'])->name('kategori.show');
        Route::get('/penerbit', [PenerbitController::class, 'index'])->name('penerbit.index');
        Route::get('/penerbit/{penerbit}', [PenerbitController::class, 'show'])->name('penerbit.show');
        Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
        Route::get('/buku/{buku}', [BukuController::class, 'show'])->name('buku.show');
    });

});