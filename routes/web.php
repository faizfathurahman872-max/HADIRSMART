
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\RekapitulasiController;
use App\Http\Controllers\LaporanKehadiranController;


// ========================================
// HALAMAN LOGIN
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});


// ========================================
// HALAMAN UTAMA SETELAH LOGIN
// ========================================

Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/akun', [AuthController::class, 'accounts'])
        ->name('akun.index');

    Route::post('/akun', [AuthController::class, 'storeAccount'])
        ->name('akun.store');

    Route::delete('/akun/{akun}', [AuthController::class, 'destroyAccount'])
        ->name('akun.destroy');


    // DASHBOARD
    Route::get('/', [KehadiranController::class, 'dashboard'])
        ->name('dashboard');


    // ====================================
    // DATA SISWA
    // ====================================

    Route::resource('siswa', SiswaController::class)
        ->except(['show']);


    // ====================================
    // DATA KELAS
    // ====================================

    Route::resource('kelas', KelasController::class)
        ->except(['show']);


    // ====================================
    // ABSENSI SISWA
    // ====================================

    Route::get('/kehadiran', [KehadiranController::class, 'index'])
        ->name('kehadiran.index');

    Route::post('/kehadiran', [KehadiranController::class, 'store'])
        ->name('kehadiran.store');


    // ====================================
    // REKAPITULASI KEHADIRAN
    // ====================================

    Route::get('/rekapitulasi', [RekapitulasiController::class, 'index'])
        ->name('rekapitulasi.index');

    Route::get('/rekapitulasi/pdf', [RekapitulasiController::class, 'cetakPdf'])
        ->name('rekapitulasi.pdf');


    // ====================================
    // LAPORAN KEHADIRAN
    // ====================================

    Route::get('/laporan-kehadiran', [
        LaporanKehadiranController::class,
        'index'
    ])->name('laporan.kehadiran');

    Route::get('/laporan-kehadiran/pdf', [
        LaporanKehadiranController::class,
        'cetakPdf'
    ])->name('laporan.kehadiran.pdf');


    // ====================================
    // REKAPITULASI LAMA
    // ====================================

    Route::get('/kehadiran/rekap', [
        KehadiranController::class,
        'rekap'
    ])->name('kehadiran.rekap');

    Route::get('/kehadiran/rekap/pdf', [
        KehadiranController::class,
        'exportPdf'
    ])->name('kehadiran.rekap.pdf');

});