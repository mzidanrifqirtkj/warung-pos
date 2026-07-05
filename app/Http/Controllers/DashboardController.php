<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use App\Models\Sale;
use App\Models\Product;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $today = now()->startOfDay();
        $month = now()->startOfMonth();

        $todaySales = Sale::where('created_at', '>=', $today);
        $monthSales = Sale::where('created_at', '>=', $month);

        return Inertia::render('Dashboard', [
            'stats' => [
                'today_revenue'  => (float) (clone $todaySales)->sum('total'),
                'today_count'    => (clone $todaySales)->count(),
                'month_revenue'  => (float) (clone $monthSales)->sum('total'),
                'total_products' => Product::count(),
                'low_stock_count' => Product::whereColumn('stock', '<=', 'min_stock')->count(),
            ],
            'recentSales' => Sale::latest()->take(5)->get(['id', 'invoice_no', 'total', 'status']),
            'lowStock'    => Product::whereColumn('stock', '<=', 'min_stock')
                ->orderBy('stock')->take(10)->get(['id', 'name', 'stock']),
        ]);
    }
}
