<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate:fresh', [
            '--path' => ['database/migrations', 'database/migrations/tenant'],
            '--force' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Artisan::call('migrate:rollback', [
            '--path' => ['database/migrations', 'database/migrations/tenant'],
            '--force' => true,
        ]);

        parent::tearDown();
    }
}
