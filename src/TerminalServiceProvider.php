<?php

declare(strict_types=1);

namespace Foxws\Terminal;

use Illuminate\Support\ServiceProvider;

class TerminalServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/laravel-terminal.php', 'laravel-terminal');

        $this->app->singleton(Terminal::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/laravel-terminal.php');

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/laravel-terminal.php' => config_path('laravel-terminal.php'),
        ], ['laravel-terminal', 'laravel-terminal-config']);

        $this->publishesMigrations([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], ['laravel-terminal', 'laravel-terminal-migrations']);
    }
}
