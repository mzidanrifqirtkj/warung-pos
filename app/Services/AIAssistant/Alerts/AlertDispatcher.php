<?php

declare(strict_types=1);

namespace App\Services\AIAssistant\Alerts;

use App\Models\Tenant;
use App\Services\AIAssistant\Alerts\Evaluators\StockAlertEvaluator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

final class AlertDispatcher
{
    public function __construct(
        private readonly StockAlertEvaluator $stockEvaluator,
    ) {}

    /** Run all evaluators for a tenant and dispatch resulting alerts. */
    public function dispatchForTenant(Tenant $tenant): void
    {
        $alerts = $this->stockEvaluator->evaluate($tenant);

        foreach ($alerts as $alert) {
            Log::info('Alert dispatched', ['tenant' => $tenant->id, 'alert' => $alert]);
            // ponytail: notification channel (email/Slack) — add when NotificationService exists
        }
    }

    /** Called by scheduler for all tenants. */
    public function dispatchAll(): void
    {
        Tenant::all()->each(fn (Tenant $t) => $this->dispatchForTenant($t));
    }
}
