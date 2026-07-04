<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Customer::paginate(20));
    }

    public function create(): JsonResponse
    {
        return response()->json(['message' => 'Use POST /customers to create']);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|unique:customers',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        return response()->json(Customer::create($data), 201);
    }

    public function show(string $id): JsonResponse
    {
        return response()->json(Customer::findOrFail($id));
    }

    public function edit(string $id): JsonResponse
    {
        return response()->json(Customer::findOrFail($id));
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $customer = Customer::findOrFail($id);
        $customer->update($request->validate([
            'name'    => 'sometimes|string|max:255',
            'email'   => 'nullable|email|unique:customers,email,' . $id,
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]));

        return response()->json($customer);
    }

    public function destroy(string $id): JsonResponse
    {
        Customer::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
