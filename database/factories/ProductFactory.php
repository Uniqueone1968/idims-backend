<?php

namespace Database\Factories;

use App\Models\Opportunity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
            'opportunity_id' => Opportunity::factory(),
            'name' => $this->faker->word,
            'make' => $this->faker->company,
            'model' => strtoupper($this->faker->bothify('MDL-###')),
            'quantity' => $this->faker->numberBetween(1, 50),
            'target_price' => $this->faker->optional()->randomFloat(2, 100, 5000),
        ];
    }
}
