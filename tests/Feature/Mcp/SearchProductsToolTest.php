<?php

namespace Tests\Feature\Mcp;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchProductsToolTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_at_most_20_products_when_keyword_is_omitted(): void
    {
        Product::factory()
            ->count(25)
            ->sequence(fn ($sequence) => [
                'name' => sprintf('Produk %02d', $sequence->index + 1),
                'price' => 1_000 * ($sequence->index + 1),
            ])
            ->create();

        $result = $this->callTool('search_products', []);

        $this->assertFalse($result['isError']);
        $this->assertNull($result['data']['keyword']);
        $this->assertSame(20, $result['data']['count']);
        $this->assertCount(20, $result['data']['products']);
        $this->assertSame(['id', 'name', 'price'], array_keys($result['data']['products'][0]));
        $this->assertSame('Produk 01', $result['data']['products'][0]['name']);
        $this->assertSame(1_000, $result['data']['products'][0]['price']);
        $this->assertNotContains('Produk 25', array_column($result['data']['products'], 'name'));
    }

    public function test_filters_products_by_trimmed_keyword(): void
    {
        $coffee = Product::factory()->create(['name' => 'Kopi Arabika', 'price' => 25_000]);
        Product::factory()->create(['name' => 'Teh Hijau', 'price' => 15_000]);

        $result = $this->callTool('search_products', ['keyword' => '  Kopi  ']);

        $this->assertFalse($result['isError']);
        $this->assertSame('Kopi', $result['data']['keyword']);
        $this->assertSame(1, $result['data']['count']);
        $this->assertSame([
            ['id' => $coffee->id, 'name' => 'Kopi Arabika', 'price' => 25_000],
        ], $result['data']['products']);

        $empty = $this->callTool('search_products', ['keyword' => 'tidak ada di katalog']);

        $this->assertFalse($empty['isError']);
        $this->assertSame(0, $empty['data']['count']);
        $this->assertSame([], $empty['data']['products']);
    }

    public function test_validates_keyword_type_and_length(): void
    {
        $invalidType = $this->callTool('search_products', ['keyword' => ['kopi']]);

        $this->assertTrue($invalidType['isError']);
        $this->assertStringContainsString('Kata kunci harus berupa teks.', $invalidType['text']);

        $tooLong = $this->callTool('search_products', ['keyword' => str_repeat('a', 101)]);

        $this->assertTrue($tooLong['isError']);
        $this->assertStringContainsString('Kata kunci maksimal 100 karakter.', $tooLong['text']);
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
