<?php

use App\Http\Controllers\FrontendPreviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Inventra Lab Komputer PTIK UNS (Tahap UTS)
|--------------------------------------------------------------------------
| Nama route mengikuti standar resource Laravel agar mudah diganti ke
| CategoryController, LocationController, dan InventoryController saat
| integrasi backend selesai.
*/

Route::get('/', [FrontendPreviewController::class, 'dashboard'])->name('dashboard');

Route::prefix('categories')->name('categories.')->group(function (): void {
    Route::get('/', [FrontendPreviewController::class, 'categoriesIndex'])->name('index');
    Route::get('/create', [FrontendPreviewController::class, 'categoriesCreate'])->name('create');
    Route::post('/', [FrontendPreviewController::class, 'categoriesStore'])->name('store');
    Route::get('/{category}/edit', [FrontendPreviewController::class, 'categoriesEdit'])->name('edit');
    Route::put('/{category}', [FrontendPreviewController::class, 'categoriesUpdate'])->name('update');
    Route::delete('/{category}', [FrontendPreviewController::class, 'categoriesDestroy'])->name('destroy');
});

Route::prefix('locations')->name('locations.')->group(function (): void {
    Route::get('/', [FrontendPreviewController::class, 'locationsIndex'])->name('index');
    Route::get('/create', [FrontendPreviewController::class, 'locationsCreate'])->name('create');
    Route::post('/', [FrontendPreviewController::class, 'locationsStore'])->name('store');
    Route::get('/{location}/edit', [FrontendPreviewController::class, 'locationsEdit'])->name('edit');
    Route::put('/{location}', [FrontendPreviewController::class, 'locationsUpdate'])->name('update');
    Route::delete('/{location}', [FrontendPreviewController::class, 'locationsDestroy'])->name('destroy');
});

Route::prefix('inventories')->name('inventories.')->group(function (): void {
    Route::get('/', [FrontendPreviewController::class, 'inventoriesIndex'])->name('index');
    Route::get('/create', [FrontendPreviewController::class, 'inventoriesCreate'])->name('create');
    Route::post('/', [FrontendPreviewController::class, 'inventoriesStore'])->name('store');
    Route::get('/{inventory}', [FrontendPreviewController::class, 'inventoriesShow'])->name('show');
    Route::get('/{inventory}/edit', [FrontendPreviewController::class, 'inventoriesEdit'])->name('edit');
    Route::put('/{inventory}', [FrontendPreviewController::class, 'inventoriesUpdate'])->name('update');
    Route::delete('/{inventory}', [FrontendPreviewController::class, 'inventoriesDestroy'])->name('destroy');
});
