---
name: laravel-terminal-development
description: >
  Issue signed, audited browser terminal tickets with foxws/laravel-terminal. Use when adding a shell or `exec` terminal to a Laravel app, defining who may open one, building a TerminalTarget, or reading the terminal_sessions audit log.
license: MIT
metadata:
  author: foxws
---

# Laravel Terminal

## Primary Goal

Give a user a browser terminal on a host or in a container without Laravel holding the stream: Laravel authorizes, logs and signs a ticket, and a separate WebSocket-to-SSH bridge runs the session.

## Workflow

1. Set `TERMINAL_BRIDGE_URL` (the bridge's `wss://` address) and `TERMINAL_SECRET` (at least 32 characters, shared with the bridge).
2. Publish and run the migrations: `php artisan vendor:publish --tag="laravel-terminal-migrations"` and `php artisan migrate`.
3. Define the `openTerminal` Gate ability, `fn (User $user, TerminalTarget $target): bool`. It is denied until defined.
4. Build a `Foxws\Terminal\TerminalTarget` with a label, host, port, SSH user, the host's pinned public key and the command (`[]` for a login shell).
5. Call `Foxws\Terminal\Facades\Terminal::issue($target, $request->user(), $request->ip())` in a controller and return `$ticket->url` to the browser, which opens a WebSocket to it (for example with xterm.js and `@xterm/addon-attach`).
6. Read `Foxws\Terminal\Models\TerminalSession` for the audit log: `user`, `label`, `ip_address`, `closed_at`, `close_reason` (`CloseReason`) and `exit_code`.

## Examples

- A shell in a container: `command: ['podman', 'exec', '-it', 'systemd-web', 'sh']`.
- Only admins: `Gate::define('openTerminal', fn (User $user, TerminalTarget $target): bool => $user->isAdmin());`.

## Anti-patterns

- Opening the terminal stream from a Laravel or Octane worker; the bridge owns it.
- Issuing a ticket before a request the user made, or caching one: tickets are single-use and expire after `ticket_ttl` seconds.
- Passing the host key as optional or trusting any key: the bridge pins the key in the ticket.
- Exposing the callback route under the same path Caddy or the proxy forwards to the bridge.
