<?php

declare(strict_types=1);

use Foxws\Terminal\Http\Controllers\CloseTerminalSessionController;
use Illuminate\Support\Facades\Route;

Route::post(config()->string('laravel-terminal.route_prefix').'/{session}/closed', CloseTerminalSessionController::class)
    ->name('terminal.sessions.closed');
