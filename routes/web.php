<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\InteraksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\PenangananController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('welcome'))->name('home');

/* ---------- Autentikasi ---------- */
Route::redirect('/login', '/masuk');
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /* ---------- B. Fitur Warga ---------- */
    Route::middleware('role:warga')->group(function () {
        Route::get('/laporan/buat', [LaporanController::class, 'create'])->name('laporan.create');
        Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
        Route::get('/laporan-saya', [LaporanController::class, 'saya'])->name('laporan.saya');
    });

    // Boleh diakses semua peran yang sudah login
    Route::get('/jelajahi', [LaporanController::class, 'jelajahi'])->name('laporan.jelajahi');
    Route::get('/laporan/{laporan}', [LaporanController::class, 'show'])->whereNumber('laporan')->name('laporan.show');
    Route::post('/laporan/{laporan}/dukung', [InteraksiController::class, 'dukung'])->whereNumber('laporan')->name('laporan.dukung');
    Route::post('/laporan/{laporan}/komentar', [InteraksiController::class, 'komentar'])->whereNumber('laporan')->name('laporan.komentar');

    /* ---------- C. Fitur Admin Pemda ---------- */
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        /* Verifikasi & Disposisi */
        Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
        Route::get('/verifikasi/{id}', [VerifikasiController::class, 'show'])->whereNumber('id')->name('verifikasi.show');
        Route::post('/verifikasi/{id}', [VerifikasiController::class, 'update'])->whereNumber('id')->name('verifikasi.update');

        /* Data Master (Kategori, Dinas, Pengguna) */
        Route::get('/data-master/kategori', [MasterDataController::class, 'kategori'])->name('master.kategori');
        Route::post('/data-master/kategori', [MasterDataController::class, 'kategoriStore'])->name('master.kategori.store');
        Route::put('/data-master/kategori/{id}', [MasterDataController::class, 'kategoriUpdate'])->whereNumber('id')->name('master.kategori.update');
        Route::delete('/data-master/kategori/{id}', [MasterDataController::class, 'kategoriDestroy'])->whereNumber('id')->name('master.kategori.destroy');

        Route::get('/data-master/dinas', [MasterDataController::class, 'dinas'])->name('master.dinas');
        Route::post('/data-master/dinas', [MasterDataController::class, 'dinasStore'])->name('master.dinas.store');
        Route::put('/data-master/dinas/{id}', [MasterDataController::class, 'dinasUpdate'])->whereNumber('id')->name('master.dinas.update');
        Route::delete('/data-master/dinas/{id}', [MasterDataController::class, 'dinasDestroy'])->whereNumber('id')->name('master.dinas.destroy');

        Route::get('/data-master/pengguna', [MasterDataController::class, 'user'])->name('master.user');
        Route::post('/data-master/pengguna', [MasterDataController::class, 'userStore'])->name('master.user.store');
        Route::put('/data-master/pengguna/{id}', [MasterDataController::class, 'userUpdate'])->whereNumber('id')->name('master.user.update');
        Route::delete('/data-master/pengguna/{id}', [MasterDataController::class, 'userDestroy'])->whereNumber('id')->name('master.user.destroy');

       /* Ekspor Laporan */
        /* Ekspor Laporan */
    Route::get('/ekspor', [ExportController::class, 'index'])->name('ekspor');
    Route::match(['get', 'post'], '/ekspor/unduh', [ExportController::class, 'unduh'])->name('ekspor.unduh');
    
    });

    /* ---------- D. Fitur Petugas Dinas ---------- */
    Route::prefix('petugas')->name('petugas.')->middleware('role:petugas')->group(function () {
        Route::get('/tugas', [PenangananController::class, 'index'])->name('tugas.index');
        Route::get('/tugas/{laporan}/progres', [PenangananController::class, 'edit'])->whereNumber('laporan')->name('tugas.edit');
        Route::post('/tugas/{laporan}/progres', [PenangananController::class, 'update'])->whereNumber('laporan')->name('tugas.update');
    });
});