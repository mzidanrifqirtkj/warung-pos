<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:sanctum'])->group(function () {
    // Products
    Route::apiResource('products', \App\Http\Controllers\Api\ProductController::class);
    Route::get('products/barcode/{barcode}', [\App\Http\Controllers\Api\ProductController::class, 'findByBarcode'])
        ->name('api.products.barcode');

    // Orders
    Route::apiResource('orders', \App\Http\Controllers\Api\OrderController::class)->only(['index', 'store', 'show']);

    // Inventory
    Route::get('inventory', [\App\Http\Controllers\Api\InventoryController::class, 'index'])->name('api.inventory.index');
    Route::post('inventory/adjustment', [\App\Http\Controllers\Api\InventoryController::class, 'adjust'])->name('api.inventory.adjust');

    // AI Assistant
    Route::post('ai/chat', [\App\Http\Controllers\Api\AIAssistantController::class, 'chat'])->name('api.ai.chat');
});
