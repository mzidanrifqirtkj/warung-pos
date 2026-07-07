<?php

use App\Http\Controllers\Api\AIAssistantController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:sanctum'])->group(function () {
    // Products
    Route::apiResource('products', ProductController::class);
    Route::get('products/barcode/{barcode}', [ProductController::class, 'findByBarcode'])
        ->name('api.products.barcode');

    // Orders
    Route::apiResource('orders', OrderController::class)->only(['index', 'store', 'show']);

    // Inventory
    Route::get('inventory', [InventoryController::class, 'index'])->name('api.inventory.index');
    Route::post('inventory/adjustment', [InventoryController::class, 'adjust'])->name('api.inventory.adjust');

    // AI Assistant
    Route::post('ai/chat', [AIAssistantController::class, 'chat'])->name('api.ai.chat');
});
