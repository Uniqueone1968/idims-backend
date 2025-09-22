<?php

namespace Database\Factories;

use App\Models\Opportunity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DecisionMaker>
 */
class DecisionMakerFactory extends Factory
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
            'name' => $this->faker->name,
            'email' => $this->faker->optional()->safeEmail,
            'mobile'=> $this->faker->optional()->phoneNumber,
        ];
    }
}
