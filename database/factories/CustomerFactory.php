<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

final class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'name'         => fake()->name(),
            'email'        => fake()->unique()->safeEmail(),
            'phone'        => fake()->phoneNumber(),
            'address'      => fake()->address(),
            'credit_limit' => fake()->randomFloat(2, 0, 10_000_000),
            'points'       => fake()->numberBetween(0, 1000),
        ];
    }
}
