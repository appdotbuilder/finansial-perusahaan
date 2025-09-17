<?php

namespace Database\Factories;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $amount = fake()->randomFloat(2, 10, 5000);
        
        return [
            'reference_number' => 'TXN-' . fake()->unique()->numerify('######'),
            'transaction_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'description' => fake()->sentence(),
            'amount' => $amount,
            'type' => fake()->randomElement(['income', 'expense', 'transfer']),
            'debit_account_id' => Account::factory(),
            'credit_account_id' => Account::factory(),
            'created_by' => User::factory(),
            'notes' => fake()->optional()->paragraph(),
        ];
    }

    /**
     * Indicate that the transaction is an income transaction.
     */
    public function income(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'income',
            'description' => 'Payment received from ' . fake()->company(),
            'amount' => fake()->randomFloat(2, 100, 10000),
        ]);
    }

    /**
     * Indicate that the transaction is an expense transaction.
     */
    public function expense(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'expense',
            'description' => 'Payment for ' . fake()->words(3, true),
            'amount' => fake()->randomFloat(2, 50, 2000),
        ]);
    }
}