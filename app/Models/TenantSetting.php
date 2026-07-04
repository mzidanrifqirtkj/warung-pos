<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Stores per-tenant feature flag overrides and settings.
 *
 * @property int         $id
 * @property string      $tenant_id
 * @property string      $key
 * @property mixed       $value
 * @property string|null $description
 */
final class TenantSetting extends Model
{
    protected $table = 'tenant_settings';

    protected $fillable = ['tenant_id', 'key', 'value', 'description'];

    protected $casts = [
        'value' => 'boolean',
    ];
}
