<?php

declare(strict_types=1);

namespace App\Models;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

/**
 * @property string      $id
 * @property string      $name
 * @property array       $data
 * @property string|null $email
 */
final class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    public static function getCustomColumns(): array
    {
        return ['id', 'name', 'email', 'data'];
    }

    protected $casts = [
        'data' => 'array',
    ];

    public function settings(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TenantSetting::class, 'tenant_id');
    }

    public function tier(): string
    {
        return $this->data['tier'] ?? 'warung';
    }
}
