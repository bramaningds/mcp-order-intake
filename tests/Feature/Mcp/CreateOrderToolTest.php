<?php

namespace Tests\Feature\Mcp;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class CreateOrderToolTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_order_with_server_calculated_prices_and_creates_new_customer(): void
    {
        $existingCustomer = Customer::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '628123456789',
        ]);

        $coffee = Product::factory()->create(['name' => 'Kopi Arabika', 'price' => 25_000]);
        $tea = Product::factory()->create(['name' => 'Teh Hijau', 'price' => 15_000]);

        $before = now()->subSecond();

        $result = $this->callTool('create_order', [
            'customer_name' => '  Budi Santoso  ',
            'phone' => ' 08123456789 ',
            'items' => [
                ['product_id' => $coffee->id, 'quantity' => 2, 'price' => 1, 'subtotal' => 1],
                ['product_id' => $tea->id, 'quantity' => 3],
            ],
            'total' => 1,
        ]);

        $after = now()->addSecond();

        $this->assertFalse($result['isError']);

        $order = Order::query()->sole();

        $this->assertSame($order->id, $result['data']['order_number']);
        $this->assertSame(['name' => 'Budi Santoso', 'phone' => '628123456789'], $result['data']['customer']);
        $this->assertSame($coffee->id, $result['data']['items'][0]['product_id']);
        $this->assertSame('Kopi Arabika', $result['data']['items'][0]['name']);
        $this->assertSame(25_000, $result['data']['items'][0]['price']);
        $this->assertSame(2, $result['data']['items'][0]['quantity']);
        $this->assertSame(50_000, $result['data']['items'][0]['subtotal']);
        $this->assertSame('Teh Hijau', $result['data']['items'][1]['name']);
        $this->assertSame(15_000, $result['data']['items'][1]['price']);
        $this->assertSame(3, $result['data']['items'][1]['quantity']);
        $this->assertSame(45_000, $result['data']['items'][1]['subtotal']);
        $this->assertEquals(95_000, $result['data']['total']);
        $this->assertSame($order->ordered_at->toIso8601String(), $result['data']['ordered_at']);

        // Setiap order membuat customer baru; customer lama tidak diubah.
        $this->assertSame(2, Customer::count());

        $existingCustomer->refresh();
        $this->assertSame('Budi Santoso', $existingCustomer->name);
        $this->assertSame('628123456789', $existingCustomer->phone);
        $this->assertSame('budi@example.com', $existingCustomer->email);

        $newCustomer = Customer::query()->whereKeyNot($existingCustomer->id)->sole();
        $this->assertSame('Budi Santoso', $newCustomer->name);
        $this->assertSame('628123456789', $newCustomer->phone);
        $this->assertNull($newCustomer->email);

        $this->assertSame(1, Order::count());
        $this->assertSame($newCustomer->id, $order->customer_id);
        $this->assertEquals(95_000, $order->total);
        $this->assertNotNull($order->ordered_at);
        $this->assertTrue($order->ordered_at->between($before, $after));

        $this->assertSame(2, OrderItem::count());
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $coffee->id,
            'quantity' => 2,
            'price' => 25_000,
            'subtotal' => 50_000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $tea->id,
            'quantity' => 3,
            'price' => 15_000,
            'subtotal' => 45_000,
        ]);
    }

    public function test_saves_trimmed_notes_and_returns_them(): void
    {
        $product = Product::factory()->create(['price' => 10_000]);

        $result = $this->callTool('create_order', [
            'customer_name' => 'Budi Santoso',
            'phone' => '08123456789',
            'notes' => '  Tanpa gula, bungkus terpisah  ',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ]);

        $this->assertFalse($result['isError']);
        $this->assertSame('Tanpa gula, bungkus terpisah', $result['data']['notes']);

        $order = Order::query()->sole();
        $this->assertSame('Tanpa gula, bungkus terpisah', $order->notes);
    }

    public function test_notes_are_optional_and_blank_notes_are_saved_as_null(): void
    {
        $product = Product::factory()->create(['price' => 10_000]);

        $withoutNotes = $this->callTool('create_order', [
            'customer_name' => 'Budi Santoso',
            'phone' => '08123456789',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ]);

        $this->assertFalse($withoutNotes['isError']);
        $this->assertArrayHasKey('notes', $withoutNotes['data']);
        $this->assertNull($withoutNotes['data']['notes']);
        $this->assertNull(Order::query()->sole()->notes);

        $blankNotes = $this->callTool('create_order', [
            'customer_name' => 'Siti Aminah',
            'phone' => '081200000000',
            'notes' => '   ',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ]);

        $this->assertFalse($blankNotes['isError']);
        $this->assertNull($blankNotes['data']['notes']);
        $this->assertNull(Order::query()->latest('id')->first()->notes);
    }

    public function test_rejects_notes_longer_than_one_thousand_characters(): void
    {
        $product = Product::factory()->create(['price' => 10_000]);

        $result = $this->callTool('create_order', [
            'customer_name' => 'Budi Santoso',
            'phone' => '08123456789',
            'notes' => str_repeat('a', 1001),
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ]);

        $this->assertTrue($result['isError']);
        $this->assertStringContainsString('Catatan maksimal 1000 karakter.', $result['text']);

        $invalidType = $this->callTool('create_order', [
            'customer_name' => 'Budi Santoso',
            'phone' => '08123456789',
            'notes' => ['bukan teks'],
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ]);

        $this->assertTrue($invalidType['isError']);
        $this->assertStringContainsString('Catatan harus berupa teks.', $invalidType['text']);

        $this->assertSame(0, Customer::count());
        $this->assertSame(0, Order::count());
        $this->assertSame(0, OrderItem::count());
    }

    public function test_accepts_quantity_boundaries_one_and_one_hundred(): void
    {
        $first = Product::factory()->create(['price' => 10_000]);
        $second = Product::factory()->create(['price' => 2_000]);

        $result = $this->callTool('create_order', [
            'customer_name' => 'Siti Aminah',
            'phone' => '081200000000',
            'items' => [
                ['product_id' => $first->id, 'quantity' => 1],
                ['product_id' => $second->id, 'quantity' => 100],
            ],
        ]);

        $this->assertFalse($result['isError']);
        $this->assertSame(10_000, $result['data']['items'][0]['subtotal']);
        $this->assertSame(200_000, $result['data']['items'][1]['subtotal']);
        $this->assertEquals(210_000, $result['data']['total']);
    }

    public function test_rejects_invalid_quantities_without_saving_anything(): void
    {
        $product = Product::factory()->create(['price' => 10_000]);
        $invalidQuantities = [
            [0, 'Jumlah produk minimal 1.'],
            [-1, 'Jumlah produk minimal 1.'],
            [101, 'Jumlah produk maksimal 100.'],
            [1.5, 'Jumlah produk harus berupa bilangan bulat.'],
            ['dua', 'Jumlah produk harus berupa bilangan bulat.'],
        ];

        foreach ($invalidQuantities as [$quantity, $expectedMessage]) {
            $result = $this->callTool('create_order', [
                'customer_name' => 'Budi Santoso',
                'phone' => '08123456789',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => $quantity],
                ],
            ]);

            $this->assertTrue($result['isError'], 'Quantity tidak valid seharusnya ditolak: '.var_export($quantity, true));
            $this->assertStringContainsString($expectedMessage, $result['text']);
        }

        $this->assertSame(0, Customer::count());
        $this->assertSame(0, Order::count());
        $this->assertSame(0, OrderItem::count());
    }

    public function test_validates_required_fields_and_existing_product(): void
    {
        $product = Product::factory()->create();

        $empty = $this->callTool('create_order', []);

        $this->assertTrue($empty['isError']);
        $this->assertStringContainsString('Nama pelanggan wajib diisi.', $empty['text']);
        $this->assertStringContainsString('Nomor telepon wajib diisi.', $empty['text']);
        $this->assertStringContainsString('Daftar item pesanan wajib diisi.', $empty['text']);

        $blankName = $this->callTool('create_order', [
            'customer_name' => '   ',
            'phone' => '08123456789',
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ]);

        $this->assertTrue($blankName['isError']);
        $this->assertStringContainsString('Nama pelanggan wajib diisi.', $blankName['text']);

        $noItems = $this->callTool('create_order', [
            'customer_name' => 'Budi Santoso',
            'phone' => '08123456789',
            'items' => [],
        ]);

        $this->assertTrue($noItems['isError']);
        $this->assertStringContainsString('Pesanan harus berisi minimal satu item.', $noItems['text']);

        $missingProduct = $this->callTool('create_order', [
            'customer_name' => 'Budi Santoso',
            'phone' => '08123456789',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
                ['product_id' => 999_999, 'quantity' => 1],
            ],
        ]);

        $this->assertTrue($missingProduct['isError']);
        $this->assertStringContainsString('Produk yang dipilih tidak ditemukan.', $missingProduct['text']);

        $this->assertSame(0, Customer::count());
        $this->assertSame(0, Order::count());
        $this->assertSame(0, OrderItem::count());
    }

    public function test_rolls_back_customer_and_order_when_saving_item_fails(): void
    {
        $product = Product::factory()->create(['price' => 10_000]);

        OrderItem::creating(static function (): void {
            throw new RuntimeException('Simulasi gagal simpan item.');
        });

        try {
            app(OrderService::class)->createOrder('Budi Santoso', '08123456789', [
                ['product_id' => $product->id, 'quantity' => 1],
            ]);

            $this->fail('Penyimpanan item seharusnya melempar exception.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulasi gagal simpan item.', $exception->getMessage());
        } finally {
            OrderItem::flushEventListeners();
        }

        $this->assertSame(0, Customer::count());
        $this->assertSame(0, Order::count());
        $this->assertSame(0, OrderItem::count());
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
