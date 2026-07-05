<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class InventoryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Inventory/Index', [
            'products' => Product::select(['id', 'name', 'sku', 'stock', 'min_stock'])
                ->orderBy('stock')
                ->paginate(30),
        ]);
    }

    public function show(string $id): Response
    {
        return Inertia::render('Inventory/Index', [
            'product' => Product::with('stockMovements')->findOrFail($id),
        ]);
    }
}
