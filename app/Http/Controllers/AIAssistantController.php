<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIAssistantController extends Controller
{
    private const GATEWAY_URL = 'http://127.0.0.1:20128/v1/chat/completions';

    public function chat(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message'  => 'required|string|max:2000',
            'messages' => 'nullable|array',
        ]);

        $messages = $data['messages'] ?? [];
        $messages[] = ['role' => 'user', 'content' => $data['message']];

        $response = Http::timeout(30)
            ->post(self::GATEWAY_URL, [
                'model'    => 'claude-sonnet-4-6',
                'messages' => $messages,
                'max_tokens' => 1024,
            ]);

        if ($response->failed()) {
            return response()->json(['error' => 'AI gateway unavailable', 'status' => $response->status()], 502);
        }

        $body = $response->json();

        return response()->json([
            'reply'    => $body['choices'][0]['message']['content'] ?? '',
            'messages' => array_merge($messages, [['role' => 'assistant', 'content' => $body['choices'][0]['message']['content'] ?? '']]),
        ]);
    }
}
