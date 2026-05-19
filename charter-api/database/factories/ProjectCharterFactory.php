<?php

namespace Database\Factories;

use App\Models\ProjectCharter;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectCharterFactory extends Factory
{
    protected $model = ProjectCharter::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),

            'project_name' => fake()->sentence(3),

            'project_acronym' => strtoupper(
                fake()->lexify('???')
            ),

            'general_description' => fake()->paragraph(),

            'location' => fake()->city(),

            'duration' => fake()->numberBetween(1, 24) . ' meses',

            'product_definition' => fake()->paragraph(),

            'solution_architecture' => fake()->paragraph(),

            'project_phases' => fake()->paragraph(),

            'sponsor_requirements' => fake()->paragraph(),

            'client_requirements' => fake()->paragraph(),

            'functional_requirements' => fake()->paragraph(),

            'non_functional_requirements' => fake()->paragraph(),

            'quality_requirements' => fake()->paragraph(),

            'pm_name' => fake()->name(),

            'pm_reports_to' => fake()->name(),

            'pm_authority' => fake()->paragraph(),

            'pm_supervises' => fake()->paragraph(),

            'total_budget' => '$' . fake()->numberBetween(1000, 100000),

            'sponsor_name' => fake()->name(),

            'sponsor_company' => fake()->company(),

            'sponsor_position' => fake()->jobTitle(),

            'sponsor_date' => fake()->date(),

            'status' => 'submitted',
        ];
    }
}