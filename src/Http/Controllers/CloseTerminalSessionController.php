<?php

declare(strict_types=1);

namespace Foxws\Terminal\Http\Controllers;

use Foxws\Terminal\Enums\CloseReason;
use Foxws\Terminal\Models\TerminalSession;
use Foxws\Terminal\Terminal;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rule;

class CloseTerminalSessionController
{
    /**
     * The bridge reports that a session ended. A retried report keeps the first one.
     */
    public function __invoke(Request $request, Terminal $terminal, string $session): Response
    {
        abort_unless($terminal->verifyCallback($session, $request->getContent(), (string) $request->header('X-Terminal-Signature')), 403);

        $validated = $request->validate([
            'reason' => ['required', Rule::enum(CloseReason::class)],
            'exit_code' => ['nullable', 'integer'],
        ]);

        $terminalSession = TerminalSession::query()->findOrFail($session);

        if (! $terminalSession->isClosed()) {
            $terminalSession->update([
                'closed_at' => Date::now(),
                'close_reason' => $validated['reason'],
                'exit_code' => $validated['exit_code'] ?? null,
            ]);
        }

        return response()->noContent();
    }
}
