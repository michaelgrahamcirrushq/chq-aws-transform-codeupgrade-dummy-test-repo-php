# inventory-api

Simple inventory management REST API — test target for the AWS Transform `php-version-upgrade` custom transformation.

## Migration completed

This project has been migrated from PHP 7.4 to **PHP 8.5**. The following modernizations have been applied:

| Area | What was updated |
|---|---|
| `composer.json` | PHP requirement set to `>=8.5`, platform updated to `8.5` |
| `composer.json` | All dependencies upgraded to latest PHP 8.5-compatible versions (Guzzle 7.x, Monolog 3.x, Symfony 7.x, Doctrine DBAL 4.x, Ramsey UUID 4.x, PHPUnit 11.x, PHPStan 1.x) |
| `Dockerfile` | Base image updated to `php:8.5-fpm` |
| `.php-version` | Updated to `8.5` |
| `phpunit.xml` | Updated to PHPUnit 11.x schema |
| `src/*.php` | `switch` replaced with `match` expressions |
| `src/*.php` | Constructor property promotion applied |
| `src/*.php` | Union types used where applicable |
| `src/*.php` | Nullsafe operator (`?->`) used where applicable |
| `src/*.php` | `date()`/`gmdate()` replaced with `DateTimeImmutable` |
| `src/*.php` | Arrow functions and first-class callables used |
| `src/*.php` | Readonly properties used where applicable |
| `src/*.php` | `@test` docblock annotations replaced with `#[Test]` attributes |
| `.github/workflows/ci.yml` | PHP version matrix updated to `8.5` |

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
├── .github/
│   └── workflows/
│       └── ci.yml
├── src/
│   ├── InventoryApi.php
│   └── Utils.php
└── tests/
    └── InventoryApiTest.php
```
