<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/', App\Http\Controllers\DashboardController::class)->name('dashboard');

// Products API
Route::resource('products', \App\Http\Controllers\ProductController::class);

// POS
Route::prefix('pos')->name('pos.')->group(function () {
    Route::get('/', [\App\Http\Controllers\PosController::class, 'index'])->name('index');
    Route::post('/orders', [\App\Http\Controllers\PosController::class, 'store'])->name('orders.store');
});

// Inventory
Route::resource('inventory', \App\Http\Controllers\InventoryController::class)->only(['index', 'show']);
Route::post('inventory/adjustment', [\App\Http\Controllers\InventoryController::class, 'adjust'])->name('inventory.adjust');

// Reports
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/sales', [\App\Http\Controllers\ReportController::class, 'sales'])->name('sales');
    Route::get('/inventory', [\App\Http\Controllers\ReportController::class, 'inventory'])->name('inventory');
});

// Customers
Route::resource('customers', \App\Http\Controllers\CustomerController::class);

// AI Assistant
Route::post('/ai/chat', [\App\Http\Controllers\AIAssistantController::class, 'chat'])->name('ai.chat');

require __DIR__.'/auth.php';
