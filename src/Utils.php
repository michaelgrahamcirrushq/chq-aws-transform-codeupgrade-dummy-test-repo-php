<?php

declare(strict_types=1);

/**
 * src/Utils.php
 * Shared utility helpers
 * Intentionally uses PHP 7.4-era patterns throughout.
 */

namespace App;

/**
 * PHP 7.4: no readonly properties, no enums, no fibers,
 * no intersection types, no never return type.
 */
class Utils
{
    // PHP 7.4: class constants can't use new expressions
    const DEFAULT_PAGE_SIZE = 20;
    const MAX_PAGE_SIZE     = 100;
    const DATE_FORMAT       = 'Y-m-d\TH:i:s\Z';

    /**
     * PHP 7.4: no union types — @param docblock only
     *
     * @param mixed $value
     * @param int   $default
     * @return int
     */
    public static function toInt($value, int $default = 0): int
    {
        // PHP 7.4: no match expression
        if (is_int($value)) {
            return $value;
        } elseif (is_string($value) && is_numeric($value)) {
            return (int) $value;
        } else {
            return $default;
        }
    }

    /**
     * PHP 7.4: string interpolation with curly brace syntax (deprecated in 8.2)
     *
     * @param string $template
     * @param array  $vars
     * @return string
     */
    public static function interpolate(string $template, array $vars): string
    {
        // Old-style string building
        $result = $template;
        foreach ($vars as $key => $value) {
            $result = str_replace('{' . $key . '}', (string) $value, $result);
        }
        return $result;
    }

    /**
     * Get current UTC timestamp.
     * PHP 7.4: date() rather than DateTimeImmutable
     *
     * @return string
     */
    public static function utcNow(): string
    {
        return gmdate(self::DATE_FORMAT);   // gmdate() instead of DateTimeImmutable
    }

    /**
     * PHP 7.4: no fibers, no enum — use class constants for status codes
     *
     * @param int $code
     * @return string
     */
    public static function httpStatusText(int $code): string
    {
        // Long switch instead of match expression
        switch ($code) {
            case 200: return 'OK';
            case 201: return 'Created';
            case 400: return 'Bad Request';
            case 401: return 'Unauthorized';
            case 403: return 'Forbidden';
            case 404: return 'Not Found';
            case 405: return 'Method Not Allowed';
            case 500: return 'Internal Server Error';
            default:  return 'Unknown';
        }
    }

    /**
     * PHP 7.4: no named arguments — positional only
     * array_map with old-style closure
     *
     * @param array  $items
     * @param string $key
     * @return array
     */
    public static function pluck(array $items, string $key): array
    {
        return array_map(function ($item) use ($key) {
            return $item[$key] ?? null;
        }, $items);
    }

    /**
     * PHP 7.4: no first-class callables
     * Flatten a nested array one level deep.
     *
     * @param array $array
     * @return array
     */
    public static function flatten(array $array): array
    {
        return array_merge(...array_map(function ($item) {
            return is_array($item) ? $item : [$item];
        }, $array));
    }

    /**
     * Paginate an array.
     * PHP 7.4: no named arguments on array_slice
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
        $slice    = array_slice($items, $offset, $pageSize);   // no named args

        return [
            'items'      => $slice,
            'page'       => $page,
            'page_size'  => $pageSize,
            'total'      => count($items),
            'has_more'   => ($offset + $pageSize) < count($items),
        ];
    }

    /**
     * PHP 7.4: no match, no readonly — old-style validation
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
            // PHP 7.4: if/elseif chain
            if ($rule === 'required') {
                if (!isset($data[$field]) || $data[$field] === '' || $data[$field] === null) {
                    $errors[] = $field . ' is required';
                }
            } elseif ($rule === 'int') {
                if (isset($data[$field]) && !is_numeric($data[$field])) {
                    $errors[] = $field . ' must be an integer';
                }
            } elseif ($rule === 'string') {
                if (isset($data[$field]) && !is_string($data[$field])) {
                    $errors[] = $field . ' must be a string';
                }
            }
        }

        return $errors;
    }

    /**
     * PHP 7.4: no nullsafe operator — verbose null chain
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
            // PHP 7.4: no nullsafe — manual check every step
            if (!is_array($current) || !array_key_exists($key, $current)) {
                return $default;
            }
            $current = $current[$key];
        }

        return $current;
    }
}
