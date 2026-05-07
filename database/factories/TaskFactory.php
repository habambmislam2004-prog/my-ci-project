<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    public function definition()
    {
        return [
            'project_id' => Project::inRandomOrder()->value('id'),
            'status_id' => Status::inRandomOrder()->value('id'),
            'title' => $this->faker->sentence,
            'priority' => rand(1,5),
            'due_date' => $this->faker->dateTimeBetween('+1 days', '+1 month'),
        ];
    }
}