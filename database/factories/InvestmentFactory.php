<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Investment>
 */
class InvestmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 1000);
        $purchasePrice = fake()->randomFloat(4, 1, 500);
        $currentPrice = fake()->randomFloat(4, $purchasePrice * 0.5, $purchasePrice * 2);
        $totalInvested = $quantity * $purchasePrice;
        $currentValue = $quantity * $currentPrice;
        
        return [
            'name' => fake()->company() . ' ' . fake()->randomElement(['Stock', 'Bond', 'Fund']),
            'type' => fake()->randomElement(['stocks', 'bonds', 'mutual_funds', 'real_estate', 'crypto']),
            'symbol' => fake()->optional()->lexify('????'),
            'quantity' => $quantity,
            'purchase_price' => $purchasePrice,
            'current_price' => $currentPrice,
            'purchase_date' => fake()->dateTimeBetween('-2 years', 'now'),
            'total_invested' => $totalInvested,
            'current_value' => $currentValue,
            'unrealized_gain_loss' => $currentValue - $totalInvested,
            'realized_gain_loss' => fake()->randomFloat(2, -1000, 1000),
            'notes' => fake()->optional()->sentence(),
            'managed_by' => User::factory(),
        ];
    }

    /**
     * Indicate that the investment is performing well.
     */
    public function profitable(): static
    {
        return $this->state(function (array $attributes) {
            $purchasePrice = $attributes['purchase_price'];
            $currentPrice = $purchasePrice * fake()->randomFloat(2, 1.1, 2.5);
            $quantity = $attributes['quantity'];
            $totalInvested = $quantity * $purchasePrice;
            $currentValue = $quantity * $currentPrice;
            
            return [
                'current_price' => $currentPrice,
                'current_value' => $currentValue,
                'unrealized_gain_loss' => $currentValue - $totalInvested,
            ];
        });
    }

    /**
     * Indicate that the investment is losing money.
     */
    public function unprofitable(): static
    {
        return $this->state(function (array $attributes) {
            $purchasePrice = $attributes['purchase_price'];
            $currentPrice = $purchasePrice * fake()->randomFloat(2, 0.3, 0.9);
            $quantity = $attributes['quantity'];
            $totalInvested = $quantity * $purchasePrice;
            $currentValue = $quantity * $currentPrice;
            
            return [
                'current_price' => $currentPrice,
                'current_value' => $currentValue,
                'unrealized_gain_loss' => $currentValue - $totalInvested,
            ];
        });
    }
}