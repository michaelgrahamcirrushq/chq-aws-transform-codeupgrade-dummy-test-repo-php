# inventory-api

Simple inventory management REST API — test target for the AWS Transform `php-version-upgrade` custom transformation.

## What's deliberately outdated

| File | Outdated pattern | Should become |
|---|---|---|
| `composer.json` | `"php": ">=7.4"`, platform `7.4.33` | `>=8.3` |
| `composer.json` | `guzzlehttp/guzzle: 6.5.8` | `^7.9` |
| `composer.json` | `monolog/monolog: 2.3.5` | `^3.x` |
| `composer.json` | `symfony/*: 5.4.x` | `^7.x` |
| `composer.json` | `doctrine/dbal: 2.13.9` | `^4.x` |
| `composer.json` | `ramsey/uuid: 3.9.3` | `^4.x` |
| `composer.json` | `phpunit/phpunit: 9.5.10` | `^11.x` |
| `composer.json` | `phpstan/phpstan: 0.12.99` | `^1.x` |
| `Dockerfile` | `php:7.4-fpm` | `php:8.3-fpm` |
| `.php-version` | `7.4.33` | `8.3.x` |
| `phpunit.xml` | PHPUnit 9.x schema | PHPUnit 11.x schema |
| `src/*.php` | `switch` instead of `match` | `match` expressions |
| `src/*.php` | No constructor property promotion | Promoted properties |
| `src/*.php` | No union types | Union types (`int\|string`) |
| `src/*.php` | No nullsafe operator | `?->` |
| `src/*.php` | `date()`/`gmdate()` | `DateTimeImmutable` |
| `src/*.php` | Verbose `array_filter` closures | Arrow functions / first-class callables |
| `src/*.php` | `@test` docblock annotations | `#[Test]` attributes |
| `.github/workflows/ci.yml` | `php-version: "7.4"` | `php-version: "8.3"` |

## Running locally

Requires PHP >= 7.4 (intentionally — upgrade target is 8.3).

```bash
composer install
vendor/bin/phpunit
```

## Project structure

```
.
├── composer.json
├── Dockerfile
├── phpunit.xml
├── .php-version
├── .github/
│   └── workflows/
│       └── ci.yml
├── src/
│   ├── InventoryApi.php
│   └── Utils.php
└── tests/
    └── InventoryApiTest.php
```
