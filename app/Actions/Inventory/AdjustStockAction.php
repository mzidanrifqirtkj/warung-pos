<?php

declare(strict_types=1);

namespace App\Actions\Inventory;

use App\Exceptions\DomainException;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class AdjustStockAction
{
    public function execute(array $data): array
    {
        $movement = DB::transaction(function () use ($data): StockMovement {
            $product     = Product::lockForUpdate()->findOrFail($data['product_id']);
            $adjustment  = (int) $data['quantity'];
            $type        = $data['type'] ?? 'adjustment'; // in|out|adjustment|opname

            $stockBefore = $product->stock;
            $stockAfter  = match ($type) {
                'in'        => $stockBefore + $adjustment,
                'out'       => $stockBefore - $adjustment,
                'opname'    => $adjustment,
                default     => $stockBefore + $adjustment,
            };

            if ($stockAfter < 0) {
                throw new DomainException(
                    "Adjustment would result in negative stock (before: {$stockBefore}, delta: {$adjustment})."
                );
            }

            $product->update(['stock' => $stockAfter]);

            $movement = StockMovement::create([
                'product_id'   => $product->id,
                'warehouse_id' => $data['warehouse_id'] ?? null,
                'user_id'      => $data['user_id'] ?? null,
                'type'         => $type,
                'quantity'     => abs($adjustment),
                'stock_before' => $stockBefore,
                'stock_after'  => $stockAfter,
                'reference'    => $data['reference'] ?? null,
                'note'         => $data['note'] ?? null,
            ]);

            Log::info('Stock adjusted', [
                'product_id'   => $product->id,
                'stock_before' => $stockBefore,
                'stock_after'  => $stockAfter,
                'type'         => $type,
            ]);

            return $movement;
        });

        return ['success' => true, 'data' => $movement, 'message' => 'Stock adjusted'];
    }
}
