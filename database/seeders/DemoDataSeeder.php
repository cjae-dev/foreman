<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@demo.com'],
            ['name' => 'Alex Morgan', 'password' => Hash::make('password')]
        );

        $member = User::firstOrCreate(
            ['email' => 'member@demo.com'],
            ['name' => 'Sarah Chen', 'password' => Hash::make('password')]
        );

        $viewer = User::firstOrCreate(
            ['email' => 'viewer@demo.com'],
            ['name' => 'Daniel Cruz', 'password' => Hash::make('password')]
        );

        $consultant = User::firstOrCreate(
            ['email' => 'consultant@demo.com'],
            ['name' => 'Mika Santos', 'password' => Hash::make('password')]
        );

        $northstar = Organization::firstOrCreate(
            ['slug' => 'northstar-digital'],
            ['name' => 'Northstar Digital']
        );

        $atlas = Organization::firstOrCreate(
            ['slug' => 'atlas-studio'],
            ['name' => 'Atlas Studio']
        );

        $northstar->users()->syncWithoutDetaching([
            $admin->id => ['role' => 'admin', 'joined_at' => now()->subMonths(8)],
            $member->id => ['role' => 'member', 'joined_at' => now()->subMonths(6)],
            $viewer->id => ['role' => 'viewer', 'joined_at' => now()->subMonths(2)],
            $consultant->id => ['role' => 'member', 'joined_at' => now()->subMonth()],
        ]);

        $atlas->users()->syncWithoutDetaching([
            $consultant->id => ['role' => 'admin', 'joined_at' => now()->subMonths(4)],
        ]);

        foreach ([$admin, $member, $viewer] as $user) {
            $user->forceFill(['current_organization_id' => $northstar->id])->save();
        }
        $consultant->forceFill(['current_organization_id' => $northstar->id])->save();

        $portal = Project::withoutGlobalScope('organization')->firstOrCreate(
            ['organization_id' => $northstar->id, 'name' => 'Client Portal Redesign'],
            [
                'description' => 'Rebuild the customer-facing portal with a cleaner account area, support workflow, and mobile-first navigation.',
                'status' => Project::STATUS_ACTIVE,
                'created_by' => $admin->id,
            ]
        );

        $crm = Project::withoutGlobalScope('organization')->firstOrCreate(
            ['organization_id' => $northstar->id, 'name' => 'CRM Migration'],
            [
                'description' => 'Move legacy lead and opportunity workflows into the new platform with clear data ownership and auditability.',
                'status' => Project::STATUS_ACTIVE,
                'created_by' => $member->id,
            ]
        );

        $campaign = Project::withoutGlobalScope('organization')->firstOrCreate(
            ['organization_id' => $northstar->id, 'name' => 'Q4 Campaign Website'],
            [
                'description' => 'Launch campaign pages, analytics events, and editorial handoff before the Q4 release window.',
                'status' => Project::STATUS_ARCHIVED,
                'created_by' => $admin->id,
            ]
        );

        $atlasProject = Project::withoutGlobalScope('organization')->firstOrCreate(
            ['organization_id' => $atlas->id, 'name' => 'Brand Operations Portal'],
            [
                'description' => 'A separate tenant project used to demonstrate hard organization boundaries.',
                'status' => Project::STATUS_ACTIVE,
                'created_by' => $consultant->id,
            ]
        );

        $portal->members()->sync([$admin->id, $member->id, $viewer->id]);
        $crm->members()->sync([$admin->id, $member->id, $consultant->id]);
        $campaign->members()->sync([$admin->id, $viewer->id]);
        $atlasProject->members()->sync([$consultant->id]);

        $this->task($portal, $admin, $member, 'Finalize account API endpoints', Task::STATUS_IN_PROGRESS, Task::PRIORITY_HIGH, now()->addDays(2));
        $this->task($portal, $admin, $viewer, 'Review accessibility acceptance criteria', Task::STATUS_TODO, Task::PRIORITY_MEDIUM, now()->addDays(5));
        $this->task($portal, $member, $member, 'Build responsive account navigation', Task::STATUS_DONE, Task::PRIORITY_MEDIUM, now()->subDay());
        $this->task($crm, $member, $admin, 'Review migration mapping', Task::STATUS_IN_PROGRESS, Task::PRIORITY_HIGH, now()->addDay());
        $this->task($crm, $member, $consultant, 'Validate duplicate lead rules', Task::STATUS_TODO, Task::PRIORITY_HIGH, now()->addDays(4));
        $this->task($crm, $admin, $member, 'Prepare release checklist', Task::STATUS_TODO, Task::PRIORITY_LOW, now()->addDays(8));
        $this->task($campaign, $admin, $viewer, 'Archive launch analytics report', Task::STATUS_DONE, Task::PRIORITY_LOW, now()->subDays(10));
        $this->task($atlasProject, $consultant, $consultant, 'Define brand approval workflow', Task::STATUS_TODO, Task::PRIORITY_MEDIUM, now()->addDays(6));
    }

    private function task(Project $project, User $creator, User $assignee, string $title, string $status, string $priority, $dueDate): void
    {
        Task::withoutGlobalScope('organization')->firstOrCreate(
            [
                'organization_id' => $project->organization_id,
                'project_id' => $project->id,
                'title' => $title,
            ],
            [
                'description' => 'Seeded demo task with realistic assignment and status data for portfolio review.',
                'assignee_id' => $assignee->id,
                'status' => $status,
                'priority' => $priority,
                'due_date' => $dueDate,
                'created_by' => $creator->id,
            ]
        );
    }
}
