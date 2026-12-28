<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('6281#########'),
        ];
    }

    /**
     * Indicate that the customer has no contact details.
     */
    public function withoutContact(): static
    {
        return $this->state(fn (array $attributes) => [
            'email' => null,
            'phone' => null,
        ]);
    }
}
