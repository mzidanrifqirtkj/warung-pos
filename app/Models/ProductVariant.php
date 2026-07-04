<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int         $id
 * @property int         $product_id
 * @property string      $name       E.g. "Red - L"
 * @property string|null $sku
 * @property string|null $barcode
 * @property float       $price_modifier
 * @property int         $stock
 * @property array|null  $attributes  E.g. {"color":"Red","size":"L"}
 */
final class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'name', 'sku', 'barcode',
        'price_modifier', 'stock', 'attributes',
    ];

    protected $casts = [
        'price_modifier' => 'float',
        'stock'          => 'integer',
        'attributes'     => 'array',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
