<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Account>
 */
class AccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['asset', 'liability', 'equity', 'revenue', 'expense'];
        
        return [
            'name' => fake()->company() . ' Account',
            'account_number' => fake()->unique()->numerify('####-####'),
            'type' => fake()->randomElement($types),
            'balance' => fake()->randomFloat(2, 0, 100000),
            'description' => fake()->sentence(),
            'is_active' => fake()->boolean(90),
        ];
    }

    /**
     * Indicate that the account is an asset account.
     */
    public function asset(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'asset',
            'name' => fake()->randomElement(['Cash', 'Bank', 'Inventory', 'Equipment']),
            'balance' => fake()->randomFloat(2, 1000, 50000),
        ]);
    }

    /**
     * Indicate that the account is a revenue account.
     */
    public function revenue(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'revenue',
            'name' => fake()->randomElement(['Sales Revenue', 'Service Revenue', 'Interest Income']),
            'balance' => fake()->randomFloat(2, 10000, 100000),
        ]);
    }

    /**
     * Indicate that the account is an expense account.
     */
    public function expense(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'expense',
            'name' => fake()->randomElement(['Office Supplies', 'Rent Expense', 'Utilities', 'Marketing']),
            'balance' => fake()->randomFloat(2, 500, 10000),
        ]);
    }
}