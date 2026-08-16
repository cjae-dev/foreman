<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_dashboard_does_not_list_tasks_from_inaccessible_projects(): void
    {
        $member = User::factory()->create();
        $other = User::factory()->create();
        $organization = Organization::factory()->create();
        $organization->users()->attach($member->id, ['role' => 'member', 'joined_at' => now()]);
        $organization->users()->attach($other->id, ['role' => 'member', 'joined_at' => now()]);
        $member->update(['current_organization_id' => $organization->id]);

        $visibleProject = Project::create([
            'organization_id' => $organization->id,
            'name' => 'Visible Project',
            'status' => Project::STATUS_ACTIVE,
            'created_by' => $member->id,
        ]);
        $visibleProject->members()->attach($member->id);

        $hiddenProject = Project::create([
            'organization_id' => $organization->id,
            'name' => 'Hidden Project',
            'status' => Project::STATUS_ACTIVE,
            'created_by' => $other->id,
        ]);
        $hiddenProject->members()->attach($other->id);

        Task::create([
            'organization_id' => $organization->id,
            'project_id' => $visibleProject->id,
            'title' => 'Visible task title',
            'status' => Task::STATUS_TODO,
            'priority' => Task::PRIORITY_MEDIUM,
            'assignee_id' => $member->id,
            'created_by' => $member->id,
        ]);

        Task::create([
            'organization_id' => $organization->id,
            'project_id' => $hiddenProject->id,
            'title' => 'Hidden task title',
            'status' => Task::STATUS_TODO,
            'priority' => Task::PRIORITY_HIGH,
            'due_date' => now()->addDays(2),
            'created_by' => $other->id,
        ]);

        $this->actingAs($member)
            ->withSession(['current_organization_id' => $organization->id])
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Visible task title')
            ->assertDontSee('Hidden task title');
    }
}
