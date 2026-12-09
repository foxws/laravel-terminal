<?php

declare(strict_types=1);

namespace Foxws\Terminal;

final readonly class TerminalTarget
{
    /**
     * @param  string  $label  What the audit log shows, such as "web on production".
     * @param  string  $hostKey  The host's public key as in known_hosts, such as "ssh-ed25519 AAAA…". The bridge refuses any other key.
     * @param  list<string>  $command  The command to run in the terminal. Empty starts the login shell.
     */
    public function __construct(
        public string $label,
        public string $host,
        public string $user,
        public string $hostKey,
        public int $port = 22,
        public array $command = [],
    ) {}
}
