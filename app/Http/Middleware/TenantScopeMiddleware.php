<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

final class TenantScopeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = tenancy()->tenant;

        if ($tenant !== null) {
            $schema = 'tenant_' . $tenant->getTenantKey();
            DB::connection('tenant')->statement('SET search_path TO ?', [$schema, 'public']);
        }

        return $next($request);
    }
}
