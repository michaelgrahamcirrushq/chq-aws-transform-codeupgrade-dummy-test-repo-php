# inventory-api

Simple inventory management REST API — test target for the AWS Transform `php-version-upgrade` custom transformation.

## Current Version

**PHP 8.5** — upgraded from PHP 7.4.

## Features

- Full CRUD operations for inventory items
- Input validation and error handling
- UUID-based item identifiers
- Status-based filtering and sorting
- Pagination support
- Modern PHP 8.5 syntax (match expressions, arrow functions, readonly properties, constructor property promotion, union types, DateTimeImmutable)

## Requirements

- PHP >= 8.5
- Composer 2.x

## Dependencies

| Package | Version |
|---|---|
| `guzzlehttp/guzzle` | ^7.9 |
| `monolog/monolog` | ^3.8 |
| `symfony/http-foundation` | ^7.2 |
| `symfony/routing` | ^7.2 |
| `doctrine/dbal` | ^4.2 |
| `vlucas/phpdotenv` | ^5.6 |
| `ramsey/uuid` | ^4.7 |
| `aws/aws-sdk-php` | ^3.336 |
| `phpunit/phpunit` | ^11.5 |
| `phpstan/phpstan` | ^1.12 |
| `squizlabs/php_codesniffer` | ^3.11 |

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
