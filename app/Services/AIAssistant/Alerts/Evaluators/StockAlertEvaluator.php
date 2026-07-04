<?php

declare(strict_types=1);

namespace App\Services\AIAssistant\Alerts\Evaluators;

use App\Models\Product;
use App\Models\Tenant;

final class StockAlertEvaluator
{
    /**
     * @return list<array{type: string, product_id: int, product_name: string, stock: int, min_stock: int}>
     */
    public function evaluate(Tenant $tenant): array
    {
        return Product::query()
            ->whereColumn('stock', '<=', 'min_stock')
            ->where('is_active', true)
            ->get(['id', 'name', 'stock', 'min_stock'])
            ->map(fn($p) => [
                'type'         => 'low_stock',
                'product_id'   => $p->id,
                'product_name' => $p->name,
                'stock'        => $p->stock,
                'min_stock'    => $p->min_stock,
            ])
            ->toArray();
    }
}
