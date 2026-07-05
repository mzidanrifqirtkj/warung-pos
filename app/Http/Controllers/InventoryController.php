<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Inventory\AdjustStockAction;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        return Inertia::render('Inventory/Show', [
            'product' => Product::with('stockMovements')->findOrFail($id),
        ]);
    }

    public function adjust(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'type'       => 'required|string|in:in,out,adjustment,opname',
            'quantity'   => 'required|integer|min:1',
            'note'       => 'nullable|string|max:500',
        ]);

        $result = (new AdjustStockAction())->execute($data + ['user_id' => $request->user()?->id]);

        return redirect()->route('inventory.index')
            ->with('success', $result['message'] ?? 'Stock adjusted.');
    }

    public function movements(): Response
    {
        return Inertia::render('Inventory/Movements', [
            'movements' => StockMovement::with('product', 'user')
                ->latest()
                ->paginate(30),
        ]);
    }
}
