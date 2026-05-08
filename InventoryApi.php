<?php

declare(strict_types=1);

/**
 * src/InventoryApi.php
 * Simple inventory management API
 * Modernised for PHP 8.5 with constructor property promotion, match expressions,
 * union types, nullsafe operator, DateTimeImmutable, arrow functions, and readonly properties.
 */

namespace App;

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Ramsey\Uuid\Uuid;

/**
 * PHP 8.5: Constructor property promotion, readonly properties, match expressions,
 * union types, nullsafe operator, arrow functions, DateTimeImmutable.
 */
class InventoryApi
{
    private Logger $logger;

    /** @var array */
    private array $items = [];

    private ?string $lastError = null;

    public function __construct(
        private readonly string $tableName,
        private readonly string $region,
        private readonly int $maxItems,
    ) {
        $this->logger = new Logger('inventory');
        $this->logger->pushHandler(new StreamHandler('php://stdout', Logger::DEBUG));
    }

    /**
     * Create a new inventory item.
     *
     * @param array $data
     * @return array
     */
    public function createItem(array $data): array
    {
        if (!isset($data['name']) || empty($data['name'])) {
            return $this->errorResponse(400, 'Missing required field: name');
        }

        if (!isset($data['sku']) || empty($data['sku'])) {
            return $this->errorResponse(400, 'Missing required field: sku');
        }

        // Match expression for status mapping
        $status = match ($data['status'] ?? 'active') {
            'active' => 'active',
            'inactive' => 'inactive',
            'archived' => 'archived',
            default => 'active',
        };

        $id = Uuid::uuid4()->toString();

        $item = [
            'id'          => $id,
            'name'        => $data['name'],
            'sku'         => $data['sku'],
            'quantity'    => (int) ($data['quantity'] ?? 0),
            'status'      => $status,
            'created_at'  => (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d\TH:i:s\Z'),
            'updated_at'  => null,
        ];

        $this->items[$id] = $item;
        $this->logger->info('Created item: ' . $id);

        return ['statusCode' => 201, 'body' => $item];
    }

    /**
     * Get an inventory item by ID.
     *
     * @param string $id
     * @return array
     */
    public function getItem(string $id): array
    {
        if (empty($id)) {
            return $this->errorResponse(400, 'Missing item ID');
        }

        $item = $this->items[$id] ?? null;

        if ($item === null) {
            return $this->errorResponse(404, 'Item ' . $id . ' not found');
        }

        return ['statusCode' => 200, 'body' => $item];
    }

    /**
     * List inventory items with optional filtering.
     * Uses arrow functions for array_filter and usort.
     *
     * @param array $filters
     * @return array
     */
    public function listItems(array $filters = []): array
    {
        $items = array_values($this->items);

        if (isset($filters['status'])) {
            $status = $filters['status'];
            $items = array_values(array_filter($items, fn($item) => $item['status'] === $status));
        }

        if (isset($filters['min_quantity'])) {
            $min = (int) $filters['min_quantity'];
            $items = array_values(array_filter($items, fn($item) => $item['quantity'] >= $min));
        }

        // Arrow function for usort
        usort($items, fn($a, $b) => strcmp($a['created_at'], $b['created_at']));

        return [
            'statusCode' => 200,
            'body'       => ['items' => $items, 'count' => count($items)],
        ];
    }

    /**
     * Update an inventory item.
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

        $updated = array_merge($item, array_filter([
            'name'       => $data['name'] ?? null,
            'quantity'   => isset($data['quantity']) ? (int) $data['quantity'] : null,
            'status'     => $data['status'] ?? null,
        ], fn($v) => $v !== null));

        $updated['updated_at'] = (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d\TH:i:s\Z');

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
