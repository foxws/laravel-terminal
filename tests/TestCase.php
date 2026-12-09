<?php

declare(strict_types=1);

namespace Foxws\Terminal\Tests;

use Foxws\Terminal\TerminalServiceProvider;
use Orchestra\Testbench\Concerns\WithLaravelMigrations;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    use WithLaravelMigrations;

    public const string Secret = 'a-test-secret-that-is-long-enough-to-sign';

    protected function getPackageProviders($app): array
    {
        return [
            TerminalServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('laravel-terminal.secret', self::Secret);
        $app['config']->set('laravel-terminal.bridge_url', 'wss://pods.test/terminal/');
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }
}
