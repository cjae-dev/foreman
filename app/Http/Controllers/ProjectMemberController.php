<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectMemberController extends Controller
{
    public function __construct(private readonly ActivityLogger $activityLogger)
    {
    }
    public function store(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('manageMembers', $project);

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        abort_unless($project->organization->users()->whereKey($validated['user_id'])->exists(), 422);
        $project->members()->syncWithoutDetaching([$validated['user_id']]);
        $member = User::findOrFail($validated['user_id']);
        $this->activityLogger->record($project, 'project.member_added', "Added {$member->name} to {$project->name}");

        return back()->with('success', 'Project member added.');
    }

    public function destroy(Project $project, User $user): RedirectResponse
    {
        $this->authorize('manageMembers', $project);

        if ($user->id === $project->created_by) {
            return back()->with('error', 'The project creator must remain a project member.');
        }

        $project->members()->detach($user->id);
        $this->activityLogger->record($project, 'project.member_removed', "Removed {$user->name} from {$project->name}");

        return back()->with('success', 'Project member removed.');
    }
}
