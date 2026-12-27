<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'product_id' => Product::factory(),
            'quantity' => fake()->numberBetween(1, 10),
        ];
    }

    /**
     * Fill in the product price and subtotal once the product is known.
     */
    public function configure(): static
    {
        return $this->afterMaking(function (OrderItem $item) {
            $product = Product::find($item->product_id);

            if (is_null($item->price)) {
                $item->price = $product?->price ?? 0;
            }

            if (is_null($item->subtotal)) {
                $item->subtotal = $item->quantity * $item->price;
            }
        });
    }
}
