<?php

declare(strict_types=1);

namespace App\Actions\Sale;

use App\Exceptions\DomainException;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class CreateSaleAction
{
    public function execute(array $data): array
    {
        $sale = DB::transaction(function () use ($data): Sale {
            $items = $data['items'] ?? [];

            if (empty($items)) {
                throw new DomainException('Sale must have at least one item.');
            }

            // Validate stock for all items first (fail fast, no partial writes)
            $products = [];
            foreach ($items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                if ($product->stock < $item['quantity']) {
                    throw new DomainException(
                        "Insufficient stock for product [{$product->name}]: available {$product->stock}, requested {$item['quantity']}."
                    );
                }
                $products[$product->id] = $product;
            }

            $subtotal = 0.0;
            foreach ($items as $item) {
                $lineDiscount = $item['discount'] ?? 0.0;
                $subtotal += ($item['unit_price'] * $item['quantity']) - $lineDiscount;
            }

            $discount = $data['discount'] ?? 0.0;
            $tax      = $data['tax'] ?? 0.0;
            $total    = $subtotal - $discount + $tax;

            $sale = Sale::create([
                'user_id'        => $data['user_id'],
                'invoice_no'     => $this->generateInvoiceNo(),
                'status'         => 'paid',
                'payment_method' => $data['payment_method'] ?? 'cash',
                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'tax'            => $tax,
                'total'          => $total,
                'paid'           => $data['paid'] ?? $total,
                'change'         => ($data['paid'] ?? $total) - $total,
                'note'           => $data['note'] ?? null,
            ]);

            foreach ($items as $item) {
                $product      = $products[$item['product_id']];
                $lineDiscount = $item['discount'] ?? 0.0;
                $lineSubtotal = ($item['unit_price'] * $item['quantity']) - $lineDiscount;

                SaleItem::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $product->id,
                    'quantity'   => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount'   => $lineDiscount,
                    'subtotal'   => $lineSubtotal,
                ]);

                $stockBefore = $product->stock;
                $stockAfter  = $stockBefore - $item['quantity'];

                $product->decrement('stock', $item['quantity']);

                StockMovement::create([
                    'product_id'   => $product->id,
                    'warehouse_id' => $data['warehouse_id'] ?? null,
                    'user_id'      => $data['user_id'],
                    'type'         => 'out',
                    'quantity'     => $item['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after'  => $stockAfter,
                    'reference'    => "sale:{$sale->id}",
                    'note'         => "Sale invoice {$sale->invoice_no}",
                ]);
            }

            Log::info('Sale created', ['sale_id' => $sale->id, 'invoice' => $sale->invoice_no, 'total' => $total]);

            return $sale->load('items');
        });

        return ['success' => true, 'data' => $sale, 'message' => 'Sale created'];
    }

    private function generateInvoiceNo(): string
    {
        $date = now()->format('Ymd');
        $last = Sale::whereDate('created_at', today())->count() + 1;

        return "INV-{$date}-" . str_pad((string) $last, 4, '0', STR_PAD_LEFT);
    }
}
