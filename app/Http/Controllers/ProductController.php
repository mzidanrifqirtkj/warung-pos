<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Product::paginate(20));
    }

    public function create(): JsonResponse
    {
        return response()->json(['message' => 'Use POST /products to create']);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'sku'           => 'required|string|unique:products',
            'selling_price' => 'required|numeric|min:0',
            'cost_price'    => 'nullable|numeric|min:0',
            'stock'         => 'nullable|integer|min:0',
            'min_stock'     => 'nullable|integer|min:0',
            'is_active'     => 'nullable|boolean',
        ]);

        return response()->json(Product::create($data), 201);
    }

    public function show(string $id): JsonResponse
    {
        return response()->json(Product::findOrFail($id));
    }

    public function edit(string $id): JsonResponse
    {
        return response()->json(Product::findOrFail($id));
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->update($request->validate([
            'name'          => 'sometimes|string|max:255',
            'sku'           => 'sometimes|string|unique:products,sku,' . $id,
            'selling_price' => 'sometimes|numeric|min:0',
            'cost_price'    => 'nullable|numeric|min:0',
            'stock'         => 'nullable|integer|min:0',
            'min_stock'     => 'nullable|integer|min:0',
            'is_active'     => 'nullable|boolean',
        ]));

        return response()->json($product);
    }

    public function destroy(string $id): JsonResponse
    {
        Product::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
