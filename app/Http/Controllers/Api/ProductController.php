<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Product\CreateProductAction;
use App\Actions\Product\DeleteProductAction;
use App\Actions\Product\UpdateProductAction;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Product::with('category')->paginate(20));
    }

    public function store(Request $request, CreateProductAction $action): JsonResponse
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'sku'           => 'nullable|string|unique:products',
            'barcode'       => 'nullable|string|unique:products',
            'description'   => 'nullable|string',
            'selling_price' => 'required|numeric|min:0',
            'cost_price'    => 'nullable|numeric|min:0',
            'stock'         => 'nullable|integer|min:0',
            'min_stock'     => 'nullable|integer|min:0',
            'is_active'     => 'nullable|boolean',
            'variants'      => 'nullable|array',
        ]);

        return response()->json($action->execute($data), 201);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(Product::findOrFail($id));
    }

    public function update(Request $request, int $id, UpdateProductAction $action): JsonResponse
    {
        $data = $request->validate([
            'name'          => 'sometimes|string|max:255',
            'sku'           => "sometimes|string|unique:products,sku,{$id}",
            'barcode'       => "sometimes|nullable|string|unique:products,barcode,{$id}",
            'description'   => 'sometimes|nullable|string',
            'selling_price' => 'sometimes|numeric|min:0',
            'cost_price'    => 'sometimes|nullable|numeric|min:0',
            'stock'         => 'sometimes|integer|min:0',
            'min_stock'     => 'sometimes|integer|min:0',
            'is_active'     => 'sometimes|boolean',
            'variants'      => 'sometimes|nullable|array',
        ]);

        return response()->json($action->execute($id, $data));
    }

    public function destroy(int $id, DeleteProductAction $action): JsonResponse
    {
        return response()->json($action->execute($id));
    }
}
