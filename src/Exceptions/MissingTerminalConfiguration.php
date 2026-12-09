<?php

declare(strict_types=1);

namespace Foxws\Terminal\Exceptions;

use RuntimeException;

class MissingTerminalConfiguration extends RuntimeException
{
    public static function secret(): self
    {
        return new self('Set TERMINAL_SECRET to at least 32 characters, such as the output of `openssl rand -hex 32`.');
    }

    public static function bridgeUrl(): self
    {
        return new self('Set TERMINAL_BRIDGE_URL to the WebSocket address of the terminal bridge.');
    }
}
