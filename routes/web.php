<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KartuController;
use App\Http\Controllers\Admin\ModeController;
use App\Http\Controllers\Admin\RekapController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PantauController;
use App\Http\Controllers\SimulasiController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Walikelas\DashboardController as WalikelasDashboardController;
use App\Http\Controllers\Walikelas\SiswaController as WalikelasSiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pantau', [PantauController::class, 'index'])->name('pantau');
Route::get('/pantau/selatan', [PantauController::class, 'selatan'])->name('pantau.selatan');
Route::get('/pantau/utara', [PantauController::class, 'utara'])->name('pantau.utara');
Route::get('/pantau/data', [PantauController::class, 'data'])->name('pantau.data');
Route::get('/simulasi', [SimulasiController::class, 'index'])->name('simulasi');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/export', [AdminDashboardController::class, 'export'])->name('export');
        Route::get('/rekap/bulanan', [RekapController::class, 'bulanan'])->name('rekap.bulanan');
        Route::get('/rekap/bulanan/export', [RekapController::class, 'exportBulanan'])->name('rekap.bulanan.export');
        Route::get('/rekap/semester', [RekapController::class, 'semester'])->name('rekap.semester');
        Route::get('/rekap/semester/export', [RekapController::class, 'exportSemester'])->name('rekap.semester.export');
        Route::post('/mode', [ModeController::class, 'update'])->name('mode.update');
        Route::resource('/siswa', SiswaController::class)->except(['show']);
        Route::get('/siswa/{siswa}/kartu', [KartuController::class, 'halaman'])->name('siswa.kartu');
        Route::post('/siswa/{siswa}/kartu', [KartuController::class, 'daftar'])->name('siswa.kartu.daftar');
        Route::delete('/siswa/{siswa}/kartu', [KartuController::class, 'batal'])->name('siswa.kartu.batal');
        Route::get('/siswa/{siswa}/kartu/status', [KartuController::class, 'status'])->name('siswa.kartu.status');
    });

    Route::middleware('role:walikelas')->prefix('walikelas')->name('walikelas.')->group(function () {
        Route::get('/dashboard', [WalikelasDashboardController::class, 'index'])->name('dashboard');
        Route::get('/siswa', [WalikelasSiswaController::class, 'index'])->name('siswa');
    });

    Route::middleware('role:siswa')->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    });
});
