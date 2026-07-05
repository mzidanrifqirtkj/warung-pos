<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'sku' => fake()->unique()->bothify('SKU-####-??'),
            'selling_price' => fake()->numberBetween(1000, 100000),
            'cost_price' => fake()->numberBetween(500, 50000),
            'stock' => fake()->numberBetween(0, 500),
            'min_stock' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
