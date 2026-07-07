<?php

declare(strict_types=1);

namespace App\Services\AIAssistant;

use App\Models\Tenant;
use App\Services\AIAssistant\Context\SystemPromptBuilder;
use App\Services\AIAssistant\Tools\BaseTool;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

final class AIAssistantService
{
    /** Redis TTL for chat context (seconds). */
    private const CONTEXT_TTL = 600;

    public function __construct(
        private readonly LLMGateway $gateway,
        private readonly SystemPromptBuilder $promptBuilder,
        private readonly TokenUsageLogger $tokenLogger,
        /** @var BaseTool[] */
        private readonly array $tools = [],
    ) {}

    /**
     * Send a user message and return the assistant reply.
     *
     * @param  array<string, mixed>  $messages  Prior conversation turns
     * @return array{reply: string, usage: array<string, int>}
     */
    public function chat(Tenant $tenant, string $userMessage, string $sessionId): array
    {
        $cacheKey = "ai:ctx:{$tenant->id}:{$sessionId}";

        /** @var list<array{role: string, content: string}> $history */
        $history = Cache::get($cacheKey, []);

        $history[] = ['role' => 'user', 'content' => $userMessage];

        $systemPrompt = $this->promptBuilder->build($tenant);
        $toolDefs = array_map(fn (BaseTool $t) => $t->definition(), $this->tools);

        $response = $this->gateway->chat(
            systemPrompt: $systemPrompt,
            messages: $history,
            tools: $toolDefs,
        );

        // Handle tool calls (function calling loop)
        while ($response['stop_reason'] === 'tool_use') {
            $toolResult = $this->dispatchToolCall($tenant, $response['tool_call']);
            $history[] = ['role' => 'assistant', 'content' => $response['content']];
            $history[] = ['role' => 'tool', 'content' => $toolResult, 'tool_call_id' => $response['tool_call']['id']];

            $response = $this->gateway->chat(
                systemPrompt: $systemPrompt,
                messages: $history,
                tools: $toolDefs,
            );
        }

        $reply = $response['content'];
        $history[] = ['role' => 'assistant', 'content' => $reply];

        Cache::put($cacheKey, $history, self::CONTEXT_TTL);

        $this->tokenLogger->log($tenant->id, $response['usage'] ?? []);

        Log::info('AI chat', ['tenant' => $tenant->id, 'session' => $sessionId, 'usage' => $response['usage'] ?? []]);

        return ['reply' => $reply, 'usage' => $response['usage'] ?? []];
    }

    /** @return string JSON result */
    private function dispatchToolCall(Tenant $tenant, array $call): string
    {
        foreach ($this->tools as $tool) {
            if ($tool->name() === $call['name']) {
                return json_encode($tool->execute($tenant, $call['arguments']), JSON_THROW_ON_ERROR);
            }
        }

        return json_encode(['error' => "Unknown tool: {$call['name']}"], JSON_THROW_ON_ERROR);
    }
}
