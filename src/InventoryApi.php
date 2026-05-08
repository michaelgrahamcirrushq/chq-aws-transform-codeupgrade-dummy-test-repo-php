<?php

declare(strict_types=1);

/**
 * src/InventoryApi.php
 * Simple inventory management API
 * Runtime: PHP 7.4 (intentionally outdated)
 */

namespace App;

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Ramsey\Uuid\Uuid;

/**
 * PHP 7.4: No constructor property promotion, no union types,
 * no named arguments, no match expressions, no nullsafe operator.
 */
class InventoryApi
{
    /** @var Logger */
    private $logger;

    /** @var array */
    private $items = [];

    /** @var string */
    private $tableName;

    // PHP 7.4: typed properties but no union types (int|string not supported)
    private string $region;
    private int $maxItems;
    private ?string $lastError = null;

    // PHP 7.4: no constructor property promotion
    public function __construct(string $tableName, string $region, int $maxItems)
    {
        $this->tableName = $tableName;
        $this->region    = $region;
        $this->maxItems  = $maxItems;

        // PHP 7.4 logger setup – old Monolog 2.x API
        $this->logger = new Logger('inventory');
        $this->logger->pushHandler(new StreamHandler('php://stdout', Logger::DEBUG));
    }

    /**
     * Create a new inventory item.
     * PHP 7.4: no match expression, no nullsafe operator, no named args
     *
     * @param array $data
     * @return array
     */
    public function createItem(array $data): array
    {
        // PHP 7.4: isset() chains instead of nullsafe operator (?->)
        if (!isset($data['name']) || empty($data['name'])) {
            return $this->errorResponse(400, 'Missing required field: name');
        }

        if (!isset($data['sku']) || empty($data['sku'])) {
            return $this->errorResponse(400, 'Missing required field: sku');
        }

        // PHP 7.4: no match expression — old switch
        $status = 'unknown';
        switch ($data['status'] ?? 'active') {
            case 'active':
                $status = 'active';
                break;
            case 'inactive':
                $status = 'inactive';
                break;
            case 'archived':
                $status = 'archived';
                break;
            default:
                $status = 'active';
        }

        // Ramsey UUID v3 — old static factory method
        $id = Uuid::uuid4()->toString();

        $item = [
            'id'          => $id,
            'name'        => $data['name'],
            'sku'         => $data['sku'],
            'quantity'    => (int) ($data['quantity'] ?? 0),
            'status'      => $status,
            'created_at'  => date('Y-m-d\TH:i:s\Z'),   // old date() instead of DateTimeImmutable
            'updated_at'  => null,
        ];

        $this->items[$id] = $item;
        $this->logger->info('Created item: ' . $id);   // string concat instead of context array

        return ['statusCode' => 201, 'body' => $item];
    }

    /**
     * Get an inventory item by ID.
     * PHP 7.4: no nullsafe operator, verbose null checks
     *
     * @param string $id
     * @return array
     */
    public function getItem(string $id): array
    {
        if (empty($id)) {
            return $this->errorResponse(400, 'Missing item ID');
        }

        // PHP 7.4: no nullsafe operator — manual isset check
        $item = isset($this->items[$id]) ? $this->items[$id] : null;

        if ($item === null) {
            return $this->errorResponse(404, 'Item ' . $id . ' not found');
        }

        return ['statusCode' => 200, 'body' => $item];
    }

    /**
     * List inventory items with optional filtering.
     * PHP 7.4: old array_filter with callback, no first-class callables
     *
     * @param array $filters
     * @return array
     */
    public function listItems(array $filters = []): array
    {
        $items = array_values($this->items);

        // PHP 7.4: no first-class callables (fn(...) => ... requires 8.1 for first-class)
        if (isset($filters['status'])) {
            $status = $filters['status'];
            $items  = array_values(array_filter($items, function ($item) use ($status) {
                return $item['status'] === $status;
            }));
        }

        if (isset($filters['min_quantity'])) {
            $min   = (int) $filters['min_quantity'];
            $items = array_values(array_filter($items, function ($item) use ($min) {
                return $item['quantity'] >= $min;
            }));
        }

        // PHP 7.4: usort with old-style closure
        usort($items, function ($a, $b) {
            return strcmp($a['created_at'], $b['created_at']);
        });

        return [
            'statusCode' => 200,
            'body'       => ['items' => $items, 'count' => count($items)],
        ];
    }

    /**
     * Update an inventory item.
     * PHP 7.4: no named arguments, no match expression
     *
     * @param string $id
     * @param array  $data
     * @return array
     */
    public function updateItem(string $id, array $data): array
    {
        if (!isset($this->items[$id])) {
            return $this->errorResponse(404, 'Item ' . $id . ' not found');
        }

        $item = $this->items[$id];

        // PHP 7.4: array_merge instead of spread operator on named keys
        $updated = array_merge($item, array_filter([
            'name'       => $data['name'] ?? null,
            'quantity'   => isset($data['quantity']) ? (int) $data['quantity'] : null,
            'status'     => $data['status'] ?? null,
        ], function ($v) { return $v !== null; }));

        $updated['updated_at'] = date('Y-m-d\TH:i:s\Z');

        $this->items[$id] = $updated;
        $this->logger->info('Updated item: ' . $id);

        return ['statusCode' => 200, 'body' => $updated];
    }

    /**
     * Delete an inventory item.
     *
     * @param string $id
     * @return array
     */
    public function deleteItem(string $id): array
    {
        if (!isset($this->items[$id])) {
            return $this->errorResponse(404, 'Item ' . $id . ' not found');
        }

        unset($this->items[$id]);
        $this->logger->info('Deleted item: ' . $id);

        return ['statusCode' => 200, 'body' => ['deleted' => $id]];
    }

    /**
     * Route an incoming request.
     * PHP 7.4: if/elseif chain — no match expression
     *
     * @param string $method
     * @param string $path
     * @param array  $body
     * @param array  $params
     * @return array
     */
    public function handleRequest(string $method, string $path, array $body = [], array $params = []): array
    {
        if ($method === 'POST' && $path === '/items') {
            return $this->createItem($body);
        } elseif ($method === 'GET' && preg_match('/^\/items\/([^\/]+)$/', $path, $matches)) {
            return $this->getItem($matches[1]);
        } elseif ($method === 'GET' && $path === '/items') {
            return $this->listItems($params);
        } elseif ($method === 'PUT' && preg_match('/^\/items\/([^\/]+)$/', $path, $matches)) {
            return $this->updateItem($matches[1], $body);
        } elseif ($method === 'DELETE' && preg_match('/^\/items\/([^\/]+)$/', $path, $matches)) {
            return $this->deleteItem($matches[1]);
        } else {
            return $this->errorResponse(405, 'Method not allowed');
        }
    }

    /**
     * Build an error response array.
     *
     * @param int    $code
     * @param string $message
     * @return array
     */
    private function errorResponse(int $code, string $message): array
    {
        $this->lastError = $message;
        return ['statusCode' => $code, 'body' => ['error' => $message]];
    }
}
