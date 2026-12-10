<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'BRG-'.str_pad((string) fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'name' => fake()->unique()->words(3, true),
            'category_id' => Category::factory(),
            'supplier_id' => Supplier::factory(),
            'location_id' => Location::factory(),
            'unit' => fake()->randomElement(['pcs', 'box', 'rim', 'unit']),
            'stock' => fake()->numberBetween(0, 100),
            'minimum_stock' => fake()->numberBetween(0, 20),
            'description' => fake()->optional()->sentence(),
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => 2,
            'minimum_stock' => 5,
        ]);
    }
}
