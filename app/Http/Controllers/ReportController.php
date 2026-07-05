<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function sales(): Response
    {
        $start = request('from', now()->startOfMonth()->toDateString());
        $end   = request('to', now()->toDateString());

        return Inertia::render('Reports/Sales', [
            'sales' => Sale::whereBetween('created_at', [$start, $end . ' 23:59:59'])
                ->with('items.product', 'customer')
                ->latest()
                ->paginate(30)
                ->appends(request()->only(['from', 'to'])),
            'summary' => [
                'total'        => (float) Sale::whereBetween('created_at', [$start, $end . ' 23:59:59'])->sum('total'),
                'count'        => Sale::whereBetween('created_at', [$start, $end . ' 23:59:59'])->count(),
                'total_profit' => 0, // TODO: calculate from cost_price
            ],
            'filters' => ['from' => $start, 'to' => $end],
        ]);
    }

    public function inventory(): Response
    {
        return Inertia::render('Reports/Inventory', [
            'products' => Product::select(['id', 'name', 'sku', 'stock', 'min_stock', 'selling_price', 'cost_price'])
                ->orderBy('stock')
                ->paginate(30),
            'summary' => [
                'total_products' => Product::count(),
                'low_stock'      => Product::whereColumn('stock', '<=', 'min_stock')->count(),
                'out_of_stock'   => Product::where('stock', 0)->count(),
                'total_value'    => Product::selectRaw('SUM(stock * cost_price) as value')->value('value') ?? 0,
            ],
        ]);
    }
}
