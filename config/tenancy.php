<?php

use App\Models\Tenant;
use Stancl\Tenancy\Bootstrappers\CacheTenancyBootstrapper;
use Stancl\Tenancy\Bootstrappers\DatabaseTenancyBootstrapper;
use Stancl\Tenancy\Bootstrappers\QueueTenancyBootstrapper;
use Stancl\Tenancy\Database\Models\Domain;
use Stancl\Tenancy\Database\TenantDatabaseManagers\PostgreSQLSchemaManager;
use Stancl\Tenancy\Features\UniversalRoutes;
use Stancl\Tenancy\UUIDGenerator;

return [
    'tenant_model' => Tenant::class,
    'id_generator' => UUIDGenerator::class,

    'domain_model' => Domain::class,

    'central_domains' => [
        env('CENTRAL_DOMAIN', 'app.toko-pos.test'),
    ],

    'bootstrappers' => [
        DatabaseTenancyBootstrapper::class,
        CacheTenancyBootstrapper::class,
        QueueTenancyBootstrapper::class,
    ],

    'database' => [
        'central_connection' => env('DB_CONNECTION', 'pgsql'),
        'template_tenant_connection' => null,
        'tenant_connection_name' => 'tenant',
        // Use PostgreSQL schemas: tenant_{uuid}
        'managers' => [
            'pgsql' => PostgreSQLSchemaManager::class,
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
        UniversalRoutes::class,
    ],

    'identified_using_domain' => false,
    'identified_using_path' => false,
    'identified_using_request_data' => [
        'header' => 'X-Tenant-ID',
        'cookie' => null,
        'query_parameter' => null,
    ],
];
