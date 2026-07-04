<?php

declare(strict_types=1);

namespace App\Services\AIAssistant\Tools;

use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

final class GetTopProductsTool extends BaseTool
{
    public function name(): string
    {
        return 'get_top_products';
    }

    public function description(): string
    {
        return 'Get the best-selling products by quantity or revenue within a date range.';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => [
                'start_date' => ['type' => 'string', 'description' => 'Start date (Y-m-d)'],
                'end_date'   => ['type' => 'string', 'description' => 'End date (Y-m-d)'],
                'limit'      => ['type' => 'integer', 'description' => 'Number of products to return', 'default' => 10],
                'order_by'   => ['type' => 'string', 'enum' => ['quantity', 'revenue'], 'default' => 'revenue'],
            ],
            'required' => ['start_date', 'end_date'],
        ];
    }

    public function execute(Tenant $tenant, array $arguments): array
    {
        $limit   = (int) ($arguments['limit'] ?? 10);
        $orderBy = $arguments['order_by'] ?? 'revenue';

        $rows = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->whereBetween('sales.created_at', [
                $arguments['start_date'] . ' 00:00:00',
                $arguments['end_date'] . ' 23:59:59',
            ])
            ->where('sales.status', 'paid')
            ->groupBy('products.id', 'products.name')
            ->selectRaw('products.id, products.name, SUM(sale_items.quantity) as quantity, SUM(sale_items.subtotal) as revenue')
            ->orderByDesc($orderBy)
            ->limit($limit)
            ->get();

        return [
            'products' => $rows->map(fn($r) => [
                'id'       => $r->id,
                'name'     => $r->name,
                'quantity' => (int) $r->quantity,
                'revenue'  => round((float) $r->revenue, 2),
            ])->toArray(),
        ];
    }
}
