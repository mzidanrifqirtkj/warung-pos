<?php

declare(strict_types=1);

namespace App\Services\AIAssistant;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

final class LLMGateway
{
    private const LOCAL_URL  = 'http://127.0.0.1:20128/v1';
    private const FALLBACK_URL = 'https://api.anthropic.com/v1';
    private const MODEL      = 'claude-sonnet-4-6';
    private const TIMEOUT    = 60;

    public function __construct(
        private readonly ?string $apiKey = null,
    ) {}

    /**
     * @param  list<array{role: string, content: string}> $messages
     * @param  list<array<string, mixed>>                  $tools
     * @return array{content: string, stop_reason: string, tool_call: array|null, usage: array}
     */
    public function chat(string $systemPrompt, array $messages, array $tools = []): array
    {
        $payload = [
            'model'      => self::MODEL,
            'max_tokens' => 4096,
            'system'     => $systemPrompt,
            'messages'   => $messages,
        ];

        if (!empty($tools)) {
            $payload['tools'] = $tools;
        }

        try {
            $response = $this->client(self::LOCAL_URL)->post('/messages', $payload);
        } catch (\Throwable) {
            // Fallback to direct Anthropic API
            $response = $this->client(self::FALLBACK_URL, direct: true)->post('/messages', $payload);
        }

        if ($response->failed()) {
            throw new RuntimeException('LLM gateway error: ' . $response->body());
        }

        $data = $response->json();

        $toolCall  = null;
        $textContent = '';

        foreach ($data['content'] ?? [] as $block) {
            if ($block['type'] === 'text') {
                $textContent = $block['text'];
            } elseif ($block['type'] === 'tool_use') {
                $toolCall = [
                    'id'        => $block['id'],
                    'name'      => $block['name'],
                    'arguments' => $block['input'],
                ];
            }
        }

        return [
            'content'     => $textContent,
            'stop_reason' => $data['stop_reason'] ?? 'end_turn',
            'tool_call'   => $toolCall,
            'usage'       => $data['usage'] ?? [],
        ];
    }

    private function client(string $baseUrl, bool $direct = false): PendingRequest
    {
        $request = Http::baseUrl($baseUrl)->timeout(self::TIMEOUT);

        if ($direct && $this->apiKey) {
            $request = $request->withHeaders([
                'x-api-key'         => $this->apiKey,
                'anthropic-version' => '2023-06-01',
            ]);
        }

        return $request->acceptJson()->asJson();
    }
}
