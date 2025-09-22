<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Opportunity>
 */
class OpportunityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = [
            'Inquiry Received',
            'Lead Acknowledgment',
            'Product Sourcing',
            'Price Shared',
            'Quotation Shared',
            'Follow Up',
            'Victory Stage'
        ];

        return [
            'customer_id' => Customer::factory(),
            'opportunity_code' => strtoupper($this->faker->bothify('OPP-###??')),
            'product_name' => $this->faker->word,
            'buying_plan' => $this->faker->optional()->date(),
            'order_value' => $this->faker->optional()->randomFloat(2, 1000, 100000),
            'status' => $this->faker->randomElement($statuses),
        ];
    }
}
