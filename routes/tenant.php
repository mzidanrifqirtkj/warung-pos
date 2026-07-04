<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
| Scoped to authenticated tenants. Resolved via X-Tenant-ID header
| or subdomain (see config/tenancy.php).
*/

Route::middleware(['auth', 'tenant.scope'])->group(function () {

    Route::get('/dashboard', fn() => inertia('Dashboard'))->name('dashboard');

    // Products
    Route::resource('products', \App\Http\Controllers\ProductController::class);
    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
    Route::resource('units', \App\Http\Controllers\UnitController::class);

    // Inventory
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', [\App\Http\Controllers\InventoryController::class, 'index'])->name('index');
        Route::post('adjustment', [\App\Http\Controllers\InventoryController::class, 'adjust'])->name('adjustment');
        Route::get('movements', [\App\Http\Controllers\InventoryController::class, 'movements'])->name('movements');
    });

    // Warehouses
    Route::resource('warehouses', \App\Http\Controllers\WarehouseController::class);

    // Sales / POS
    Route::prefix('pos')->name('pos.')->group(function () {
        Route::get('/', [\App\Http\Controllers\PosController::class, 'index'])->name('index');
        Route::post('checkout', [\App\Http\Controllers\PosController::class, 'checkout'])->name('checkout');
        Route::get('receipt/{sale}', [\App\Http\Controllers\PosController::class, 'receipt'])->name('receipt');
    });
    Route::resource('sales', \App\Http\Controllers\SaleController::class)->only(['index', 'show']);

    // Customers
    Route::resource('customers', \App\Http\Controllers\CustomerController::class);

    // Suppliers & Purchase Orders
    Route::resource('suppliers', \App\Http\Controllers\SupplierController::class);
    Route::resource('purchase-orders', \App\Http\Controllers\PurchaseOrderController::class);

    // Reports
    Route::prefix('reports')->name('reports.')->middleware('permission:reports:read')->group(function () {
        Route::get('sales', [\App\Http\Controllers\ReportController::class, 'sales'])->name('sales');
        Route::get('inventory', [\App\Http\Controllers\ReportController::class, 'inventory'])->name('inventory');
    });

    // AI Assistant
    Route::prefix('ai')->name('ai.')->group(function () {
        Route::post('chat', [\App\Http\Controllers\AIAssistantController::class, 'chat'])->name('chat');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->middleware('permission:settings:manage')->group(function () {
        Route::get('/', [\App\Http\Controllers\SettingsController::class, 'index'])->name('index');
        Route::put('/', [\App\Http\Controllers\SettingsController::class, 'update'])->name('update');
    });
});
