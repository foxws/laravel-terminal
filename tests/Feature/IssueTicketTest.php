<?php

declare(strict_types=1);

use Foxws\Terminal\Exceptions\MissingTerminalConfiguration;
use Foxws\Terminal\Facades\Terminal;
use Foxws\Terminal\Models\TerminalSession;
use Foxws\Terminal\TerminalTarget;
use Foxws\Terminal\Tests\TestCase;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Gate;
use Workbench\App\Models\User;
use Workbench\Database\Factories\UserFactory;

function containerTarget(): TerminalTarget
{
    return new TerminalTarget(
        label: 'web on production',
        host: 'pods.example.com',
        user: 'pods',
        hostKey: 'ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAIExample',
        port: 2222,
        command: ['podman', 'exec', '-it', 'systemd-web', 'sh'],
    );
}

/**
 * @return array<string, mixed>
 */
function decodeToken(string $token): array
{
    [$payload, $signature] = explode('.', $token);

    expect($signature)->toBe(hash_hmac('sha256', $payload, TestCase::Secret));

    return json_decode(base64_decode(strtr($payload, '-_', '+/')), true, flags: JSON_THROW_ON_ERROR);
}

it('issues a signed ticket and logs the session for an allowed user', function () {
    Date::setTestNow('2026-12-09 12:00:00');
    Gate::define('openTerminal', fn (User $user, TerminalTarget $target): bool => true);
    $user = UserFactory::new()->create();

    $ticket = Terminal::issue(containerTarget(), $user, '203.0.113.7');

    expect($ticket->url)->toBe('wss://pods.test/terminal?token='.$ticket->token)
        ->and($ticket->expiresAt->toDateTimeString())->toBe('2026-12-09 12:00:30')
        ->and(decodeToken($ticket->token))->toMatchArray([
            'v' => 1,
            'jti' => $ticket->session->id,
            'sub' => (string) $user->id,
            'exp' => Date::now()->addSeconds(30)->getTimestamp(),
            'target' => [
                'host' => 'pods.example.com',
                'port' => 2222,
                'user' => 'pods',
                'host_key' => 'ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAIExample',
                'command' => ['podman', 'exec', '-it', 'systemd-web', 'sh'],
            ],
            'idle_timeout' => 900,
            'max_duration' => 28800,
            'callback' => "http://localhost/terminal-sessions/{$ticket->session->id}/closed",
        ]);

    $session = TerminalSession::query()->sole();

    expect($session->user->is($user))->toBeTrue()
        ->and($session->label)->toBe('web on production')
        ->and($session->command)->toBe(['podman', 'exec', '-it', 'systemd-web', 'sh'])
        ->and($session->ip_address)->toBe('203.0.113.7')
        ->and($session->isClosed())->toBeFalse();
});

it('refuses a user the gate does not allow', function () {
    $user = UserFactory::new()->create();

    expect(fn () => Terminal::issue(containerTarget(), $user))->toThrow(AuthorizationException::class)
        ->and(TerminalSession::query()->count())->toBe(0);
});

it('refuses to issue without a long enough secret', function () {
    config()->set('laravel-terminal.secret', 'too-short');
    Gate::define('openTerminal', fn (): bool => true);

    expect(fn () => Terminal::issue(containerTarget(), UserFactory::new()->create()))->toThrow(MissingTerminalConfiguration::class)
        ->and(TerminalSession::query()->count())->toBe(0);
});
