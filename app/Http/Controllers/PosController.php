<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'products' => Product::where('is_active', true)->get(['id', 'name', 'sku', 'barcode', 'selling_price', 'stock']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_id'    => 'nullable|exists:customers,id',
            'payment_method' => 'required|in:cash,transfer,qris,credit',
            'paid'           => 'required|numeric|min:0',
            'items'          => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'note'           => 'nullable|string',
        ]);

        $sale = DB::transaction(function () use ($data) {
            $subtotal = collect($data['items'])->sum(fn ($i) => $i['quantity'] * $i['unit_price']);
            $total    = $subtotal;

            $sale = Sale::create([
                'customer_id'    => $data['customer_id'] ?? null,
                'user_id'        => auth()->id() ?? 1,
                'invoice_no'     => 'INV-' . now()->format('YmdHis'),
                'status'         => 'paid',
                'payment_method' => $data['payment_method'],
                'subtotal'       => $subtotal,
                'discount'       => 0,
                'tax'            => 0,
                'total'          => $total,
                'paid'           => $data['paid'],
                'change'         => $data['paid'] - $total,
                'note'           => $data['note'] ?? null,
            ]);

            // Batch-load all products to avoid N+1 per item
            $productIds = collect($data['items'])->pluck('product_id');
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($data['items'] as $item) {
                $product = $products->get($item['product_id']);
                if (! $product) {
                    throw new \App\Exceptions\DomainException("Product {$item['product_id']} not found");
                }

                SaleItem::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal'   => $item['quantity'] * $item['unit_price'],
                ]);

                $before  = $product->stock;
                $product->decrement('stock', $item['quantity']);

                StockMovement::create([
                    'product_id'   => $product->id,
                    'type'         => 'out',
                    'quantity'     => $item['quantity'],
                    'stock_before' => $before,
                    'stock_after'  => $before - $item['quantity'],
                    'reference'    => 'sale:' . $sale->id,
                ]);
            }

            return $sale;
        });

        return response()->json($sale->load('items'), 201);
    }
}
