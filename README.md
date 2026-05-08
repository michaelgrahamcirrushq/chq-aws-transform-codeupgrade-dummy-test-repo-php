# inventory-api

Simple inventory management REST API — test target for the AWS Transform `php-version-upgrade` custom transformation.

## PHP Version

This project requires **PHP >= 8.5**.

## What was upgraded

| Component | Before | After |
|---|---|---|
| `composer.json` PHP requirement | `>=7.4` | `>=8.5` |
| `composer.json` platform config | `7.4.33` | `8.5` |
| `guzzlehttp/guzzle` | `6.5.8` | `^7.9` |
| `monolog/monolog` | `2.3.5` | `^3.8` |
| `symfony/http-foundation` | `5.4.0` | `^7.2` |
| `symfony/routing` | `5.4.0` | `^7.2` |
| `doctrine/dbal` | `2.13.9` | `^4.2` |
| `vlucas/phpdotenv` | `4.3.0` | `^5.6` |
| `ramsey/uuid` | `3.9.3` | `^4.7` |
| `aws/aws-sdk-php` | `3.200.0` | `^3.336` |
| `phpunit/phpunit` | `9.5.10` | `^11.5` |
| `phpstan/phpstan` | `0.12.99` | `^2.1` |
| `squizlabs/php_codesniffer` | `3.6.1` | `^3.12` |
| `Dockerfile` | `php:7.4-fpm` | `php:8.5-fpm` |
| `.php-version` | `7.4.33` | `8.5` |
| `phpunit.xml` | PHPUnit 9.x schema | PHPUnit 11.x schema |
| `*.php` source files | PHP 7.4 patterns | PHP 8.5 modern syntax |
| `ci.yml` | `php-version: "7.4"` | `php-version: "8.5"` |

## Modern PHP 8.5 features used

- **Match expressions** — replacing verbose switch statements
- **Constructor property promotion** — with `readonly` modifier
- **Union types** — e.g., `int|string`
- **Arrow functions** — concise closures with `fn() =>`
- **DateTimeImmutable** — replacing `date()` / `gmdate()`
- **#[Test] attributes** — replacing `@test` docblock annotations (PHPUnit 11.x)
- **Typed properties** — explicit type declarations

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
├── InventoryApi.php
├── InventoryApiTest.php
├── Utils.php
└── README.md
```
