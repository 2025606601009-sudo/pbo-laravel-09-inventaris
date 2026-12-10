<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // Barang dapat dilihat semua pengguna yang sudah login.
    Route::get('items', [ItemController::class, 'index'])->name('items.index');
    Route::get('items/{item}', [ItemController::class, 'show'])
        ->whereNumber('item')
        ->name('items.show');

    // Semua pengguna boleh mencatat transaksi stok.
    Route::get('movements', [StockMovementController::class, 'index'])->name('movements.index');
    Route::get('movements/create', [StockMovementController::class, 'create'])->name('movements.create');
    Route::post('movements', [StockMovementController::class, 'store'])->name('movements.store');

    // Laporan dapat diakses semua pengguna.
    Route::get('reports/stock', [ReportController::class, 'stock'])->name('reports.stock');
    Route::get('reports/movements', [ReportController::class, 'movements'])->name('reports.movements');

    // Aksi pengelolaan master data hanya untuk admin.
    Route::middleware('admin')->group(function () {
        Route::resource('items', ItemController::class)->except(['index', 'show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('suppliers', SupplierController::class)->except(['show']);
        Route::resource('locations', LocationController::class)->except(['show']);
    });
});

require __DIR__.'/settings.php';
