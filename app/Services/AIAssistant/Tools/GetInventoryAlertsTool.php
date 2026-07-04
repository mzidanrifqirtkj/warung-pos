<?php

declare(strict_types=1);

namespace App\Services\AIAssistant\Tools;

use App\Models\Product;
use App\Models\Tenant;

final class GetInventoryAlertsTool extends BaseTool
{
    public function name(): string
    {
        return 'get_inventory_alerts';
    }

    public function description(): string
    {
        return 'Get products with stock at or below minimum threshold (low-stock alerts).';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => [
                'limit' => ['type' => 'integer', 'description' => 'Max items to return', 'default' => 20],
            ],
        ];
    }

    public function execute(Tenant $tenant, array $arguments): array
    {
        $limit = (int) ($arguments['limit'] ?? 20);

        $products = Product::query()
            ->whereColumn('stock', '<=', 'min_stock')
            ->where('is_active', true)
            ->orderBy('stock')
            ->limit($limit)
            ->get(['id', 'name', 'sku', 'stock', 'min_stock']);

        return [
            'alerts' => $products->map(fn($p) => [
                'id'        => $p->id,
                'name'      => $p->name,
                'sku'       => $p->sku,
                'stock'     => $p->stock,
                'min_stock' => $p->min_stock,
            ])->toArray(),
        ];
    }
}
