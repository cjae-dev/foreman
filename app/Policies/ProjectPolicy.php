<?php

namespace App\Policies;

use App\Models\Organization;
use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->currentOrganization() !== null;
    }

    public function view(User $user, Project $project): bool
    {
        if ($user->currentOrganizationId() !== $project->organization_id) {
            return false;
        }

        $organization = $user->currentOrganization();

        if ($organization && $user->isAdminOf($organization)) {
            return true;
        }

        return $project->created_by === $user->id
            || $project->members()->where('users.id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        $organization = $user->currentOrganization();

        return $organization instanceof Organization
            && in_array($user->roleIn($organization), ['admin', 'member'], true);
    }

    public function update(User $user, Project $project): bool
    {
        if (! $this->view($user, $project)) {
            return false;
        }

        $organization = $user->currentOrganization();
        $role = $organization ? $user->roleIn($organization) : null;

        return $role === 'admin'
            || ($role === 'member' && ($project->created_by === $user->id || $project->members()->where('users.id', $user->id)->exists()));
    }

    public function delete(User $user, Project $project): bool
    {
        if (! $this->view($user, $project)) {
            return false;
        }

        $organization = $user->currentOrganization();

        return $organization
            && ($user->isAdminOf($organization) || $project->created_by === $user->id);
    }

    public function manageMembers(User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }
}
