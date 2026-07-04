<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::select('id', 'name', 'sku', 'barcode', 'stock', 'min_stock', 'is_active')
            ->orderBy('name')
            ->paginate(20);

        return response()->json($products);
    }

    public function show(string $id): JsonResponse
    {
        $product   = Product::findOrFail($id);
        $movements = StockMovement::where('product_id', $id)
            ->latest('created_at')
            ->limit(50)
            ->get();

        return response()->json(['product' => $product, 'movements' => $movements]);
    }

    public function adjust(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer',
            'type'       => 'required|in:in,out,adjustment',
            'note'       => 'nullable|string',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $before  = $product->stock;

        if ($data['type'] === 'out') {
            $product->decrement('stock', abs($data['quantity']));
        } else {
            $product->increment('stock', abs($data['quantity']));
        }

        $movement = StockMovement::create([
            'product_id'   => $product->id,
            'type'         => $data['type'],
            'quantity'     => abs($data['quantity']),
            'stock_before' => $before,
            'stock_after'  => $product->fresh()->stock,
            'note'         => $data['note'] ?? null,
        ]);

        return response()->json($movement, 201);
    }
}
