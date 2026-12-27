<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the order items table and recalculate each order's total.
     */
    public function run(): void
    {
        $orders = Order::all();

        if ($orders->isEmpty()) {
            $customers = Customer::all();

            if ($customers->isEmpty()) {
                $customers = Customer::factory(5)->create();
            }

            $orders = Order::factory(20)
                ->recycle($customers)
                ->create();
        }

        $products = Product::all();

        if ($products->isEmpty()) {
            $products = Product::factory(10)->create();
        }

        foreach ($orders as $order) {
            $items = OrderItem::factory(fake()->numberBetween(1, 5))
                ->recycle($products)
                ->create(['order_id' => $order->id]);

            $order->update([
                'total' => $items->sum('subtotal'),
            ]);
        }
    }
}
