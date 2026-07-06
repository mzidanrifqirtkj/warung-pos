<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(): Response
    {
        $products = Product::with('category')->paginate(20);
        return Inertia::render('Products/Index', ['products' => $products]);
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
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

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, string $id): \Illuminate\Http\RedirectResponse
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

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(string $id): \Illuminate\Http\RedirectResponse
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
