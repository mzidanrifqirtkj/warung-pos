<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function sales(Request $request): JsonResponse
    {
        $from = $request->query('from', now()->startOfMonth()->toDateString());
        $to   = $request->query('to',   now()->toDateString());

        $summary = Sale::whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->selectRaw('COUNT(*) as total_transactions, SUM(total) as total_revenue, SUM(paid) as total_paid, payment_method')
            ->groupBy('payment_method')
            ->get();

        $daily = Sale::whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as transactions, SUM(total) as revenue')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        return response()->json(['from' => $from, 'to' => $to, 'summary' => $summary, 'daily' => $daily]);
    }

    public function inventory(Request $request): JsonResponse
    {
        $lowStock = Product::where('is_active', true)
            ->whereColumn('stock', '<=', 'min_stock')
            ->get(['id', 'name', 'sku', 'stock', 'min_stock']);

        $totalValue = Product::where('is_active', true)
            ->selectRaw('SUM(stock * cost_price) as cost_value, SUM(stock * selling_price) as sell_value')
            ->first();

        return response()->json([
            'low_stock'         => $lowStock,
            'total_cost_value'  => $totalValue->cost_value ?? 0,
            'total_sell_value'  => $totalValue->sell_value ?? 0,
        ]);
    }
}
