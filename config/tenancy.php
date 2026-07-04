<?php

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

return [
    'tenant_model' => \App\Models\Tenant::class,
    'id_generator' => Stancl\Tenancy\UUIDGenerator::class,

    'domain_model' => Stancl\Tenancy\Database\Models\Domain::class,

    'central_domains' => [
        env('CENTRAL_DOMAIN', 'app.toko-pos.test'),
    ],

    'bootstrappers' => [
        Stancl\Tenancy\Bootstrappers\DatabaseTenancyBootstrapper::class,
        Stancl\Tenancy\Bootstrappers\CacheTenancyBootstrapper::class,
        Stancl\Tenancy\Bootstrappers\QueueTenancyBootstrapper::class,
    ],

    'database' => [
        'central_connection' => env('DB_CONNECTION', 'pgsql'),
        'template_tenant_connection' => null,
        'tenant_connection_name' => 'tenant',
        // Use PostgreSQL schemas: tenant_{uuid}
        'managers' => [
            'pgsql' => Stancl\Tenancy\Database\TenantDatabaseManagers\PostgreSQLSchemaManager::class,
        ],
    ],

    'cache' => [
        'tag_base' => 'tenant',
    ],

    'queue_passthru_relations' => [
        'tenants',
    ],

    'migration_parameters' => [
        '--force' => true,
        '--path' => database_path('migrations/tenant'),
        '--realpath' => true,
    ],

    'seeder_parameters' => [
        '--class' => 'DatabaseSeeder',
    ],

    'features' => [
        // Stancl\Tenancy\Features\UserImpersonation::class,
        // Stancl\Tenancy\Features\TelescopeTags::class,
        Stancl\Tenancy\Features\UniversalRoutes::class,
    ],

    'identified_using_domain' => false,
    'identified_using_path' => false,
    'identified_using_request_data' => [
        'header' => 'X-Tenant-ID',
        'cookie' => null,
        'query_parameter' => null,
    ],
];
