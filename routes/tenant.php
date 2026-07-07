<?php

declare(strict_types=1);

use App\Http\Controllers\AIAssistantController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
| Scoped to authenticated tenants. Resolved via X-Tenant-ID header
| or subdomain (see config/tenancy.php).
*/

Route::middleware(['auth', 'tenant.scope'])->group(function () {

    Route::get('/dashboard', fn () => inertia('Dashboard'))->name('dashboard');

    // Products
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('units', UnitController::class);

    // Inventory
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])->name('index');
        Route::post('adjustment', [InventoryController::class, 'adjust'])->name('adjustment');
        Route::get('movements', [InventoryController::class, 'movements'])->name('movements');
    });

    // Warehouses
    Route::resource('warehouses', WarehouseController::class);

    // Sales / POS
    Route::prefix('pos')->name('pos.')->group(function () {
        Route::get('/', [PosController::class, 'index'])->name('index');
        Route::post('checkout', [PosController::class, 'checkout'])->name('checkout');
        Route::get('receipt/{sale}', [PosController::class, 'receipt'])->name('receipt');
    });
    Route::resource('sales', SaleController::class)->only(['index', 'show']);

    // Customers
    Route::resource('customers', CustomerController::class);

    // Suppliers & Purchase Orders
    Route::resource('suppliers', SupplierController::class);
    Route::resource('purchase-orders', PurchaseOrderController::class);

    // Reports
    Route::prefix('reports')->name('reports.')->middleware('permission:reports:read')->group(function () {
        Route::get('sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('inventory', [ReportController::class, 'inventory'])->name('inventory');
    });

    // AI Assistant
    Route::prefix('ai')->name('ai.')->group(function () {
        Route::post('chat', [AIAssistantController::class, 'chat'])->name('chat');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->middleware('permission:settings:manage')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::put('/', [SettingsController::class, 'update'])->name('update');
    });
});
