<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Exceptions\DomainException;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

final class DeleteProductAction
{
    public function execute(int $productId): array
    {
        $product = Product::findOrFail($productId);

        if ($product->saleItems()->exists()) {
            throw new DomainException('Cannot delete product that has sales history.');
        }

        $product->delete();

        Log::info('Product soft-deleted', ['product_id' => $productId]);

        return ['success' => true, 'data' => null, 'message' => 'Product deleted'];
    }
}
