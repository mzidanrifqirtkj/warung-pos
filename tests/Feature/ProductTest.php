<?php

declare(strict_types=1);

use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

test('can list products', function () {
    Product::factory(3)->create();

    $response = $this->get(route('products.index'));

    $response->assertOk();
});

test('can create product', function () {
    $response = $this->post(route('products.store'), [
        'name' => 'Test Product',
        'sku' => 'TST-001',
        'selling_price' => 15000,
        'cost_price' => 10000,
        'stock' => 100,
        'min_stock' => 5,
    ]);

    $response->assertRedirect(route('products.index'));
    expect(Product::where('sku', 'TST-001')->exists())->toBeTrue();
});

test('product requires name', function () {
    $response = $this->post(route('products.store'), [
        'selling_price' => 15000,
    ]);

    $response->assertSessionHasErrors('name');
});

test('product requires unique sku', function () {
    Product::factory()->create(['sku' => 'DUP-001']);

    $response = $this->post(route('products.store'), [
        'name' => 'Dupe Product',
        'sku' => 'DUP-001',
        'selling_price' => 10000,
    ]);

    $response->assertSessionHasErrors('sku');
});

test('can update product', function () {
    $product = Product::factory()->create();

    $response = $this->put(route('products.update', $product->id), [
        'name' => 'Updated Name',
        'selling_price' => 20000,
    ]);

    $response->assertRedirect(route('products.index'));
    expect($product->fresh()->name)->toBe('Updated Name');
});

test('can delete product', function () {
    $product = Product::factory()->create();

    $response = $this->delete(route('products.destroy', $product->id));

    $response->assertRedirect(route('products.index'));
    expect(Product::find($product->id))->toBeNull();
});
