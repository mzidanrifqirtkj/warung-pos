<?php

declare(strict_types=1);

namespace App\Services\AIAssistant\Recommendations;

use App\Models\Tenant;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Market-basket analysis: products frequently bought together.
 * Uses simple co-occurrence counting over sale_items.
 */
final class ProductAffinityEngine
{
    private const CACHE_TTL = 3600; // 1 hour

    /**
     * @return list<array{product_id: int, name: string, affinity_score: int}>
     */
    public function recommend(Tenant $tenant, int $productId, int $limit = 5): array
    {
        $key = "affinity:{$tenant->id}:{$productId}:{$limit}";

        return Cache::remember($key, self::CACHE_TTL, function () use ($productId, $limit): array {
            $results = DB::table('sale_items as a')
                ->join('sale_items as b', function ($join) use ($productId) {
                    $join->on('a.sale_id', '=', 'b.sale_id')
                         ->where('b.product_id', '!=', $productId);
                })
                ->join('products', 'products.id', '=', 'a.product_id')
                ->where('b.product_id', $productId)
                ->groupBy('a.product_id', 'products.name')
                ->selectRaw('a.product_id, products.name, COUNT(*) as affinity_score')
                ->orderByDesc('affinity_score')
                ->limit($limit)
                ->get();

            return $results->map(fn($r) => [
                'product_id'     => $r->product_id,
                'name'           => $r->name,
                'affinity_score' => (int) $r->affinity_score,
            ])->toArray();
        });
    }
}
