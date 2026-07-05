<?php

declare(strict_types=1);

use App\Actions\Sale\CancelSaleAction;
use App\Actions\Sale\CreateSaleAction;
use App\Exceptions\DomainException;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

// --- CreateSaleAction ---

test('creates sale and decrements stock', function () {
    $product = Product::factory()->create(['selling_price' => 10000, 'stock' => 20]);

    $action = new CreateSaleAction();
    $result = $action->execute([
        'user_id'        => $this->user->id,
        'payment_method' => 'cash',
        'paid'           => 20000,
        'items'          => [
            ['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 10000],
        ],
    ]);

    expect($result['success'])->toBeTrue();
    expect($product->fresh()->stock)->toBe(18);
    expect(StockMovement::where('reference', "sale:{$result['data']->id}")->exists())->toBeTrue();
});

test('throws when stock insufficient', function () {
    $product = Product::factory()->create(['stock' => 1]);

    expect(fn () => (new CreateSaleAction())->execute([
        'user_id' => $this->user->id,
        'items'   => [
            ['product_id' => $product->id, 'quantity' => 5, 'unit_price' => 1000],
        ],
    ]))->toThrow(DomainException::class, 'Insufficient stock');
});

test('throws when items list is empty', function () {
    expect(fn () => (new CreateSaleAction())->execute([
        'user_id' => $this->user->id,
        'items'   => [],
    ]))->toThrow(DomainException::class);
});

test('creates sale with correct totals', function () {
    $product = Product::factory()->create(['stock' => 50]);

    $result = (new CreateSaleAction())->execute([
        'user_id'        => $this->user->id,
        'discount'       => 1000,
        'tax'            => 500,
        'paid'           => 20500,
        'items'          => [
            ['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 10000, 'discount' => 0],
        ],
    ]);

    $sale = $result['data'];
    expect((float) $sale->subtotal)->toBe(20000.0);
    expect((float) $sale->discount)->toBe(1000.0);
    expect((float) $sale->total)->toBe(19500.0);
    expect((float) $sale->change)->toBe(1000.0);
});

// --- CancelSaleAction ---

test('cancels sale and restores stock', function () {
    $product = Product::factory()->create(['stock' => 10]);

    $sale = Sale::create([
        'user_id'        => $this->user->id,
        'invoice_no'     => 'INV-CANCEL-001',
        'status'         => 'paid',
        'payment_method' => 'cash',
        'subtotal'       => 15000,
        'discount'       => 0,
        'tax'            => 0,
        'total'          => 15000,
        'paid'           => 15000,
        'change'         => 0,
    ]);

    SaleItem::create([
        'sale_id'    => $sale->id,
        'product_id' => $product->id,
        'quantity'   => 3,
        'unit_price' => 5000,
        'discount'   => 0,
        'subtotal'   => 15000,
    ]);

    $result = (new CancelSaleAction())->execute($sale->id);

    expect($result['success'])->toBeTrue();
    expect($sale->fresh()->status)->toBe('cancelled');
    expect($product->fresh()->stock)->toBe(13);
});

test('throws when cancelling already-cancelled sale', function () {
    $sale = Sale::create([
        'user_id'        => $this->user->id,
        'invoice_no'     => 'INV-CANCEL-002',
        'status'         => 'cancelled',
        'payment_method' => 'cash',
        'subtotal'       => 0,
        'discount'       => 0,
        'tax'            => 0,
        'total'          => 0,
        'paid'           => 0,
        'change'         => 0,
    ]);

    expect(fn () => (new CancelSaleAction())->execute($sale->id))
        ->toThrow(DomainException::class, 'already cancelled');
});
