<?php

namespace Database\Factories;

use App\Models\Organization;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'organization_id' => Organization::factory(),
            'title' => fake()->sentence(5),
            'description' => fake()->sentence(16),
            'assignee_id' => User::factory(),
            'status' => fake()->randomElement([Task::STATUS_TODO, Task::STATUS_IN_PROGRESS, Task::STATUS_DONE]),
            'priority' => fake()->randomElement([Task::PRIORITY_LOW, Task::PRIORITY_MEDIUM, Task::PRIORITY_HIGH]),
            'due_date' => fake()->dateTimeBetween('today', '+30 days'),
            'created_by' => User::factory(),
        ];
    }
}
