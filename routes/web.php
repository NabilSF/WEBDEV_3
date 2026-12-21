<?php

use App\Http\Controllers\AdminLoanController;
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

// Dashboard Admin
Route::get('/admin', [FrontendPreviewController::class, 'dashboard'])
    ->name('dashboard');

// Kategori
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

// Peminjaman
// Peminjaman
Route::get('/peminjaman/create', [LoanController::class, 'create'])
    ->name('loans.create');

Route::post('/peminjaman', [LoanController::class, 'store'])
    ->name('loans.store');

// Pengelolaan Peminjaman (Admin)
Route::prefix('admin/peminjaman')->name('admin.loans.')->group(function (): void {
    Route::get('/', [AdminLoanController::class, 'index'])->name('index');
    Route::get('/{loan}', [AdminLoanController::class, 'show'])->name('show');
    Route::patch('/{loan}/approve', [AdminLoanController::class, 'approve'])->name('approve');
    Route::patch('/{loan}/reject', [AdminLoanController::class, 'reject'])->name('reject');
});

require __DIR__.'/mahasiswa.php';
