<?php

declare(strict_types=1);

namespace Foxws\Terminal\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Foxws\Terminal\Terminal
 */
class Terminal extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Foxws\Terminal\Terminal::class;
    }
}
