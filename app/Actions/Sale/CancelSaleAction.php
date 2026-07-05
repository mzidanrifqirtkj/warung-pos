<?php

declare(strict_types=1);

namespace App\Actions\Sale;

use App\Exceptions\DomainException;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class CancelSaleAction
{
    public function execute(int $saleId): array
    {
        $sale = DB::transaction(function () use ($saleId): Sale {
            $sale = Sale::with('items.product')->findOrFail($saleId);

            if ($sale->status === 'cancelled') {
                throw new DomainException('Sale is already cancelled.');
            }

            if ($sale->status === 'refunded') {
                throw new DomainException('Cannot cancel a refunded sale.');
            }

            $sale->update(['status' => 'cancelled']);

            foreach ($sale->items as $item) {
                $product = $item->product;
                if (! $product) {
                    continue;
                }

                $stockBefore = $product->stock;
                $product->increment('stock', $item->quantity);

                StockMovement::create([
                    'product_id'   => $product->id,
                    'warehouse_id' => null,
                    'user_id'      => $sale->user_id,
                    'type'         => 'in',
                    'quantity'     => $item->quantity,
                    'stock_before' => $stockBefore,
                    'stock_after'  => $stockBefore + $item->quantity,
                    'reference'    => "cancel:{$sale->id}",
                    'note'         => "Stock returned: cancel sale {$sale->invoice_no}",
                ]);
            }

            Log::info('Sale cancelled', ['sale_id' => $saleId]);

            return $sale->fresh();
        });

        return ['success' => true, 'data' => $sale, 'message' => 'Sale cancelled and stock restored'];
    }
}
