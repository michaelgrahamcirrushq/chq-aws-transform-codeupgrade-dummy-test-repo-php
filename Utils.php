<?php

declare(strict_types=1);

/**
 * src/Utils.php
 * Shared utility helpers
 * Modernized to use PHP 8.5 features.
 */

namespace App;

/**
 * PHP 8.5: readonly properties, match expressions, union types,
 * arrow functions, DateTimeImmutable.
 */
class Utils
{
    // PHP 7.4: class constants can't use new expressions
    const DEFAULT_PAGE_SIZE = 20;
    const MAX_PAGE_SIZE     = 100;
    const DATE_FORMAT       = 'Y-m-d\TH:i:s\Z';

    /**
     * Convert a value to integer using match expression and union types.
     *
     * @param int|string $value
     * @param int        $default
     * @return int
     */
    public static function toInt(int|string $value, int $default = 0): int
    {
        return match (true) {
            is_int($value) => $value,
            is_string($value) && is_numeric($value) => (int) $value,
            default => $default,
        };
    }

    /**
     * Interpolate variables into a template string.
     *
     * @param string $template
     * @param array  $vars
     * @return string
     */
    public static function interpolate(string $template, array $vars): string
    {
        $result = $template;
        foreach ($vars as $key => $value) {
            $result = str_replace('{' . $key . '}', (string) $value, $result);
        }
        return $result;
    }

    /**
     * Get current UTC timestamp using DateTimeImmutable.
     *
     * @return string
     */
    public static function utcNow(): string
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format(self::DATE_FORMAT);
    }

    /**
     * Get HTTP status text using match expression.
     *
     * @param int $code
     * @return string
     */
    public static function httpStatusText(int $code): string
    {
        return match ($code) {
            200 => 'OK',
            201 => 'Created',
            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Not Found',
            405 => 'Method Not Allowed',
            500 => 'Internal Server Error',
            default => 'Unknown',
        };
    }

    /**
     * Extract a single key from each item using arrow function.
     *
     * @param array  $items
     * @param string $key
     * @return array
     */
    public static function pluck(array $items, string $key): array
    {
        return array_map(fn($item) => $item[$key] ?? null, $items);
    }

    /**
     * Flatten a nested array one level deep using arrow function.
     *
     * @param array $array
     * @return array
     */
    public static function flatten(array $array): array
    {
        return array_merge(...array_map(fn($item) => is_array($item) ? $item : [$item], $array));
    }

    /**
     * Paginate an array.
     *
     * @param array $items
     * @param int   $page
     * @param int   $pageSize
     * @return array
     */
    public static function paginate(array $items, int $page = 1, int $pageSize = self::DEFAULT_PAGE_SIZE): array
    {
        $pageSize = min($pageSize, self::MAX_PAGE_SIZE);
        $offset   = ($page - 1) * $pageSize;
        $slice    = array_slice($items, $offset, $pageSize);

        return [
            'items'      => $slice,
            'page'       => $page,
            'page_size'  => $pageSize,
            'total'      => count($items),
            'has_more'   => ($offset + $pageSize) < count($items),
        ];
    }

    /**
     * Validate data against rules using match expression.
     * Returns array of error messages, empty if valid.
     *
     * @param array $data
     * @param array $rules  e.g. ['name' => 'required', 'qty' => 'int']
     * @return array
     */
    public static function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $rule) {
            $error = match ($rule) {
                'required' => (!isset($data[$field]) || $data[$field] === '' || $data[$field] === null)
                    ? $field . ' is required'
                    : null,
                'int' => (isset($data[$field]) && !is_numeric($data[$field]))
                    ? $field . ' must be an integer'
                    : null,
                'string' => (isset($data[$field]) && !is_string($data[$field]))
                    ? $field . ' must be a string'
                    : null,
                default => null,
            };

            if ($error !== null) {
                $errors[] = $error;
            }
        }

        return $errors;
    }

    /**
     * Safely retrieve a deeply nested array value.
     *
     * @param array  $array
     * @param string $path   Dot-separated key path e.g. "user.address.city"
     * @param mixed  $default
     * @return mixed
     */
    public static function arrayGet(array $array, string $path, $default = null)
    {
        $keys    = explode('.', $path);
        $current = $array;

        foreach ($keys as $key) {
            if (!is_array($current) || !array_key_exists($key, $current)) {
                return $default;
            }
            $current = $current[$key];
        }

        return $current;
    }
}
