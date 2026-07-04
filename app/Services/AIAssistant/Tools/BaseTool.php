<?php

declare(strict_types=1);

namespace App\Services\AIAssistant\Tools;

use App\Models\Tenant;

abstract class BaseTool
{
    /** Tool name used in function-calling API. */
    abstract public function name(): string;

    /** Tool description for the LLM. */
    abstract public function description(): string;

    /** JSON Schema for input parameters. */
    abstract public function inputSchema(): array;

    /**
     * Execute the tool and return a serialisable result.
     *
     * @param  array<string, mixed> $arguments
     * @return array<string, mixed>
     */
    abstract public function execute(Tenant $tenant, array $arguments): array;

    /** Build the Anthropic-compatible tool definition. */
    public function definition(): array
    {
        return [
            'name'         => $this->name(),
            'description'  => $this->description(),
            'input_schema' => $this->inputSchema(),
        ];
    }
}
