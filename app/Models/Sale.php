<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int         $id
 * @property int         $user_id      Cashier
 * @property string      $invoice_no
 * @property string      $status       pending|paid|cancelled|refunded
 * @property string      $payment_method cash|transfer|qris|credit
 * @property float       $subtotal
 * @property float       $discount
 * @property float       $tax
 * @property float       $total
 * @property float       $paid
 * @property float       $change
 * @property string|null $note
 */
final class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'customer_id', 'invoice_no', 'status',
        'payment_method', 'subtotal', 'discount', 'tax',
        'total', 'paid', 'change', 'note',
    ];

    protected $casts = [
        'subtotal' => 'float',
        'discount' => 'float',
        'tax'      => 'float',
        'total'    => 'float',
        'paid'     => 'float',
        'change'   => 'float',
    ];

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
