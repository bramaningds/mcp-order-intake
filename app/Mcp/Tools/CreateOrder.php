<?php

namespace App\Mcp\Tools;

use App\Models\OrderItem;
use App\Services\OrderService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('create_order')]
#[Description('Membuat order baru untuk pelanggan baru. Harga, subtotal, total, dan waktu order dihitung oleh server dari database. Catatan pelanggan bersifat opsional. Panggil hanya setelah pelanggan mengonfirmasi rincian pesanan.')]
class CreateOrder extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request, OrderService $orders): Response
    {
        $request->merge([
            'customer_name' => is_string($request->get('customer_name')) ? trim($request->get('customer_name')) : $request->get('customer_name'),
            'phone' => is_string($request->get('phone')) ? trim($request->get('phone')) : $request->get('phone'),
            'notes' => is_string($request->get('notes')) ? trim($request->get('notes')) : $request->get('notes'),
        ]);

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'items' => ['present', 'array', 'min:1'],
            'items.*' => ['required', 'array'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'customer_name.string' => 'Nama pelanggan harus berupa teks.',
            'customer_name.max' => 'Nama pelanggan maksimal 255 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 255 karakter.',
            'items.present' => 'Daftar item pesanan wajib diisi.',
            'items.array' => 'Daftar item pesanan tidak valid.',
            'items.min' => 'Pesanan harus berisi minimal satu item.',
            'items.*.array' => 'Setiap item pesanan harus berupa objek.',
            'items.*.product_id.required' => 'ID produk wajib diisi untuk setiap item.',
            'items.*.product_id.integer' => 'ID produk harus berupa bilangan bulat.',
            'items.*.product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'items.*.quantity.required' => 'Jumlah produk wajib diisi untuk setiap item.',
            'items.*.quantity.integer' => 'Jumlah produk harus berupa bilangan bulat.',
            'items.*.quantity.min' => 'Jumlah produk minimal 1.',
            'items.*.quantity.max' => 'Jumlah produk maksimal 100.',
            'notes.string' => 'Catatan harus berupa teks.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $order = $orders->createOrder(
            $validated['customer_name'],
            $validated['phone'],
            $validated['items'],
            $validated['notes'] ?? null,
        );

        return Response::json([
            'order_number' => $order->id,
            'customer' => [
                'name' => $order->customer->name,
                'phone' => $order->customer->phone,
            ],
            'ordered_at' => $order->ordered_at->toIso8601String(),
            'notes' => $order->notes,
            'items' => $order->items
                ->map(fn (OrderItem $item): array => [
                    'product_id' => $item->product_id,
                    'name' => $item->product->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->subtotal,
                ])
                ->values()
                ->all(),
            'total' => $order->total,
        ]);
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'customer_name' => $schema->string()
                ->description('Nama pelanggan yang diberikan dan dikonfirmasi.')
                ->max(255)
                ->required(),
            'phone' => $schema->string()
                ->description('Nomor telepon pelanggan yang diberikan dan dikonfirmasi.')
                ->max(255)
                ->required(),
            'items' => $schema->array()
                ->description('Daftar item yang dipesan, minimal satu item.')
                ->items(
                    $schema->object([
                        'product_id' => $schema->integer()
                            ->description('ID produk dari hasil search_products atau get_product.')
                            ->min(1)
                            ->required(),
                        'quantity' => $schema->integer()
                            ->description('Jumlah produk, bilangan bulat 1 sampai 100.')
                            ->min(1)
                            ->max(100)
                            ->required(),
                    ])
                )
                ->min(1)
                ->required(),
            'notes' => $schema->string()
                ->description('Catatan tambahan dari pelanggan untuk pesanan ini, misalnya permintaan khusus. Opsional, maksimal 1000 karakter.')
                ->max(1000),
        ];
    }
}
