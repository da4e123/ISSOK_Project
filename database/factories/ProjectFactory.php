<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Enums\WorkLogStatus;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'name' => fake()->unique()->company(),
            'status' => fake()->randomElement([
                ProjectStatus::ACTIVE->value,
                ProjectStatus::FINISHED->value,
                ProjectStatus::ARCHIVED->value,
            ]),
            'description' => fake()->sentence(),
            'start_date' => fake()->date(),
            'end_date' => fake()->optional()->date(),
        ];
    }
}
