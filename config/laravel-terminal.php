<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Bridge
    |--------------------------------------------------------------------------
    |
    | The WebSocket address of the terminal bridge, such as
    | wss://example.com/terminal. The browser connects there with the token of
    | a ticket. The secret signs the tokens and the bridge's callbacks, and the
    | bridge must be given the same one. Generate it with `openssl rand -hex 32`.
    |
    */

    'bridge_url' => env('TERMINAL_BRIDGE_URL'),

    'secret' => env('TERMINAL_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Authorization
    |--------------------------------------------------------------------------
    |
    | The Gate ability checked before a ticket is issued, given the target.
    | Nobody gets a terminal until the application defines it.
    |
    */

    'ability' => 'openTerminal',

    /*
    |--------------------------------------------------------------------------
    | Limits
    |--------------------------------------------------------------------------
    |
    | A ticket must be used within ticket_ttl seconds. The bridge closes a
    | session after idle_timeout seconds without input or output, and after
    | max_duration seconds in any case.
    |
    */

    'ticket_ttl' => 30,

    'idle_timeout' => 15 * 60,

    'max_duration' => 8 * 60 * 60,

    /*
    |--------------------------------------------------------------------------
    | Callback route
    |--------------------------------------------------------------------------
    |
    | The bridge posts to {route_prefix}/{session}/closed when a session ends.
    | Keep it outside the path the bridge itself is served on.
    |
    */

    'route_prefix' => 'terminal-sessions',

];
