<?php

declare(strict_types=1);

namespace App\Services\AIAssistant\CostTracker;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class TokenUsageLogger
{
    public function log(string $tenantId, array $usage): void
    {
        if (empty($usage)) {
            return;
        }

        Log::channel('daily')->info('AI token usage', [
            'tenant_id'    => $tenantId,
            'input_tokens' => $usage['input_tokens'] ?? 0,
            'output_tokens' => $usage['output_tokens'] ?? 0,
        ]);

        // Persist to DB for billing (best-effort, non-blocking)
        try {
            DB::table('ai_token_logs')->insert([
                'tenant_id'     => $tenantId,
                'input_tokens'  => $usage['input_tokens'] ?? 0,
                'output_tokens' => $usage['output_tokens'] ?? 0,
                'created_at'    => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Failed to persist token log', ['error' => $e->getMessage()]);
        }
    }
}
