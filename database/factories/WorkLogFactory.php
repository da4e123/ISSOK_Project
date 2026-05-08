<?php

namespace Database\Factories;

use App\Enums\WorkLogStatus;
use App\Models\WorkLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkLog>
 */
class WorkLogFactory extends Factory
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
            'user_id' => \App\Models\User::factory(),
            'project_id' => \App\Models\Project::factory(),
            'date' => fake()->date(),
            'hours' => fake()->randomFloat(2, 1, 8),
            'description' => fake()->sentence(),
            'status' => fake()->randomElement([
                WorkLogStatus::PENDING->value,
                WorkLogStatus::APPROVED->value,
                WorkLogStatus::REJECTED->value,
            ]),
            'approved_by' => null,
        ];
    }
}
