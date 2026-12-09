<?php

declare(strict_types=1);

use Foxws\Terminal\Terminal;

it('resolves the singleton', function () {
    expect(app(Terminal::class))->toBeInstanceOf(Terminal::class);
});

it('returns the same instance from the container', function () {
    expect(app(Terminal::class))->toBe(app(Terminal::class));
});

it('merges the package config', function () {
    expect(config('laravel-terminal.ability'))->toBe('openTerminal');
});
