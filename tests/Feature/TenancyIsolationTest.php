<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenancyIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_view_another_organizations_project_by_guessing_its_id(): void
    {
        [$userA, $organizationA] = $this->organizationUser('admin');
        [$userB, $organizationB] = $this->organizationUser('admin');

        $projectB = Project::create([
            'organization_id' => $organizationB->id,
            'name' => 'Private Project B',
            'status' => Project::STATUS_ACTIVE,
            'created_by' => $userB->id,
        ]);
        $projectB->members()->attach($userB->id);

        $response = $this->actingAs($userA)
            ->withSession(['current_organization_id' => $organizationA->id])
            ->get(route('projects.show', $projectB));

        $response->assertNotFound();
    }

    public function test_user_cannot_edit_another_organizations_task_by_guessing_ids(): void
    {
        [$userA, $organizationA] = $this->organizationUser('admin');
        [$userB, $organizationB] = $this->organizationUser('admin');

        $projectB = Project::create([
            'organization_id' => $organizationB->id,
            'name' => 'Org B Project',
            'status' => Project::STATUS_ACTIVE,
            'created_by' => $userB->id,
        ]);
        $projectB->members()->attach($userB->id);

        $taskB = Task::create([
            'organization_id' => $organizationB->id,
            'project_id' => $projectB->id,
            'title' => 'Confidential task',
            'status' => Task::STATUS_TODO,
            'priority' => Task::PRIORITY_HIGH,
            'created_by' => $userB->id,
        ]);

        $response = $this->actingAs($userA)
            ->withSession(['current_organization_id' => $organizationA->id])
            ->patch(route('projects.tasks.update', [$projectB, $taskB]), [
                'title' => 'Tampered',
                'description' => null,
                'assignee_id' => null,
                'status' => Task::STATUS_DONE,
                'priority' => Task::PRIORITY_LOW,
                'due_date' => null,
            ]);

        $response->assertNotFound();
        $this->assertDatabaseHas('tasks', ['id' => $taskB->id, 'title' => 'Confidential task']);
    }

    private function organizationUser(string $role): array
    {
        $user = User::factory()->create();
        $organization = Organization::factory()->create();
        $organization->users()->attach($user->id, ['role' => $role, 'joined_at' => now()]);
        $user->update(['current_organization_id' => $organization->id]);

        return [$user, $organization];
    }
}
