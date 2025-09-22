<?php

namespace Database\Factories;

use App\Models\Opportunity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ActivityReport>
 */
class ActivityReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['Qualified', 'Clarity Pending', 'Disqualified'];

        return [
            'opportunity_id' => Opportunity::factory(),
            'date' => $this->faker->date(),
            'status' => $this->faker->randomElement($statuses),
            'reason' => $this->faker->optional()->sentence,
        ];
    }
}
