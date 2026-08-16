<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrganizationMemberController extends Controller
{
    public function __construct(private readonly ActivityLogger $activityLogger)
    {
    }
    public function update(Request $request, User $user): RedirectResponse
    {
        $organization = $request->user()->currentOrganization();
        abort_unless($organization, 404);
        $this->authorize('manageMembers', $organization);
        abort_unless($organization->users()->whereKey($user->id)->exists(), 404);

        $validated = $request->validate([
            'role' => ['required', Rule::in(['admin', 'member', 'viewer'])],
        ]);

        $currentRole = $user->roleIn($organization);

        if ($currentRole === 'admin' && $validated['role'] !== 'admin' && $this->adminCount($organization) <= 1) {
            return back()->with('error', 'An organization must keep at least one admin.');
        }

        $organization->users()->updateExistingPivot($user->id, ['role' => $validated['role']]);
        $this->activityLogger->record(
            $organization,
            'member.role_changed',
            "Changed {$user->name}'s role from {$currentRole} to {$validated['role']}"
        );

        return back()->with('success', "Updated {$user->name}'s role.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $organization = $request->user()->currentOrganization();
        abort_unless($organization, 404);
        $this->authorize('manageMembers', $organization);
        abort_unless($organization->users()->whereKey($user->id)->exists(), 404);

        if ($user->roleIn($organization) === 'admin' && $this->adminCount($organization) <= 1) {
            return back()->with('error', 'You cannot remove the last admin.');
        }

        $organization->users()->detach($user->id);
        $organization->projects()->each(fn ($project) => $project->members()->detach($user->id));

        $this->activityLogger->record($organization, 'member.removed', "Removed {$user->name} from the organization");

        if ($user->current_organization_id === $organization->id) {
            $replacement = $user->organizations()->first();
            $user->forceFill(['current_organization_id' => $replacement?->id])->save();
        }

        return back()->with('success', "Removed {$user->name} from the organization.");
    }

    private function adminCount($organization): int
    {
        return $organization->users()->wherePivot('role', 'admin')->count();
    }
}
