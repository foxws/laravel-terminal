<?php

declare(strict_types=1);

use Foxws\Terminal\Enums\CloseReason;
use Foxws\Terminal\Models\TerminalSession;
use Foxws\Terminal\Tests\TestCase;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Workbench\Database\Factories\UserFactory;

function openSession(): TerminalSession
{
    $session = new TerminalSession([
        'label' => 'web on production',
        'host' => 'pods.example.com',
        'port' => 22,
        'login' => 'pods',
        'command' => [],
        'expires_at' => Date::now()->addSeconds(30),
    ]);

    $session->user()->associate(UserFactory::new()->create());
    $session->save();

    return $session;
}

/**
 * @param  array<string, mixed>  $body
 */
function reportClosed(TerminalSession $session, array $body, ?string $signature = null): TestResponse
{
    $json = json_encode($body, JSON_THROW_ON_ERROR);

    return test()->call(
        'POST',
        "/terminal-sessions/{$session->id}/closed",
        server: [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_TERMINAL_SIGNATURE' => $signature ?? hash_hmac('sha256', $session->id.'.'.$json, TestCase::Secret),
        ],
        content: $json,
    );
}

it('closes the session the bridge reports', function () {
    Date::setTestNow('2026-12-09 12:30:00');
    $session = openSession();

    reportClosed($session, ['reason' => 'exited', 'exit_code' => 130])->assertNoContent();

    $session->refresh();

    expect($session->closed_at?->toDateTimeString())->toBe('2026-12-09 12:30:00')
        ->and($session->close_reason)->toBe(CloseReason::Exited)
        ->and($session->exit_code)->toBe(130);
});

it('rejects a report with a bad signature', function () {
    $session = openSession();

    reportClosed($session, ['reason' => 'exited'], signature: str_repeat('0', 64))->assertForbidden();

    expect($session->refresh()->isClosed())->toBeFalse();
});

it('rejects a report signed for another session', function () {
    $session = openSession();
    $other = openSession();
    $json = json_encode(['reason' => 'exited'], JSON_THROW_ON_ERROR);

    reportClosed($session, ['reason' => 'exited'], signature: hash_hmac('sha256', $other->id.'.'.$json, TestCase::Secret))->assertForbidden();

    expect($session->refresh()->isClosed())->toBeFalse();
});

it('keeps the first report when the bridge retries', function () {
    $session = openSession();

    reportClosed($session, ['reason' => 'idle_timeout'])->assertNoContent();
    reportClosed($session, ['reason' => 'error', 'exit_code' => 1])->assertNoContent();

    expect($session->refresh()->close_reason)->toBe(CloseReason::IdleTimeout)
        ->and($session->exit_code)->toBeNull();
});
