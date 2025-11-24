<?php
use Illuminate\Support\Facades\Route;
use Webkul\Inventory\Http\Controllers\InventoryController;
use Webkul\Inventory\Http\Controllers\StockMovementController;

Route::group([
    'middleware' => ['web', 'user'],
    'prefix'     => 'admin/inventory',
    'as'         => 'admin.inventory.',
], function () {
    
    // Main inventory listing
    Route::get('/', [InventoryController::class, 'index'])->name('index');
    
    // View single product inventory
    Route::get('/{id}', [InventoryController::class, 'show'])->name('show');
    
    // Initial stock entry (for products without inventory record)
    Route::get('/create/{productId}', [InventoryController::class, 'create'])->name('create');
    Route::post('/store', [InventoryController::class, 'store'])->name('store');
    
    // Edit inventory settings (reorder levels, cost, etc.)
    Route::get('/edit/{id}', [InventoryController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [InventoryController::class, 'update'])->name('update');
    
    // Stock adjustments
    Route::get('/adjust/{id}', [InventoryController::class, 'adjustForm'])->name('adjust');
    Route::post('/adjust/{id}', [InventoryController::class, 'adjust'])->name('adjust.store');
    
    // Stock movements history
    Route::get('/movements/{id}', [StockMovementController::class, 'index'])->name('movements');
    
    // Low stock report
    Route::get('/reports/low-stock', [InventoryController::class, 'lowStockReport'])->name('reports.low-stock');
});
