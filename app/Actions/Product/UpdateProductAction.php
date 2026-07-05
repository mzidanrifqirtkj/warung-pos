<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Exceptions\DomainException;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class UpdateProductAction
{
    public function execute(int $productId, array $data): array
    {
        $product = DB::transaction(function () use ($productId, $data): Product {
            $product = Product::findOrFail($productId);

            $oldStock = $product->stock;
            $newStock = $data['stock'] ?? $oldStock;

            $product->update(array_filter([
                'name'          => $data['name'] ?? null,
                'sku'           => $data['sku'] ?? null,
                'barcode'       => $data['barcode'] ?? null,
                'description'   => $data['description'] ?? null,
                'cost_price'    => $data['cost_price'] ?? null,
                'selling_price' => $data['selling_price'] ?? null,
                'stock'         => $newStock,
                'min_stock'     => $data['min_stock'] ?? null,
                'variants'      => $data['variants'] ?? null,
                'image'         => $data['image'] ?? null,
                'is_active'     => $data['is_active'] ?? null,
            ], fn ($v) => $v !== null));

            if (isset($data['stock']) && $data['stock'] !== $oldStock) {
                $delta = $data['stock'] - $oldStock;
                StockMovement::create([
                    'product_id'   => $product->id,
                    'warehouse_id' => $data['warehouse_id'] ?? null,
                    'user_id'      => $data['user_id'] ?? null,
                    'type'         => 'adjustment',
                    'quantity'     => abs($delta),
                    'stock_before' => $oldStock,
                    'stock_after'  => $data['stock'],
                    'reference'    => "update:{$product->id}",
                    'note'         => $data['note'] ?? 'Stock updated via product edit',
                ]);
            }

            Log::info('Product updated', ['product_id' => $product->id]);

            return $product->fresh();
        });

        return ['success' => true, 'data' => $product, 'message' => 'Product updated'];
    }
}
