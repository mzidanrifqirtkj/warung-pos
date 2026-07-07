<?php

declare(strict_types=1);

namespace App\Services\FeatureFlags;

use App\Services\FeatureFlags\FeatureFlagEnum;
use App\Models\TenantSetting;
use Illuminate\Support\Facades\Cache;

final class FeatureFlagService
{
    private const CACHE_TTL = 300; // 5 min

    public function isEnabled(FeatureFlagEnum $flag, int|string $tenantId): bool
    {
        $key = "feature:{$tenantId}:{$flag->value}";

        return Cache::remember($key, self::CACHE_TTL, function () use ($flag, $tenantId): bool {
            $setting = TenantSetting::where('tenant_id', $tenantId)
                ->where('key', $flag->value)
                ->first();

            if ($setting !== null) {
                return (bool) $setting->value;
            }

            // Fall back to tier defaults from config
            $tenant = \App\Models\Tenant::find($tenantId);
            $tier = $tenant?->data['tier'] ?? 'warung';

            return (bool) config("features.tiers.{$tier}.{$flag->value}", false);
        });
    }

    public function set(FeatureFlagEnum $flag, int|string $tenantId, bool $enabled): void
    {
        TenantSetting::updateOrCreate(
            ['tenant_id' => $tenantId, 'key' => $flag->value],
            ['value' => $enabled]
        );

        Cache::forget("feature:{$tenantId}:{$flag->value}");
    }

    /** Flush all feature caches for a tenant. */
    public function flushTenant(int|string $tenantId): void
    {
        foreach (FeatureFlagEnum::cases() as $flag) {
            Cache::forget("feature:{$tenantId}:{$flag->value}");
        }
    }
}
