# Webmonks Support

Base classes and helpers shared by the Webmonks Laravel packages.

[![Version](https://img.shields.io/packagist/v/webmonks/support.svg?style=flat-square)](https://packagist.org/packages/webmonks/support)
[![Downloads](https://img.shields.io/packagist/dt/webmonks/support.svg?style=flat-square)](https://packagist.org/packages/webmonks/support)
[![Stars](https://img.shields.io/github/stars/damku999/support?style=flat-square&label=stars)](https://github.com/damku999/support)
![Laravel](https://img.shields.io/badge/Laravel-8%20to%2013-ff2d20?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-%5E7.3%7C%5E8.0-777bb4?style=flat-square)

**[Open the interactive guide](https://damku999.github.io/support/)** to pick your Laravel version and copy the matching steps.

## Versions

| Laravel | PHP that Laravel supports | This package |
|---|---|---|
| 13 | 8.3 to 8.5 | Tested on PHP 8.5 |
| 12 | 8.2 to 8.5 | Tested on PHP 8.4 |
| 11 | 8.2 to 8.4 | Tested on PHP 8.2 |
| 10 | 8.1 to 8.3 | Tested on PHP 8.1 |
| 9 | 8.0 to 8.2 | Tested on PHP 8.0 |
| 8 | 7.3 to 8.1 | Tested on PHP 7.4 |

Package PHP requirement: `^7.3|^8.0`. This package has no tests of its own. It is tested through the Laravel Log Viewer suite, which uses its console, provider and routing classes.

## Setup

### 1. Install

Release 1.0 supports Laravel 8 only. Laravel 9 and newer need 1.1 or newer.

```bash
composer require webmonks/support
```

## Usage

<details>
<summary><strong>What is inside</strong></summary>

`Console\Command`, `Database\Migration`, `Database\PrefixedModel`, `Database\Seeder`, `Middleware\VerifyJsonRequest`, `Providers\PackageServiceProvider` and related providers, `Routing\RouteRegistrar`, `Stub` and `Validation\Rule`, all under `Webmonks\Support`.

</details>

<details>
<summary><strong>Example: a route registrar</strong></summary>

```php
use Webmonks\Support\Routing\RouteRegistrar;

class ReportRoutes extends RouteRegistrar
{
    public function map(): void
    {
        $this->prefix('reports')->name('reports.')->group(function () {
            $this->get('/', [ReportController::class, 'index'])->name('index');
        });
    }
}
```

</details>

## About WebMonks Technologies

<a href="https://webmonks.in"><img src="docs/webmonks-technologies.png" alt="WebMonks Technologies" height="48"></a>

[WebMonks Technologies](https://webmonks.in) has built web apps, mobile apps and SaaS products since 2012, from Ahmedabad, India. Need help with a Laravel project? [Get in touch](https://webmonks.in) or email [info@webmonks.in](mailto:info@webmonks.in).

Our other Laravel packages: [Laravel Log Viewer](https://github.com/damku999/LaraLogViewer), [Exception Email](https://github.com/damku999/excptionemail), [Exception Notifier](https://github.com/damku999/exception-notifier), [Laravel Odoo](https://github.com/damku999/laravelodoo), [Laravel 2FA](https://github.com/webmonks-technologies/laravel-2fa), [Laravel API Modules](https://github.com/damku999/laravel-api-modules).

## License

MIT. See [LICENSE.md](LICENSE.md).
