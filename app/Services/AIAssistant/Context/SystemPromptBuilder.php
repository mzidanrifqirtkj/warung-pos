<?php

declare(strict_types=1);

namespace App\Services\AIAssistant\Context;

use App\Models\Tenant;

final class SystemPromptBuilder
{
    public function build(Tenant $tenant): string
    {
        $resolver = new TenantScopeResolver($tenant);

        return <<<PROMPT
        You are an AI assistant for {$tenant->name}, a point-of-sale system built on Toko POS.
        Today's date: {$resolver->today()}.
        Tenant tier: {$tenant->tier()}.
        Currency: IDR (Indonesian Rupiah). Format numbers with dot separators (1.000.000).
        Language: respond in Bahasa Indonesia unless user writes in English.

        You have access to tools to query sales, inventory, and reports.
        Always use tools to retrieve real data before answering data questions.
        Be concise, professional, and helpful. Avoid hallucinating numbers.
        PROMPT;
    }
}
