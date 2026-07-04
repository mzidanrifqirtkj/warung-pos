<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int         $id
 * @property string      $name       E.g. pcs, kg, dus, lusin
 * @property string|null $symbol
 * @property float       $base_value Conversion factor to base unit
 */
final class Unit extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'symbol', 'base_value'];

    protected $casts = ['base_value' => 'float'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
