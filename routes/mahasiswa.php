<?php

use App\Http\Controllers\Mahasiswa\AuthController;
use App\Http\Controllers\Mahasiswa\CatalogController;
use App\Http\Controllers\Mahasiswa\DashboardController;
use App\Http\Controllers\Mahasiswa\HistoryController;
use App\Http\Controllers\Mahasiswa\LoanRequestController;
use App\Http\Controllers\Mahasiswa\LabClearanceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal Mahasiswa Routes — Inventra Lab Komputer PTIK UNS
|--------------------------------------------------------------------------
*/

Route::prefix('mahasiswa')->name('mahasiswa.')->group(function (): void {

    // Login dan pendaftaran mahasiswa
    Route::get('/masuk', [AuthController::class, 'login'])->name('login');
    Route::post('/masuk', [AuthController::class, 'authenticate'])->name('authenticate');

    Route::get('/daftar', [AuthController::class, 'register'])->name('register');
    Route::post('/daftar', [AuthController::class, 'store'])->name('register.store');

    // Halaman khusus mahasiswa yang sudah login
    Route::middleware(['auth', 'role:mahasiswa'])->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');
        Route::get('/riwayat', [HistoryController::class, 'index'])->name('history');
        Route::get('/surat-bebas-lab', [LabClearanceController::class, 'show'])->name('clearance');
        Route::get('/surat-bebas-lab/{letter}/unduh', [LabClearanceController::class, 'download'])->name('clearance.download');
        Route::get('/peminjaman', [LoanRequestController::class, 'create'])->name('loans.create');
        Route::post('/peminjaman', [LoanRequestController::class, 'store'])->name('loans.store');
        Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    });
});
