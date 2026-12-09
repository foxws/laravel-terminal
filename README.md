<div align="center">
    <h1>Laravel Terminal</h1>
</div>

<p align="center">
    <a href="https://packagist.org/packages/foxws/laravel-terminal"><img src="https://img.shields.io/packagist/v/foxws/laravel-terminal.svg?style=flat-square" alt="Packagist"></a>
    <a href="https://packagist.org/packages/foxws/laravel-terminal"><img src="https://img.shields.io/packagist/php-v/foxws/laravel-terminal.svg?style=flat-square" alt="PHP from Packagist"></a>
    <a href="https://packagist.org/packages/foxws/laravel-terminal"><img src="https://badge.laravel.cloud/badge/foxws/laravel-terminal?style=flat" alt="Laravel versions"></a>
    <a href="https://github.com/foxws/laravel-terminal/actions"><img alt="GitHub Workflow Status (main)" src="https://img.shields.io/github/actions/workflow/status/foxws/laravel-terminal/tests.yml?branch=main&label=Tests&style=flat-square"></a>
    <a href="https://packagist.org/packages/foxws/laravel-terminal"><img src="https://img.shields.io/packagist/dt/foxws/laravel-terminal.svg?style=flat-square" alt="Total Downloads"></a>
</p>

Signed, audited browser terminal sessions for Laravel, served by a separate WebSocket-to-SSH bridge

## Installation

You can install the package via Composer:

```bash
composer require foxws/laravel-terminal
```

You may publish all of the package's resources at once:

```bash
php artisan vendor:publish --tag="laravel-terminal"
```

Or, you may publish each resource individually:

### Publishing the Configuration File

```bash
php artisan vendor:publish --tag="laravel-terminal-config"
```

### Publishing and Running the Migrations

```bash
php artisan vendor:publish --tag="laravel-terminal-migrations"
php artisan migrate
```

## Usage

Laravel never holds a terminal open. It authorizes the user, logs the session and signs a short-lived ticket. The browser hands that ticket to a separate bridge, which opens the shell over SSH and streams it over a WebSocket.

Set the bridge's address and a secret the bridge shares:

```dotenv
TERMINAL_BRIDGE_URL=wss://example.com/terminal
TERMINAL_SECRET= # openssl rand -hex 32
```

Nobody gets a terminal until you define the `openTerminal` ability:

```php
use Foxws\Terminal\TerminalTarget;
use Illuminate\Support\Facades\Gate;

Gate::define('openTerminal', fn (User $user, TerminalTarget $target): bool => $user->isAdmin());
```

Then issue a ticket for a target and give its URL to the browser:

```php
use Foxws\Terminal\Facades\Terminal;
use Foxws\Terminal\TerminalTarget;

$ticket = Terminal::issue(
    new TerminalTarget(
        label: 'web on production',
        host: 'pods.example.com',
        user: 'pods',
        hostKey: 'ssh-ed25519 AAAA…', // the host's key from known_hosts
        command: ['podman', 'exec', '-it', 'systemd-web', 'sh'], // empty for a login shell
    ),
    $request->user(),
    $request->ip(),
);

return ['url' => $ticket->url, 'expires_at' => $ticket->expiresAt];
```

A ticket can be used once, within `ticket_ttl` seconds. Every ticket adds a row to `terminal_sessions` (the `TerminalSession` model): who opened which target, from where, and, once the bridge reports it, when and why the session closed.

### The bridge contract

The token is `base64url(claims) . "." . hex(hmac_sha256(secret, base64url(claims)))`. Its claims are:

| Claim | Meaning |
|---|---|
| `v` | Contract version, `1` |
| `jti` | The session's ID. The bridge accepts each one once |
| `sub` | The user's ID |
| `iat`, `exp` | Issued and expires, as Unix timestamps |
| `target` | `host`, `port`, `user`, `host_key` (pinned) and `command` (a list, empty for a login shell) |
| `idle_timeout`, `max_duration` | Seconds before the bridge closes the session |
| `callback` | Where the bridge reports the end of the session |

The browser opens a WebSocket to the ticket's `url`; the bridge serves it on any path but `/healthz`. It refuses before the upgrade with 401 for a bad, expired or reused token, 403 for an origin it doesn't allow, 429 for too many sessions and 503 while it shuts down. Then:

| Direction | Frame | Content |
|---|---|---|
| browser → bridge | binary | Keystrokes, as UTF-8 (xterm.js `onData`) |
| browser → bridge | text | `{"type":"resize","cols":120,"rows":40}`, first, then on every resize (xterm.js `onResize`) |
| bridge → browser | binary | The terminal's output |
| bridge → browser | text | `{"type":"exit","reason":"exited","exit_code":0}`, once, before the bridge closes the WebSocket with 1000 |

Send the size first: the bridge waits a second for it and opens the terminal at 80x24 otherwise. A message is at most 64 KiB. `@xterm/addon-attach` sends keystrokes as text frames, so glue xterm.js to the WebSocket yourself.

When a session ends, the bridge posts `{"reason": "exited|disconnected|idle_timeout|max_duration|error", "exit_code": 0}` to `callback`, with the header `X-Terminal-Signature: hex(hmac_sha256(secret, "{jti}.{body}"))`. Retried reports keep the first one.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Thank you for considering contributing to Laravel Terminal! Please review our [contributing guide](.github/CONTRIBUTING.md) to get started.

## Security Vulnerabilities

Please review [our security policy](.github/SECURITY.md) on how to report security vulnerabilities.

## Credits

- [foxws](https://github.com/foxws)
- [All Contributors](../../contributors)

## License

Laravel Terminal is open-sourced software licensed under the [MIT license](LICENSE.md).
