<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int         $id
 * @property int         $category_id
 * @property int|null    $unit_id
 * @property string      $name
 * @property string|null $sku
 * @property string|null $barcode
 * @property string|null $description
 * @property float       $cost_price
 * @property float       $selling_price
 * @property int         $stock
 * @property int         $min_stock
 * @property array|null  $variants
 * @property bool        $is_active
 */
final class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'unit_id', 'name', 'sku', 'barcode',
        'description', 'cost_price', 'selling_price',
        'stock', 'min_stock', 'variants', 'is_active', 'image',
    ];

    protected $casts = [
        'cost_price'    => 'float',
        'selling_price' => 'float',
        'stock'         => 'integer',
        'min_stock'     => 'integer',
        'variants'      => 'array',
        'is_active'     => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function productVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }
}
