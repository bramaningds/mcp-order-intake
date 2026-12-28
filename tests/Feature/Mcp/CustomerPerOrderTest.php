<?php

namespace Tests\Feature\Mcp;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerPerOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_order_creates_a_new_customer_with_normalized_phone(): void
    {
        $product = Product::factory()->create(['price' => 10_000]);

        $orders = [
            ['customer_name' => 'Budi Santoso', 'phone' => '08123456789'],
            ['customer_name' => 'Nama Baru', 'phone' => '+62 812-3456-789'],
            ['customer_name' => 'Nama Lain', 'phone' => '628123456789'],
        ];

        foreach ($orders as $order) {
            $result = $this->callTool('create_order', [
                'customer_name' => $order['customer_name'],
                'phone' => $order['phone'],
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 1],
                ],
            ]);

            $this->assertFalse($result['isError']);
            $this->assertSame($order['customer_name'], $result['data']['customer']['name']);
            $this->assertSame('628123456789', $result['data']['customer']['phone']);
        }

        $this->assertSame(3, Customer::count());
        $this->assertSame(3, Order::count());

        $customers = Customer::query()->orderBy('id')->get();
        $this->assertSame(['Budi Santoso', 'Nama Baru', 'Nama Lain'], $customers->pluck('name')->all());
        $this->assertSame(['628123456789', '628123456789', '628123456789'], $customers->pluck('phone')->all());
        $this->assertSame([null, null, null], $customers->pluck('email')->all());

        $this->assertSame(
            $customers->pluck('id')->all(),
            Order::query()->orderBy('id')->pluck('customer_id')->all(),
        );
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
