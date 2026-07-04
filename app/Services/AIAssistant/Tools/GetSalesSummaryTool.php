<?php

declare(strict_types=1);

namespace App\Services\AIAssistant\Tools;

use App\Models\Sale;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

final class GetSalesSummaryTool extends BaseTool
{
    public function name(): string
    {
        return 'get_sales_summary';
    }

    public function description(): string
    {
        return 'Get sales summary for a date range: total revenue, number of transactions, average order value.';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => [
                'start_date' => ['type' => 'string', 'description' => 'Start date (Y-m-d)'],
                'end_date'   => ['type' => 'string', 'description' => 'End date (Y-m-d)'],
            ],
            'required' => ['start_date', 'end_date'],
        ];
    }

    public function execute(Tenant $tenant, array $arguments): array
    {
        $start = $arguments['start_date'];
        $end   = $arguments['end_date'];

        $result = DB::table('sales')
            ->whereBetween('created_at', [$start . ' 00:00:00', $end . ' 23:59:59'])
            ->where('status', 'paid')
            ->selectRaw('COUNT(*) as transactions, SUM(total) as revenue, AVG(total) as avg_order_value')
            ->first();

        return [
            'start_date'      => $start,
            'end_date'        => $end,
            'transactions'    => (int) ($result->transactions ?? 0),
            'revenue'         => round((float) ($result->revenue ?? 0), 2),
            'avg_order_value' => round((float) ($result->avg_order_value ?? 0), 2),
        ];
    }
}
