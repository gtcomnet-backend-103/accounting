<?php

namespace Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use Greenmind\Accounting\AccountingServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            AccountingServiceProvider::class,
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }
}
