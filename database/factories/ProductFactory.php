<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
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
            'slug' => fn(array $attributes) => Str::slug($attributes['name']),
            'description' =>fake()->sentence(),
            'price' =>fake()->randomFloat(),
            'stock' =>fake()->randomNumber(),
            'category_id' =>fake()->numberBetween(1,10)
        ];
    }
}
