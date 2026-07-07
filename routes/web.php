<?php

declare(strict_types=1);

use App\Http\Controllers\AIAssistantController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

// Products API
Route::resource('products', ProductController::class);

// POS
Route::prefix('pos')->name('pos.')->group(function () {
    Route::get('/', [PosController::class, 'index'])->name('index');
    Route::post('/orders', [PosController::class, 'store'])->name('orders.store');
});

// Inventory
Route::resource('inventory', InventoryController::class)->only(['index', 'show']);
Route::post('inventory/adjustment', [InventoryController::class, 'adjust'])->name('inventory.adjust');

// Reports
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
    Route::get('/inventory', [ReportController::class, 'inventory'])->name('inventory');
});

// Customers
Route::resource('customers', CustomerController::class);

// AI Assistant
Route::post('/ai/chat', [AIAssistantController::class, 'chat'])->name('ai.chat');

require __DIR__.'/auth.php';
