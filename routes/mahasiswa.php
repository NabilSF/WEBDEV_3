<?php

use App\Http\Controllers\Mahasiswa\AuthController;
use App\Http\Controllers\Mahasiswa\CatalogController;
use App\Http\Controllers\Mahasiswa\DashboardController;
use App\Http\Controllers\Mahasiswa\HistoryController;
use App\Http\Controllers\Mahasiswa\LoanRequestController;
use App\Http\Middleware\EnsureStudentSession;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal Mahasiswa Routes — Inventra Lab Komputer PTIK UNS
|--------------------------------------------------------------------------
| Seluruh route portal mahasiswa berada di bawah prefix /mahasiswa
| agar terpisah dari route Admin.
*/

Route::prefix('mahasiswa')->name('mahasiswa.')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'login'])->name('login');
    Route::post('/masuk', [AuthController::class, 'authenticate'])->name('authenticate');

    Route::middleware(['auth', 'role:mahasiswa', EnsureStudentSession::class])->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');
        Route::get('/riwayat', [HistoryController::class, 'index'])->name('history');
        Route::get('/peminjaman', [LoanRequestController::class, 'create'])->name('loans.create');
        Route::post('/peminjaman', [LoanRequestController::class, 'store'])->name('loans.store');
        Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    });
});
