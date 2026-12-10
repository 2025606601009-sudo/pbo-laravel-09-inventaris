<?php

namespace Database\Factories;

use App\Domain\Stock\StockMovementType;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 20);

        return [
            'item_id' => Item::factory(),
            'user_id' => User::factory(),
            'type' => StockMovementType::Inbound,
            'quantity' => $quantity,
            'stock_after' => $quantity,
            'moved_at' => today(),
            'note' => fake()->optional()->sentence(),
        ];
    }
}
