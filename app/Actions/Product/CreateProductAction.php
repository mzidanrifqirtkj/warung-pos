<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CreateProductAction
{
    public function execute(array $data): Product
    {
        return DB::transaction(function () use ($data): Product {
            $product = Product::create([
                'name'        => $data['name'],
                'sku'         => $data['sku'],
                'barcode'     => $data['barcode'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'unit'        => $data['unit'] ?? 'pcs',
                'price'       => $data['price'],
                'cost'        => $data['cost'] ?? 0,
                'stock'       => $data['stock'] ?? 0,
                'min_stock'   => $data['min_stock'] ?? 0,
                'description' => $data['description'] ?? null,
                'variants'    => $data['variants'] ?? null,
                'is_active'   => $data['is_active'] ?? true,
            ]);

            return $product;
        });
    }
}
