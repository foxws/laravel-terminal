<?php

declare(strict_types=1);

namespace Foxws\Terminal\Enums;

enum CloseReason: string
{
    case Exited = 'exited';
    case Disconnected = 'disconnected';
    case IdleTimeout = 'idle_timeout';
    case MaxDuration = 'max_duration';
    case Error = 'error';
}
