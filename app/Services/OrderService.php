<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Create a new customer, order, and order items in a single transaction.
     *
     * @param  array<int, array{product_id: int|string, quantity: int|string}>  $items
     */
    public function createOrder(string $customerName, string $phone, array $items, ?string $notes = null): Order
    {
        $notes = $notes !== null ? trim($notes) : null;
        $notes = $notes === '' ? null : $notes;

        return DB::transaction(function () use ($customerName, $phone, $items, $notes): Order {
            $productIds = array_map(
                fn (array $item): int => (int) $item['product_id'],
                $items,
            );

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            $lineItems = [];
            $total = 0;

            foreach ($items as $item) {
                $productId = (int) $item['product_id'];
                $product = $products->get($productId);

                if (! $product instanceof Product) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk dengan ID '.$productId.' tidak ditemukan.',
                    ]);
                }

                $quantity = (int) $item['quantity'];
                $price = (int) $product->price;
                $subtotal = $price * $quantity;

                $lineItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];

                $total += $subtotal;
            }

            $customer = Customer::create([
                'name' => $customerName,
                'phone' => Customer::normalizePhone($phone),
            ]);

            $order = Order::create([
                'customer_id' => $customer->id,
                'total' => $total,
                'notes' => $notes,
                'ordered_at' => now(),
            ]);

            foreach ($lineItems as $lineItem) {
                $order->items()->create($lineItem);
            }

            return $order->load(['customer', 'items.product']);
        });
    }
}
