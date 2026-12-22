<?php

use App\Http\Controllers\AdminLoanController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\LoanReturnController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\LabClearanceController;
use App\Http\Controllers\FrontendPreviewController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Inventra Lab Komputer PTIK UNS
|--------------------------------------------------------------------------
| Route untuk dashboard, kategori, lokasi, inventaris,
| dan form peminjaman.
*/

// Landing Page — Pilihan Akses Inventra
Route::view('/', 'landing')
    ->name('landing');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/masuk', [AdminAuthController::class, 'login'])->name('login');
    Route::post('/masuk', [AdminAuthController::class, 'authenticate'])->name('login.submit');
    Route::post('/keluar', [AdminAuthController::class, 'logout'])->middleware('auth')->name('logout');

    Route::middleware(['auth', 'role:admin'])->group(function (): void {
        Route::resource('mahasiswa', StudentController::class)
            ->names('students')
            ->parameters(['mahasiswa' => 'student'])
            ->except(['show']);
        Route::get('/mahasiswa/{student}/surat-bebas-lab', [LabClearanceController::class, 'show'])->name('clearance.show');
        Route::post('/mahasiswa/{student}/surat-bebas-lab', [LabClearanceController::class, 'issue'])->name('clearance.issue');
        Route::get('/surat-bebas-lab/{letter}/unduh', [LabClearanceController::class, 'download'])->name('clearance.download');

        // BL-09 Pengembalian — daftar alat yang masih dipinjam + riwayat
        Route::get('/pengembalian', [LoanReturnController::class, 'index'])->name('returns.index');

        // BL-10 Laporan — riwayat transaksi dengan filter + ekspor CSV
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/ekspor', [ReportController::class, 'export'])->name('reports.export');

        Route::prefix('peminjaman')->name('loans.')->group(function (): void {
            Route::get('/', [AdminLoanController::class, 'index'])->name('index');
            Route::get('/{loan}', [AdminLoanController::class, 'show'])->name('show');
            Route::patch('/{loan}/approve', [AdminLoanController::class, 'approve'])->name('approve');
            Route::patch('/{loan}/reject', [AdminLoanController::class, 'reject'])->name('reject');
            // BL-09 Pengembalian
            Route::post('/{loan}/pengembalian', [LoanReturnController::class, 'store'])->name('returns.store');
        });
    });
});

Route::get('/admin', [FrontendPreviewController::class, 'dashboard'])
    ->middleware(['auth', 'role:admin'])
    ->name('dashboard');

// Modul operasional hanya untuk admin.
Route::middleware(['auth', 'role:admin'])->group(function (): void {
Route::prefix('categories')->name('categories.')->group(function (): void {
    Route::get('/', [FrontendPreviewController::class, 'categoriesIndex'])->name('index');
    Route::get('/create', [FrontendPreviewController::class, 'categoriesCreate'])->name('create');
    Route::post('/', [FrontendPreviewController::class, 'categoriesStore'])->name('store');
    Route::get('/{category}/edit', [FrontendPreviewController::class, 'categoriesEdit'])->name('edit');
    Route::put('/{category}', [FrontendPreviewController::class, 'categoriesUpdate'])->name('update');
    Route::delete('/{category}', [FrontendPreviewController::class, 'categoriesDestroy'])->name('destroy');
});

// Lokasi Penyimpanan
Route::resource('locations', LocationController::class)->except(['show']);

// Inventaris
Route::resource('inventories', InventoryController::class);
});

// Peminjaman
// Peminjaman
Route::get('/peminjaman/create', [LoanController::class, 'create'])
    ->middleware(['auth', 'role:mahasiswa'])
    ->name('loans.create');

Route::post('/peminjaman', [LoanController::class, 'store'])
    ->middleware(['auth', 'role:mahasiswa'])
    ->name('loans.store');

require __DIR__.'/mahasiswa.php';
