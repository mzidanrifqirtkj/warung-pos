<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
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
}
