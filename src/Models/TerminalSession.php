<?php

declare(strict_types=1);

namespace Foxws\Terminal\Models;

use Carbon\CarbonImmutable;
use Foxws\Terminal\Enums\CloseReason;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property string $id
 * @property string $label
 * @property string $host
 * @property int $port
 * @property string $login
 * @property list<string> $command
 * @property ?string $ip_address
 * @property CarbonImmutable $expires_at
 * @property ?CarbonImmutable $closed_at
 * @property ?CloseReason $close_reason
 * @property ?int $exit_code
 */
#[Fillable(['label', 'host', 'port', 'login', 'command', 'ip_address', 'expires_at', 'closed_at', 'close_reason', 'exit_code'])]
class TerminalSession extends Model
{
    use HasUlids;

    /**
     * @return MorphTo<Model, $this>
     */
    public function user(): MorphTo
    {
        return $this->morphTo();
    }

    public function isClosed(): bool
    {
        return $this->closed_at !== null;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'port' => 'integer',
            'command' => 'array',
            'expires_at' => 'immutable_datetime',
            'closed_at' => 'immutable_datetime',
            'close_reason' => CloseReason::class,
            'exit_code' => 'integer',
        ];
    }
}
