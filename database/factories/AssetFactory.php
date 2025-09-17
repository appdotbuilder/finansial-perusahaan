<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Asset>
 */
class AssetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $purchasePrice = fake()->randomFloat(2, 10000000, 1000000000); // 10M to 1B IDR
        $usefulLife = fake()->numberBetween(3, 20);
        $purchaseDate = fake()->dateTimeBetween('-5 years', 'now');
        
        // Calculate depreciation
        $yearsOwned = now()->diffInYears($purchaseDate);
        $annualDepreciation = $purchasePrice / $usefulLife;
        $accumulatedDepreciation = min($annualDepreciation * $yearsOwned, $purchasePrice);
        $currentValue = $purchasePrice - $accumulatedDepreciation;
        
        return [
            'name' => fake()->randomElement(['Office Equipment', 'Computer Set', 'Furniture', 'Vehicle']) . ' - ' . fake()->word(),
            'asset_code' => fake()->unique()->bothify('AST-####'),
            'category' => fake()->randomElement(['equipment', 'furniture', 'vehicle', 'computer', 'software']),
            'purchase_price' => $purchasePrice,
            'purchase_date' => $purchaseDate,
            'useful_life_years' => $usefulLife,
            'depreciation_method' => fake()->randomElement(['straight_line', 'declining_balance']),
            'accumulated_depreciation' => $accumulatedDepreciation,
            'current_value' => $currentValue,
            'description' => fake()->sentence(),
            'location' => fake()->randomElement(['Jakarta Office', 'Bandung Office', 'Surabaya Office', 'Warehouse']),
            'status' => fake()->randomElement(['active', 'disposed', 'sold']),
        ];
    }

    /**
     * Indicate that the asset is newly purchased.
     */
    public function newAsset(): static
    {
        return $this->state(fn (array $attributes) => [
            'purchase_date' => now()->subMonths(fake()->numberBetween(1, 6)),
            'accumulated_depreciation' => 0,
            'current_value' => $attributes['purchase_price'],
            'status' => 'active',
        ]);
    }

    /**
     * Indicate that the asset is fully depreciated.
     */
    public function fullyDepreciated(): static
    {
        return $this->state(fn (array $attributes) => [
            'accumulated_depreciation' => $attributes['purchase_price'],
            'current_value' => 0,
        ]);
    }
}