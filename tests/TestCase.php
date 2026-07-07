<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        // Run central migrations fresh
        Artisan::call('migrate:fresh', [
            '--path' => ['database/migrations'],
            '--force' => true,
        ]);

        // Run tenant migrations
        Artisan::call('tenants:migrate', [
            '--force' => true,
        ]);

        // Disable CSRF for all tests (stateless test env)
        $this->withoutMiddleware(
            VerifyCsrfToken::class
        );
    }

    protected function tearDown(): void
    {
        // Rollback tenant migrations
        Artisan::call('tenants:rollback', [
            '--force' => true,
        ]);

        // Rollback central migrations
        Artisan::call('migrate:rollback', [
            '--path' => ['database/migrations'],
            '--force' => true,
        ]);

        parent::tearDown();
    }
}