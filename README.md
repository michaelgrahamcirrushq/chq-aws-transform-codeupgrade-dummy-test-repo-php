# inventory-api

Simple inventory management REST API — test target for the AWS Transform `php-version-upgrade` custom transformation.

## Requirements

- PHP >= 8.5
- Composer 2.x

## What was modernized

| File | Original pattern | Modernized to |
|---|---|---|
| `composer.json` | `"php": ">=7.4"`, platform `7.4.33` | `>=8.5` |
| `composer.json` | `guzzlehttp/guzzle: 6.5.8` | `^7.9` |
| `composer.json` | `monolog/monolog: 2.3.5` | `^3.8` |
| `composer.json` | `symfony/*: 5.4.x` | `^7.2` |
| `composer.json` | `doctrine/dbal: 2.13.9` | `^4.2` |
| `composer.json` | `ramsey/uuid: 3.9.3` | `^4.7` |
| `composer.json` | `phpunit/phpunit: 9.5.10` | `^11.5` |
| `composer.json` | `phpstan/phpstan: 0.12.99` | `^2.1` |
| `Dockerfile` | `php:7.4-fpm` | `php:8.5-fpm` |
| `.php-version` | `7.4.33` | `8.5` |
| `phpunit.xml` | PHPUnit 9.x schema | PHPUnit 11.x schema |
| `src/*.php` | `switch` instead of `match` | `match` expressions |
| `src/*.php` | No constructor property promotion | Promoted properties |
| `src/*.php` | No union types | Union types (`int\|string`) |
| `src/*.php` | `date()`/`gmdate()` | `DateTimeImmutable` |
| `src/*.php` | Verbose `array_filter` closures | Arrow functions |
| `tests/*.php` | `@test` docblock annotations | `#[Test]` attributes |
| `ci.yml` | `php-version: "7.4"` | `php-version: "8.5"` |

## Running locally

Requires PHP >= 8.5.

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
├── ci.yml
├── src/
│   ├── InventoryApi.php
│   └── Utils.php
└── tests/
    └── InventoryApiTest.php
```
