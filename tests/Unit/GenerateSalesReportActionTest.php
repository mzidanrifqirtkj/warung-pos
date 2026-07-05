<?php

declare(strict_types=1);

use App\Actions\Report\GenerateSalesReportAction;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('generates sales report with data', function () {
    $product = Product::factory()->create(['selling_price' => 10000, 'cost_price' => 5000]);
    $sale = Sale::create([
        'user_id'        => $this->user->id,
        'invoice_no'     => 'INV-RPTGEN-001',
        'status'         => 'paid',
        'payment_method' => 'cash',
        'subtotal'       => 20000,
        'discount'       => 0,
        'tax'            => 0,
        'total'          => 20000,
        'paid'           => 20000,
        'change'         => 0,
    ]);
    SaleItem::create([
        'sale_id'    => $sale->id,
        'product_id' => $product->id,
        'quantity'   => 2,
        'unit_price' => 10000,
        'discount'   => 0,
        'subtotal'   => 20000,
    ]);

    $result = (new GenerateSalesReportAction())->execute([
        'from' => now()->subDay()->toDateString(),
        'to'   => now()->addDay()->toDateString(),
    ]);

    expect($result['success'])->toBeTrue();
    expect($result['data']['summary']->total_transactions)->toBe(1);
    expect((float) $result['data']['summary']->total_revenue)->toBe(20000.0);
    expect($result['data']['top_products'])->toHaveCount(1);
    expect($result['data']['by_payment_method'])->toHaveCount(1);
});

test('generates empty report when no sales', function () {
    $result = (new GenerateSalesReportAction())->execute([
        'from' => now()->subYear()->toDateString(),
        'to'   => now()->subYear()->subDay()->toDateString(),
    ]);

    expect($result['success'])->toBeTrue();
    expect((int) $result['data']['summary']->total_transactions)->toBe(0);
    expect($result['data']['top_products'])->toBeEmpty();
});
