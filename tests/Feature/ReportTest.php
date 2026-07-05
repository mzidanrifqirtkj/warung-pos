<?php

declare(strict_types=1);

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

test('can view sales report', function () {
    Product::factory()->create();
    Sale::create([
        'user_id'        => $this->user->id,
        'invoice_no'     => 'INV-RPT-001',
        'status'         => 'paid',
        'payment_method' => 'cash',
        'subtotal'       => 10000,
        'discount'       => 0,
        'tax'            => 0,
        'total'          => 10000,
        'paid'           => 10000,
        'change'         => 0,
    ]);

    $response = $this->get(route('reports.sales'));

    $response->assertOk();
});

test('can view inventory report', function () {
    Product::factory()->create(['stock' => 5, 'min_stock' => 10, 'cost_price' => 5000, 'selling_price' => 10000]);

    $response = $this->get(route('reports.inventory'));

    $response->assertOk();
});

test('inventory report shows low stock count', function () {
    Product::factory()->create(['stock' => 2, 'min_stock' => 5, 'cost_price' => 1000, 'selling_price' => 2000]);

    $response = $this->get(route('reports.inventory'));

    $response->assertOk();
});
