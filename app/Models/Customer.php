<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int         $id
 * @property string      $name
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $address
 * @property float       $debt_balance
 */
final class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'phone', 'email', 'address', 'debt_balance'];

    protected $casts = ['debt_balance' => 'float'];

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
