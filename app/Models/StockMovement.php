<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int         $id
 * @property int         $product_id
 * @property int|null    $warehouse_id
 * @property int|null    $user_id
 * @property string      $type         in|out|adjustment|opname
 * @property int         $quantity
 * @property int         $stock_before
 * @property int         $stock_after
 * @property string|null $reference     E.g. "sale:123" or "po:45"
 * @property string|null $note
 */
final class StockMovement extends Model
{
    use HasFactory;

    public const UPDATED_AT = null; // append-only log

    protected $fillable = [
        'product_id', 'warehouse_id', 'user_id', 'type',
        'quantity', 'stock_before', 'stock_after', 'reference', 'note',
    ];

    protected $casts = [
        'quantity'     => 'integer',
        'stock_before' => 'integer',
        'stock_after'  => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
