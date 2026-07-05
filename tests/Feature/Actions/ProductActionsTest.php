<?php

declare(strict_types=1);

use App\Actions\Product\CreateProductAction;
use App\Actions\Product\DeleteProductAction;
use App\Actions\Product\UpdateProductAction;
use App\Exceptions\DomainException;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

// --- CreateProductAction ---

test('creates product with provided sku', function () {
    $action = new CreateProductAction();
    $result = $action->execute([
        'name'          => 'Widget',
        'sku'           => 'WGT-001',
        'selling_price' => 10000,
        'cost_price'    => 5000,
        'stock'         => 50,
    ]);

    expect($result['success'])->toBeTrue();
    expect($result['data']->sku)->toBe('WGT-001');
    expect(Product::where('sku', 'WGT-001')->exists())->toBeTrue();
});

test('creates product with auto-generated sku when not provided', function () {
    $action = new CreateProductAction();
    $result = $action->execute([
        'name'          => 'Auto SKU Product',
        'selling_price' => 5000,
    ]);

    expect($result['success'])->toBeTrue();
    expect($result['data']->sku)->not->toBeNull();
});

// --- UpdateProductAction ---

test('updates product fields', function () {
    $product = Product::factory()->create(['selling_price' => 10000]);
    $action  = new UpdateProductAction();

    $result = $action->execute($product->id, ['selling_price' => 20000]);

    expect($result['success'])->toBeTrue();
    expect($result['data']->selling_price)->toBe(20000.0);
});

test('update creates stock movement when stock changes', function () {
    $product = Product::factory()->create(['stock' => 10]);
    $action  = new UpdateProductAction();

    $action->execute($product->id, ['stock' => 20, 'user_id' => $this->user->id]);

    expect($product->fresh()->stock)->toBe(20);
    expect(\App\Models\StockMovement::where('product_id', $product->id)->exists())->toBeTrue();
});

// --- DeleteProductAction ---

test('soft-deletes product with no sales', function () {
    $product = Product::factory()->create();
    $action  = new DeleteProductAction();

    $result = $action->execute($product->id);

    expect($result['success'])->toBeTrue();
    expect(Product::withTrashed()->find($product->id)->trashed())->toBeTrue();
});

test('throws DomainException when deleting product with sales', function () {
    $product = Product::factory()->create();

    $sale = Sale::create([
        'user_id'        => $this->user->id,
        'invoice_no'     => 'INV-TEST-001',
        'status'         => 'paid',
        'payment_method' => 'cash',
        'subtotal'       => 10000,
        'discount'       => 0,
        'tax'            => 0,
        'total'          => 10000,
        'paid'           => 10000,
        'change'         => 0,
    ]);

    SaleItem::create([
        'sale_id'    => $sale->id,
        'product_id' => $product->id,
        'quantity'   => 1,
        'unit_price' => 10000,
        'discount'   => 0,
        'subtotal'   => 10000,
    ]);

    $action = new DeleteProductAction();

    expect(fn () => $action->execute($product->id))->toThrow(DomainException::class);
});
