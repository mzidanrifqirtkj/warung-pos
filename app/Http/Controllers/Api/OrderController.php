<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Sale\CancelSaleAction;
use App\Actions\Sale\CreateSaleAction;
use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class OrderController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Sale::with('items', 'customer')->paginate(20));
    }

    public function store(Request $request, CreateSaleAction $action): JsonResponse
    {
        $data = $request->validate([
            'user_id'        => 'required|integer',
            'customer_id'    => 'nullable|integer|exists:customers,id',
            'payment_method' => 'nullable|string|in:cash,transfer,qris,credit',
            'discount'       => 'nullable|numeric|min:0',
            'tax'            => 'nullable|numeric|min:0',
            'paid'           => 'nullable|numeric|min:0',
            'note'           => 'nullable|string',
            'items'          => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount'   => 'nullable|numeric|min:0',
        ]);

        return response()->json($action->execute($data), 201);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(Sale::with('items.product')->findOrFail($id));
    }

    public function cancel(int $id, CancelSaleAction $action): JsonResponse
    {
        return response()->json($action->execute($id));
    }
}
