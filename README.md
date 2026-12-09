<div align="center">
    <h1>Laravel Terminal</h1>
</div>

<p align="center">
    <a href="https://packagist.org/packages/foxws/laravel-terminal"><img src="https://img.shields.io/packagist/v/foxws/laravel-terminal.svg?style=flat-square" alt="Packagist"></a>
    <a href="https://packagist.org/packages/foxws/laravel-terminal"><img src="https://img.shields.io/packagist/php-v/foxws/laravel-terminal.svg?style=flat-square" alt="PHP from Packagist"></a>
    <a href="https://packagist.org/packages/foxws/laravel-terminal"><img src="https://badge.laravel.cloud/badge/foxws/laravel-terminal?style=flat" alt="Laravel versions"></a>
    <a href="https://github.com/foxws/laravel-terminal/actions"><img alt="GitHub Workflow Status (main)" src="https://img.shields.io/github/actions/workflow/status/foxws/laravel-terminal/tests.yml?branch=main&label=Tests&style=flat-square"></a>
    <a href="https://packagist.org/packages/foxws/laravel-terminal"><img src="https://img.shields.io/packagist/dt/foxws/laravel-terminal.svg?style=flat-square" alt="Total Downloads"></a>
</p>

Signed, audited browser terminal sessions for Laravel, served by a separate WebSocket-to-SSH bridge

## Installation

You can install the package via Composer:

```bash
composer require foxws/laravel-terminal
```

You may publish all of the package's resources at once:

```bash
php artisan vendor:publish --tag="laravel-terminal"
```

Or, you may publish each resource individually:

### Publishing the Configuration File

```bash
php artisan vendor:publish --tag="laravel-terminal-config"
```

### Publishing and Running the Migrations

```bash
php artisan vendor:publish --tag="laravel-terminal-migrations"
php artisan migrate
```

## Usage

<!-- Add a basic usage example here. -->

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Thank you for considering contributing to Laravel Terminal! Please review our [contributing guide](.github/CONTRIBUTING.md) to get started.

## Security Vulnerabilities

Please review [our security policy](.github/SECURITY.md) on how to report security vulnerabilities.

## Credits

- [foxws](https://github.com/foxws)
- [All Contributors](../../contributors)

## License

Laravel Terminal is open-sourced software licensed under the [MIT license](LICENSE.md).
