<?php

declare(strict_types=1);

namespace Foxws\Terminal;

use Foxws\Terminal\Exceptions\MissingTerminalConfiguration;
use Foxws\Terminal\Models\TerminalSession;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Gate;

class Terminal
{
    /**
     * Authorizes the user for the target, logs the session and signs a ticket
     * the browser hands to the bridge.
     *
     * The token is `base64url(claims).hex(hmac_sha256(secret, base64url(claims)))`.
     */
    public function issue(TerminalTarget $target, Model&Authenticatable $user, ?string $ipAddress = null): TerminalTicket
    {
        Gate::forUser($user)->authorize(config()->string('laravel-terminal.ability'), [$target]);

        $secret = $this->secret();
        $bridgeUrl = $this->bridgeUrl();
        $issuedAt = Date::now()->toImmutable();
        $expiresAt = $issuedAt->addSeconds(config()->integer('laravel-terminal.ticket_ttl'));

        $session = new TerminalSession([
            'label' => $target->label,
            'host' => $target->host,
            'port' => $target->port,
            'login' => $target->user,
            'command' => $target->command,
            'ip_address' => $ipAddress,
            'expires_at' => $expiresAt,
        ]);

        $session->user()->associate($user);
        $session->save();

        $payload = self::base64Url(json_encode([
            'v' => 1,
            'jti' => $session->id,
            'sub' => (string) $user->getAuthIdentifier(),
            'iat' => $issuedAt->getTimestamp(),
            'exp' => $expiresAt->getTimestamp(),
            'target' => [
                'host' => $target->host,
                'port' => $target->port,
                'user' => $target->user,
                'host_key' => $target->hostKey,
                'command' => $target->command,
            ],
            'idle_timeout' => config()->integer('laravel-terminal.idle_timeout'),
            'max_duration' => config()->integer('laravel-terminal.max_duration'),
            'callback' => route('terminal.sessions.closed', ['session' => $session->id]),
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));

        $token = $payload.'.'.$this->sign($payload, $secret);

        return new TerminalTicket(
            session: $session,
            token: $token,
            url: $bridgeUrl.'?'.http_build_query(['token' => $token]),
            expiresAt: $expiresAt,
        );
    }

    /**
     * Whether a callback from the bridge was signed with the secret. The bridge
     * signs `{session}.{body}`, so a body can't be replayed for another session.
     */
    public function verifyCallback(string $session, string $body, string $signature): bool
    {
        return hash_equals($this->sign($session.'.'.$body, $this->secret()), $signature);
    }

    protected function sign(string $data, string $secret): string
    {
        return hash_hmac('sha256', $data, $secret);
    }

    protected function secret(): string
    {
        $secret = config('laravel-terminal.secret');

        if (! is_string($secret) || strlen($secret) < 32) {
            throw MissingTerminalConfiguration::secret();
        }

        return $secret;
    }

    protected function bridgeUrl(): string
    {
        $url = config('laravel-terminal.bridge_url');

        if (! is_string($url) || $url === '') {
            throw MissingTerminalConfiguration::bridgeUrl();
        }

        return rtrim($url, '/');
    }

    protected static function base64Url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
