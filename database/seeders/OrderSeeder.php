<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the orders table.
     */
    public function run(): void
    {
        $customers = Customer::all();

        if ($customers->isEmpty()) {
            $customers = Customer::factory(5)->create();
        }

        Order::factory(20)
            ->recycle($customers)
            ->sequence(fn (): array => [
                'notes' => fake()->optional(0.4)->sentence(),
            ])
            ->create();
    }
}
