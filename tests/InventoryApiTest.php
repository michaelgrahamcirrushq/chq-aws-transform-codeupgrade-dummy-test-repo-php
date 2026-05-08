<?php

declare(strict_types=1);

namespace Tests;

use App\InventoryApi;
use App\Utils;
use PHPUnit\Framework\TestCase;

/**
 * tests/InventoryApiTest.php
 * Unit tests using PHPUnit 9.x patterns (PHP 7.4 era).
 * PHP 8+ / PHPUnit 10+ introduced attribute-based annotations.
 */
class InventoryApiTest extends TestCase
{
    /** @var InventoryApi */
    private $api;

    // PHP 7.4: setUp() return type is void — no change needed but
    // PHPUnit 10 deprecates docblock annotations in favour of attributes
    protected function setUp(): void
    {
        $this->api = new InventoryApi('inventory-test', 'us-east-1', 100);
    }

    // ── InventoryApi tests ────────────────────────────────────────────────────

    /**
     * @test
     */
    public function it_creates_an_item_successfully(): void
    {
        $response = $this->api->createItem([
            'name'     => 'Widget A',
            'sku'      => 'WGT-001',
            'quantity' => 10,
            'status'   => 'active',
        ]);

        $this->assertEquals(201, $response['statusCode']);
        $this->assertEquals('Widget A', $response['body']['name']);
        $this->assertEquals('WGT-001', $response['body']['sku']);
        $this->assertEquals(10, $response['body']['quantity']);
        $this->assertArrayHasKey('id', $response['body']);
    }

    /**
     * @test
     */
    public function it_returns_400_when_name_missing(): void
    {
        $response = $this->api->createItem(['sku' => 'WGT-002']);

        $this->assertEquals(400, $response['statusCode']);
        $this->assertArrayHasKey('error', $response['body']);
    }

    /**
     * @test
     */
    public function it_returns_400_when_sku_missing(): void
    {
        $response = $this->api->createItem(['name' => 'Widget B']);

        $this->assertEquals(400, $response['statusCode']);
    }

    /**
     * @test
     */
    public function it_gets_an_item_by_id(): void
    {
        $created = $this->api->createItem(['name' => 'Widget C', 'sku' => 'WGT-003']);
        $id      = $created['body']['id'];

        $response = $this->api->getItem($id);

        $this->assertEquals(200, $response['statusCode']);
        $this->assertEquals($id, $response['body']['id']);
    }

    /**
     * @test
     */
    public function it_returns_404_for_unknown_item(): void
    {
        $response = $this->api->getItem('non-existent-id');

        $this->assertEquals(404, $response['statusCode']);
    }

    /**
     * @test
     */
    public function it_lists_all_items(): void
    {
        $this->api->createItem(['name' => 'Widget D', 'sku' => 'WGT-004', 'status' => 'active']);
        $this->api->createItem(['name' => 'Widget E', 'sku' => 'WGT-005', 'status' => 'inactive']);

        $response = $this->api->listItems();

        $this->assertEquals(200, $response['statusCode']);
        $this->assertGreaterThanOrEqual(2, $response['body']['count']);
    }

    /**
     * @test
     */
    public function it_filters_items_by_status(): void
    {
        $this->api->createItem(['name' => 'Widget F', 'sku' => 'WGT-006', 'status' => 'active']);
        $this->api->createItem(['name' => 'Widget G', 'sku' => 'WGT-007', 'status' => 'archived']);

        $response = $this->api->listItems(['status' => 'archived']);

        $this->assertEquals(200, $response['statusCode']);
        foreach ($response['body']['items'] as $item) {
            $this->assertEquals('archived', $item['status']);
        }
    }

    /**
     * @test
     */
    public function it_updates_an_item(): void
    {
        $created = $this->api->createItem(['name' => 'Widget H', 'sku' => 'WGT-008', 'quantity' => 5]);
        $id      = $created['body']['id'];

        $response = $this->api->updateItem($id, ['quantity' => 50]);

        $this->assertEquals(200, $response['statusCode']);
        $this->assertEquals(50, $response['body']['quantity']);
        $this->assertNotNull($response['body']['updated_at']);
    }

    /**
     * @test
     */
    public function it_deletes_an_item(): void
    {
        $created = $this->api->createItem(['name' => 'Widget I', 'sku' => 'WGT-009']);
        $id      = $created['body']['id'];

        $deleteResponse = $this->api->deleteItem($id);
        $this->assertEquals(200, $deleteResponse['statusCode']);

        $getResponse = $this->api->getItem($id);
        $this->assertEquals(404, $getResponse['statusCode']);
    }

    /**
     * @test
     */
    public function it_returns_405_for_unsupported_method(): void
    {
        $response = $this->api->handleRequest('PATCH', '/items');

        $this->assertEquals(405, $response['statusCode']);
    }

    // ── Utils tests ───────────────────────────────────────────────────────────

    /**
     * @test
     */
    public function utils_toInt_converts_string_to_int(): void
    {
        $this->assertEquals(42, Utils::toInt('42'));
        $this->assertEquals(0, Utils::toInt('abc', 0));
        $this->assertEquals(7, Utils::toInt(7));
    }

    /**
     * @test
     */
    public function utils_interpolate_replaces_placeholders(): void
    {
        $result = Utils::interpolate('Hello {name}, you have {count} items', [
            'name'  => 'Michael',
            'count' => 3,
        ]);

        $this->assertEquals('Hello Michael, you have 3 items', $result);
    }

    /**
     * @test
     */
    public function utils_httpStatusText_returns_correct_text(): void
    {
        $this->assertEquals('OK', Utils::httpStatusText(200));
        $this->assertEquals('Not Found', Utils::httpStatusText(404));
        $this->assertEquals('Unknown', Utils::httpStatusText(999));
    }

    /**
     * @test
     */
    public function utils_pluck_extracts_keys(): void
    {
        $items  = [['id' => 'a', 'name' => 'X'], ['id' => 'b', 'name' => 'Y']];
        $result = Utils::pluck($items, 'id');

        $this->assertEquals(['a', 'b'], $result);
    }

    /**
     * @test
     */
    public function utils_paginate_returns_correct_slice(): void
    {
        $items  = range(1, 50);
        $result = Utils::paginate($items, 2, 10);

        $this->assertEquals(2, $result['page']);
        $this->assertEquals(10, count($result['items']));
        $this->assertEquals(50, $result['total']);
        $this->assertTrue($result['has_more']);
    }

    /**
     * @test
     */
    public function utils_validate_catches_required_fields(): void
    {
        $errors = Utils::validate(['name' => ''], ['name' => 'required', 'sku' => 'required']);

        $this->assertCount(2, $errors);
    }

    /**
     * @test
     */
    public function utils_arrayGet_navigates_nested_array(): void
    {
        $data = ['user' => ['address' => ['city' => 'Edinburgh']]];

        $this->assertEquals('Edinburgh', Utils::arrayGet($data, 'user.address.city'));
        $this->assertEquals('default', Utils::arrayGet($data, 'user.phone', 'default'));
    }
}
