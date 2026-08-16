<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        return $user->currentOrganizationId() === $task->organization_id
            && $user->can('view', $task->project);
    }

    public function create(User $user, \App\Models\Project $project): bool
    {
        $organization = $user->currentOrganization();
        $role = $organization ? $user->roleIn($organization) : null;

        return in_array($role, ['admin', 'member'], true)
            && $user->can('view', $project);
    }

    public function update(User $user, Task $task): bool
    {
        if (! $this->view($user, $task)) {
            return false;
        }

        $organization = $user->currentOrganization();

        return $organization
            && in_array($user->roleIn($organization), ['admin', 'member'], true);
    }

    public function delete(User $user, Task $task): bool
    {
        return $this->update($user, $task);
    }
}
