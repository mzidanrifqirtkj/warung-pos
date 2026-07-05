<?php

declare(strict_types=1);

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

test('can list inventory', function () {
    Product::factory(3)->create();

    $response = $this->get(route('inventory.index'));

    $response->assertOk();
});

test('can show product inventory', function () {
    $product = Product::factory()->create();

    $response = $this->get(route('inventory.show', $product->id));

    $response->assertOk();
});

test('can adjust stock in', function () {
    $product = Product::factory()->create(['stock' => 10]);

    $response = $this->post(route('inventory.adjust'), [
        'product_id' => $product->id,
        'type'       => 'in',
        'quantity'   => 5,
    ]);

    $response->assertRedirect(route('inventory.index'));
    expect($product->fresh()->stock)->toBe(15);
    expect(StockMovement::where('product_id', $product->id)->exists())->toBeTrue();
});

test('adjust stock validates required fields', function () {
    $response = $this->post(route('inventory.adjust'), []);

    $response->assertSessionHasErrors(['product_id', 'type', 'quantity']);
});

test('can list stock movements via controller directly', function () {
    $product = Product::factory()->create();
    StockMovement::create([
        'product_id'   => $product->id,
        'type'         => 'adjustment',
        'quantity'     => 5,
        'stock_before' => 0,
        'stock_after'  => 5,
    ]);

    $response = $this->get(route('inventory.index'));

    $response->assertOk();
});
