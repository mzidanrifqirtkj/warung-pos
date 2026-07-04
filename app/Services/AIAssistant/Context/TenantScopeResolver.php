<?php

declare(strict_types=1);

namespace App\Services\AIAssistant\Context;

use App\Models\Tenant;

final class TenantScopeResolver
{
    public function __construct(private readonly Tenant $tenant) {}

    public function today(): string
    {
        return now()->toDateString();
    }

    public function tenantId(): string
    {
        return (string) $this->tenant->getTenantKey();
    }

    public function tier(): string
    {
        return $this->tenant->tier();
    }
}
