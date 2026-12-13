<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// ===== Halaman publik (tanpa login) =====
Route::get('/', [HomeController::class, 'index'])->name('home');

// ===== Auth =====
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== Halaman admin (wajib login) =====
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('laporan/hewan-pdf', [HewanController::class, 'exportPdf'])->name('hewan.pdf');
    Route::resource('hewan', HewanController::class);
});
