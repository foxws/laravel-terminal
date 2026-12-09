<?php

declare(strict_types=1);

namespace Foxws\Terminal\Tests;

use Foxws\Terminal\TerminalServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            TerminalServiceProvider::class,
        ];
    }
}
