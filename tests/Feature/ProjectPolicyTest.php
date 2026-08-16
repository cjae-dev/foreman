<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_viewer_can_read_project_but_cannot_create_or_edit_projects(): void
    {
        $viewer = User::factory()->create();
        $admin = User::factory()->create();
        $organization = Organization::factory()->create();
        $organization->users()->attach($viewer->id, ['role' => 'viewer', 'joined_at' => now()]);
        $organization->users()->attach($admin->id, ['role' => 'admin', 'joined_at' => now()]);
        $viewer->update(['current_organization_id' => $organization->id]);

        $project = Project::create([
            'organization_id' => $organization->id,
            'name' => 'Readable Project',
            'status' => Project::STATUS_ACTIVE,
            'created_by' => $admin->id,
        ]);
        $project->members()->attach([$viewer->id, $admin->id]);

        $this->actingAs($viewer)
            ->withSession(['current_organization_id' => $organization->id])
            ->get(route('projects.show', $project))
            ->assertOk();

        $this->actingAs($viewer)
            ->withSession(['current_organization_id' => $organization->id])
            ->post(route('projects.store'), [
                'name' => 'Viewer should not create this',
                'description' => '',
                'status' => Project::STATUS_ACTIVE,
            ])
            ->assertForbidden();
    }

    public function test_member_cannot_open_same_organization_project_without_project_access(): void
    {
        $member = User::factory()->create();
        $otherMember = User::factory()->create();
        $organization = Organization::factory()->create();
        $organization->users()->attach($member->id, ['role' => 'member', 'joined_at' => now()]);
        $organization->users()->attach($otherMember->id, ['role' => 'member', 'joined_at' => now()]);
        $member->update(['current_organization_id' => $organization->id]);

        $project = Project::create([
            'organization_id' => $organization->id,
            'name' => 'Restricted Project',
            'status' => Project::STATUS_ACTIVE,
            'created_by' => $otherMember->id,
        ]);
        $project->members()->attach($otherMember->id);

        $this->actingAs($member)
            ->withSession(['current_organization_id' => $organization->id])
            ->get(route('projects.show', $project))
            ->assertForbidden();
    }

    public function test_member_can_create_project_inside_current_organization(): void
    {
        $member = User::factory()->create();
        $organization = Organization::factory()->create();
        $organization->users()->attach($member->id, ['role' => 'member', 'joined_at' => now()]);
        $member->update(['current_organization_id' => $organization->id]);

        $this->actingAs($member)
            ->withSession(['current_organization_id' => $organization->id])
            ->post(route('projects.store'), [
                'name' => 'Member Project',
                'description' => 'Created through the policy-protected controller.',
                'status' => Project::STATUS_ACTIVE,
                'members' => [$member->id],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('projects', [
            'organization_id' => $organization->id,
            'name' => 'Member Project',
        ]);
    }
}
