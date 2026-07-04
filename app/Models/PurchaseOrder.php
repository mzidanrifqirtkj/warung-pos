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
 * @property int         $supplier_id
 * @property int         $user_id
 * @property string      $po_number
 * @property string      $status      draft|ordered|partial|received|cancelled
 * @property float       $total
 * @property string|null $expected_at
 * @property string|null $received_at
 * @property string|null $note
 */
final class PurchaseOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'supplier_id', 'user_id', 'po_number', 'status',
        'total', 'expected_at', 'received_at', 'note',
    ];

    protected $casts = [
        'total'       => 'float',
        'expected_at' => 'date',
        'received_at' => 'date',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
}
