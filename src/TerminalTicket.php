<?php

declare(strict_types=1);

namespace Foxws\Terminal;

use Carbon\CarbonImmutable;
use Foxws\Terminal\Models\TerminalSession;

final readonly class TerminalTicket
{
    public function __construct(
        public TerminalSession $session,
        public string $token,
        public string $url,
        public CarbonImmutable $expiresAt,
    ) {}
}
