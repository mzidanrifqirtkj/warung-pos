<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'sku', 'barcode', 'description',
        'cost_price', 'selling_price',
        'stock', 'min_stock', 'variants', 'is_active', 'image',
        'category_id',
    ];

    protected $casts = [
        'cost_price'    => 'float',
        'selling_price' => 'float',
        'stock'         => 'integer',
        'min_stock'     => 'integer',
        'variants'      => 'array',
        'is_active'     => 'boolean',
    ];

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
