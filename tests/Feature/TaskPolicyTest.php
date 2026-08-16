<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TaskPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_with_project_access_can_create_task(): void
    {
        Notification::fake();
        $member = User::factory()->create();
        $organization = Organization::factory()->create();
        $organization->users()->attach($member->id, ['role' => 'member', 'joined_at' => now()]);
        $member->update(['current_organization_id' => $organization->id]);

        $project = Project::create([
            'organization_id' => $organization->id,
            'name' => 'Delivery Project',
            'status' => Project::STATUS_ACTIVE,
            'created_by' => $member->id,
        ]);
        $project->members()->attach($member->id);

        $this->actingAs($member)
            ->withSession(['current_organization_id' => $organization->id])
            ->post(route('projects.tasks.store', $project), [
                'title' => 'Ship tenancy tests',
                'description' => 'Make the boundary test impossible to miss.',
                'assignee_id' => $member->id,
                'status' => Task::STATUS_TODO,
                'priority' => Task::PRIORITY_HIGH,
                'due_date' => now()->addDays(2)->toDateString(),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('tasks', [
            'organization_id' => $organization->id,
            'project_id' => $project->id,
            'title' => 'Ship tenancy tests',
        ]);
    }

    public function test_viewer_cannot_update_task(): void
    {
        $viewer = User::factory()->create();
        $admin = User::factory()->create();
        $organization = Organization::factory()->create();
        $organization->users()->attach($viewer->id, ['role' => 'viewer', 'joined_at' => now()]);
        $organization->users()->attach($admin->id, ['role' => 'admin', 'joined_at' => now()]);
        $viewer->update(['current_organization_id' => $organization->id]);

        $project = Project::create([
            'organization_id' => $organization->id,
            'name' => 'Read-only Project',
            'status' => Project::STATUS_ACTIVE,
            'created_by' => $admin->id,
        ]);
        $project->members()->attach([$viewer->id, $admin->id]);
        $task = Task::create([
            'organization_id' => $organization->id,
            'project_id' => $project->id,
            'title' => 'Protected task',
            'status' => Task::STATUS_TODO,
            'priority' => Task::PRIORITY_MEDIUM,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($viewer)
            ->withSession(['current_organization_id' => $organization->id])
            ->patch(route('projects.tasks.update', [$project, $task]), [
                'title' => 'Should fail',
                'description' => '',
                'assignee_id' => null,
                'status' => Task::STATUS_DONE,
                'priority' => Task::PRIORITY_LOW,
                'due_date' => null,
            ])
            ->assertForbidden();
    }
}
