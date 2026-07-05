<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class CreateProductAction
{
    public function execute(array $data): array
    {
        $product = DB::transaction(function () use ($data): Product {
            $sku = $data['sku'] ?? $this->generateSku($data['name']);

            $product = Product::create([
                'name'          => $data['name'],
                'sku'           => $sku,
                'barcode'       => $data['barcode'] ?? null,
                'description'   => $data['description'] ?? null,
                'cost_price'    => $data['cost_price'] ?? 0,
                'selling_price' => $data['selling_price'],
                'stock'         => $data['stock'] ?? 0,
                'min_stock'     => $data['min_stock'] ?? 0,
                'variants'      => $data['variants'] ?? null,
                'image'         => $data['image'] ?? null,
                'is_active'     => $data['is_active'] ?? true,
            ]);

            Log::info('Product created', ['product_id' => $product->id, 'sku' => $product->sku]);

            return $product;
        });

        return ['success' => true, 'data' => $product, 'message' => 'Product created'];
    }

    private function generateSku(string $name): string
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $name), 0, 3));
        $prefix = str_pad($prefix, 3, 'X');
        $suffix = strtoupper(substr(uniqid(), -5));

        return "{$prefix}-{$suffix}";
    }
}
