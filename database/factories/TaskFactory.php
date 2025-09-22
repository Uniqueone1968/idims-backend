<?php

namespace Database\Factories;

use App\Models\Opportunity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['Qualified', 'Pending', 'Disqualified'];

        return [
            'opportunity_id' => Opportunity::factory(),
            'sales_person_name' => $this->faker->name,
            'order_value' => $this->faker->optional()->randomFloat(2, 1000, 100000),
            'buying_plan' => $this->faker->optional()->date(),
            'decision_maker_name' => $this->faker->optional()->name,
            'mobile' => $this->faker->optional()->phoneNumber,
            'email' => $this->faker->optional()->safeEmail,
            'lead_status' => $this->faker->optional()->randomElement($statuses),
            'file_path' => $this->faker->optional()->filePath(),
        ];
    }
}
