<?php

declare(strict_types=1);

use App\Actions\Inventory\AdjustStockAction;
use App\Exceptions\DomainException;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('adjusts stock in (increment)', function () {
    $product = Product::factory()->create(['stock' => 10]);
    $action  = new AdjustStockAction();

    $result = $action->execute([
        'product_id' => $product->id,
        'quantity'   => 5,
        'type'       => 'in',
        'user_id'    => $this->user->id,
        'note'       => 'Restock',
    ]);

    expect($result['success'])->toBeTrue();
    expect($product->fresh()->stock)->toBe(15);
    expect((int) $result['data']->stock_before)->toBe(10);
    expect((int) $result['data']->stock_after)->toBe(15);
});

test('adjusts stock out (decrement)', function () {
    $product = Product::factory()->create(['stock' => 10]);
    $action  = new AdjustStockAction();

    $action->execute([
        'product_id' => $product->id,
        'quantity'   => 4,
        'type'       => 'out',
        'user_id'    => $this->user->id,
    ]);

    expect($product->fresh()->stock)->toBe(6);
});

test('opname sets stock to exact value', function () {
    $product = Product::factory()->create(['stock' => 50]);
    $action  = new AdjustStockAction();

    $action->execute([
        'product_id' => $product->id,
        'quantity'   => 30,
        'type'       => 'opname',
    ]);

    expect($product->fresh()->stock)->toBe(30);
});

test('throws when adjustment results in negative stock', function () {
    $product = Product::factory()->create(['stock' => 3]);
    $action  = new AdjustStockAction();

    expect(fn () => $action->execute([
        'product_id' => $product->id,
        'quantity'   => 10,
        'type'       => 'out',
    ]))->toThrow(DomainException::class, 'negative stock');
});

test('creates stock movement record', function () {
    $product = Product::factory()->create(['stock' => 20]);
    $action  = new AdjustStockAction();

    $action->execute([
        'product_id' => $product->id,
        'quantity'   => 5,
        'type'       => 'adjustment',
        'reference'  => 'manual:test',
        'note'       => 'Manual test adjustment',
    ]);

    expect(StockMovement::where('product_id', $product->id)->where('reference', 'manual:test')->exists())->toBeTrue();
});
