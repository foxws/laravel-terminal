<?php

declare(strict_types=1);

namespace Foxws\Terminal\Facades;

use Foxws\Terminal\TerminalTarget;
use Foxws\Terminal\TerminalTicket;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Facade;

/**
 * @method static TerminalTicket issue(TerminalTarget $target, Model&Authenticatable $user, ?string $ipAddress = null)
 * @method static bool verifyCallback(string $session, string $body, string $signature)
 *
 * @see \Foxws\Terminal\Terminal
 */
class Terminal extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Foxws\Terminal\Terminal::class;
    }
}
