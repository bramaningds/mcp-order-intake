<?php

namespace Tests\Feature\Mcp;

use App\Mcp\Servers\ShopServer;
use App\Mcp\Tools\CreateOrder;
use App\Mcp\Tools\GetProduct;
use App\Mcp\Tools\SearchProducts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopServerTest extends TestCase
{
    use RefreshDatabase;

    public function test_server_registers_the_three_expected_tools(): void
    {
        ShopServer::tools()->assertRegistered([
            SearchProducts::class,
            GetProduct::class,
            CreateOrder::class,
        ]);

        $response = $this->postJson('/mcp/shop', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/list',
        ]);

        $response->assertOk();

        $tools = collect($response->json('result.tools'));

        $this->assertSame(
            ['search_products', 'get_product', 'create_order'],
            $tools->pluck('name')->all(),
        );

        $searchSchema = $tools->firstWhere('name', 'search_products')['inputSchema'];
        $this->assertArrayHasKey('keyword', $searchSchema['properties']);
        $this->assertNotContains('keyword', $searchSchema['required'] ?? []);

        $createSchema = $tools->firstWhere('name', 'create_order')['inputSchema'];
        $this->assertSame(
            ['customer_name', 'phone', 'items'],
            $createSchema['required'],
        );
        $itemSchema = $createSchema['properties']['items']['items'];
        $this->assertSame(['product_id', 'quantity'], $itemSchema['required']);
        $this->assertSame(1, $itemSchema['properties']['quantity']['minimum']);
        $this->assertSame(100, $itemSchema['properties']['quantity']['maximum']);
    }

    public function test_endpoint_is_public_and_exposes_indonesian_instructions(): void
    {
        $response = $this->postJson('/mcp/shop', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'initialize',
            'params' => [
                'protocolVersion' => '2025-06-18',
                'capabilities' => [],
                'clientInfo' => ['name' => 'phpunit', 'version' => '1.0.0'],
            ],
        ]);

        $response->assertOk();
        $this->assertSame('Toko Online', $response->json('result.serverInfo.name'));

        $instructions = (string) $response->json('result.instructions');

        $this->assertStringContainsString('bahasa Indonesia', $instructions);
        $this->assertStringContainsString('search_products', $instructions);
        $this->assertStringContainsString('get_product', $instructions);
        $this->assertStringContainsString('minta nama pelanggan dan nomor telepon', $instructions);
        $this->assertStringContainsString('konfirmasi eksplisit', $instructions);
        $this->assertStringContainsString('Jangan memanggil `create_order` sebelum pelanggan mengonfirmasi.', $instructions);
        $this->assertStringContainsString('Jangan menjanjikan pembayaran', $instructions);
        $this->assertStringContainsString('pembayaran belum tersedia', $instructions);
    }

    public function test_rate_limit_rejects_requests_after_sixty_per_minute(): void
    {
        $payload = [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'initialize',
            'params' => [
                'protocolVersion' => '2025-06-18',
                'capabilities' => [],
                'clientInfo' => ['name' => 'phpunit', 'version' => '1.0.0'],
            ],
        ];

        for ($attempt = 1; $attempt <= 60; $attempt++) {
            $this->postJson('/mcp/shop', $payload)->assertOk();
        }

        $this->postJson('/mcp/shop', $payload)->assertStatus(429);
    }
}
