<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profil-saya', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil-saya', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/{module}/export', [ModuleController::class, 'export'])->whereIn('module', ['profil-sadapan', 'lokasi-penyadap', 'peludangan', 'jadwal-quare', 'mutasi-getah', 'rencana-realisasi', 'monitoring', 'manajemen-pengguna'])->name('module.export');
    Route::get('/{module}', [ModuleController::class, 'index'])->whereIn('module', ['profil-sadapan', 'lokasi-penyadap', 'peludangan', 'jadwal-quare', 'mutasi-getah', 'rencana-realisasi', 'monitoring', 'manajemen-pengguna'])->name('module');
    Route::post('/{module}', [ModuleController::class, 'store'])->whereIn('module', ['profil-sadapan', 'lokasi-penyadap', 'peludangan', 'jadwal-quare', 'mutasi-getah', 'rencana-realisasi', 'monitoring', 'manajemen-pengguna'])->name('module.store');
    Route::put('/{module}/{id}', [ModuleController::class, 'update'])->whereIn('module', ['profil-sadapan', 'lokasi-penyadap', 'peludangan', 'jadwal-quare', 'mutasi-getah', 'rencana-realisasi', 'monitoring', 'manajemen-pengguna'])->name('module.update');
    Route::delete('/{module}/{id}', [ModuleController::class, 'destroy'])->whereIn('module', ['profil-sadapan', 'lokasi-penyadap', 'peludangan', 'jadwal-quare', 'mutasi-getah', 'rencana-realisasi', 'monitoring', 'manajemen-pengguna'])->name('module.destroy');
});
