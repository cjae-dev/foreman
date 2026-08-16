<?php

namespace Database\Factories;

use App\Models\Organization;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'name' => fake()->randomElement([
                'Client Portal Redesign',
                'CRM Migration',
                'Internal Operations Hub',
                'Q4 Campaign Website',
            ]),
            'description' => fake()->sentence(14),
            'status' => Project::STATUS_ACTIVE,
            'created_by' => User::factory(),
        ];
    }
}
