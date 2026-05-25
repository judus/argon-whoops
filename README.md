# argon-whoops

[![PHP](https://img.shields.io/badge/php-8.2+-blue)](https://www.php.net/)
[![Build](https://github.com/judus/argon-whoops/actions/workflows/php.yml/badge.svg?branch=main)](https://github.com/judus/argon-whoops/actions)
[![codecov](https://codecov.io/gh/judus/argon-whoops/branch/main/graph/badge.svg)](https://codecov.io/gh/judus/argon-whoops)
[![Psalm Level](https://shepherd.dev/github/judus/argon-whoops/coverage.svg)](https://shepherd.dev/github/judus/argon-whoops)
[![Latest Version](https://img.shields.io/packagist/v/maduser/argon-whoops.svg)](https://packagist.org/packages/maduser/argon-whoops)
[![Total Downloads](https://img.shields.io/packagist/dt/maduser/argon-whoops.svg?color=blue)](https://packagist.org/packages/maduser/argon-whoops)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

Whoops debug error page integration for the Argon runtime stack.

## Installation

```bash
composer require maduser/argon-whoops
```

## Register

```php
use Maduser\Argon\Whoops\Provider\WhoopsServiceProvider;

$container->register(WhoopsServiceProvider::class);
```

The provider registers:

- `Maduser\Argon\Whoops\Config\WhoopsConfig`
- `Whoops\Run`
- `Maduser\Argon\Whoops\WhoopsExceptionPolicy`

`WhoopsExceptionPolicy` is tagged as an Argon exception policy.

## Ordering

Register this provider before your application exception policy if Whoops should
win for debug HTML responses.

```php
$container->register(WhoopsServiceProvider::class);
$container->set(AppExceptionPolicy::class)
    ->tag(ExceptionPolicyInterface::class);
```

Argon still owns exception dispatching and reporting. Whoops only renders an
HTML debug response when enabled. If disabled, or if the request does not accept
HTML, the policy returns `null` and the next Argon renderer can handle the
exception.

## Configuration

Whoops is disabled by default unless the container parameters indicate a local
debug application:

```php
$parameters->set('app.env', 'local');
$parameters->set('app.debug', true);
```

You can override this explicitly:

```php
use Maduser\Argon\Whoops\Config\WhoopsParameter;

$parameters->set(WhoopsParameter::ENABLED, true);
$parameters->set(WhoopsParameter::PAGE_TITLE, 'Argon Debug Exception');
```

Only boolean values are accepted for `WhoopsParameter::ENABLED`.

## Quality Gates

```bash
composer check
composer test:coverage
composer psalm
composer phpcs
```
