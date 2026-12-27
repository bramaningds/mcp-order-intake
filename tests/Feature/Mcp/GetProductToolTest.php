<?php

namespace Tests\Feature\Mcp;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GetProductToolTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_product_detail(): void
    {
        $product = Product::factory()->create([
            'name' => 'Kopi Arabika',
            'price' => 25_000,
        ]);

        $result = $this->callTool('get_product', ['product_id' => $product->id]);

        $this->assertFalse($result['isError']);
        $this->assertSame([
            'id' => $product->id,
            'name' => 'Kopi Arabika',
            'price' => 25_000,
        ], $result['data']);
    }

    public function test_returns_error_when_product_does_not_exist(): void
    {
        $result = $this->callTool('get_product', ['product_id' => 999_999]);

        $this->assertTrue($result['isError']);
        $this->assertStringContainsString('tidak ditemukan', $result['text']);
    }

    public function test_validates_product_id(): void
    {
        $missing = $this->callTool('get_product', []);

        $this->assertTrue($missing['isError']);
        $this->assertStringContainsString('ID produk wajib diisi.', $missing['text']);

        $notInteger = $this->callTool('get_product', ['product_id' => 'abc']);

        $this->assertTrue($notInteger['isError']);
        $this->assertStringContainsString('ID produk harus berupa bilangan bulat.', $notInteger['text']);

        $notPositive = $this->callTool('get_product', ['product_id' => 0]);

        $this->assertTrue($notPositive['isError']);
        $this->assertStringContainsString('ID produk tidak valid.', $notPositive['text']);
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array{isError: bool, data: array<string, mixed>|null, text: string}
     */
    private function callTool(string $name, array $arguments): array
    {
        $response = $this->postJson('/mcp/shop', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/call',
            'params' => [
                'name' => $name,
                'arguments' => $arguments,
            ],
        ]);

        $response->assertOk();

        $result = $response->json('result');
        $this->assertIsArray($result, 'Respons bukan hasil tools/call yang valid.');

        $text = (string) ($result['content'][0]['text'] ?? '');
        $isError = (bool) ($result['isError'] ?? false);
        $data = $isError ? null : json_decode($text, true);

        return [
            'isError' => $isError,
            'data' => is_array($data) ? $data : null,
            'text' => $text,
        ];
    }
}
