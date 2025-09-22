<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\ActivityReport;
use App\Models\Customer;
use App\Models\DecisionMaker;
use App\Models\Opportunity;
use App\Models\Product;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Create customers with Opportunity
        Customer::factory(10)
            ->has(
                Opportunity::factory(3)
                    ->has(DecisionMaker::factory(2))
                    ->has(Product::factory(2))
                    ->has(ActivityReport::factory(2))
                    ->has(Task::factory(2))
            )
            ->create();
    }
}
