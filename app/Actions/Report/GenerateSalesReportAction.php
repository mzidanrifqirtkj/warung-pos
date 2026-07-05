<?php

declare(strict_types=1);

namespace App\Actions\Report;

use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class GenerateSalesReportAction
{
    public function execute(array $data): array
    {
        $from = Carbon::parse($data['from'])->startOfDay();
        $to   = Carbon::parse($data['to'])->endOfDay();

        $summary = Sale::whereBetween('created_at', [$from, $to])
            ->where('status', '!=', 'cancelled')
            ->selectRaw('
                COUNT(*) as total_transactions,
                SUM(subtotal) as total_subtotal,
                SUM(discount) as total_discount,
                SUM(tax) as total_tax,
                SUM(total) as total_revenue,
                AVG(total) as avg_order_value
            ')
            ->first();

        $topProducts = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereBetween('sales.created_at', [$from, $to])
            ->where('sales.status', '!=', 'cancelled')
            ->groupBy('sale_items.product_id', 'products.name', 'products.sku')
            ->selectRaw('
                sale_items.product_id,
                products.name as product_name,
                products.sku,
                SUM(sale_items.quantity) as total_qty,
                SUM(sale_items.subtotal) as total_revenue
            ')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        $byPaymentMethod = Sale::whereBetween('created_at', [$from, $to])
            ->where('status', '!=', 'cancelled')
            ->groupBy('payment_method')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total) as revenue')
            ->get();

        $result = [
            'period'             => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'summary'            => $summary,
            'top_products'       => $topProducts,
            'by_payment_method'  => $byPaymentMethod,
        ];

        Log::info('Sales report generated', ['from' => $from, 'to' => $to]);

        return ['success' => true, 'data' => $result, 'message' => 'Report generated'];
    }
}
