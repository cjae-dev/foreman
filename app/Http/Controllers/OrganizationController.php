<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function __construct(private readonly ActivityLogger $activityLogger)
    {
    }
    public function edit(Request $request): View
    {
        $organization = $request->user()->currentOrganization();
        abort_unless($organization, 404);

        $this->authorize('view', $organization);

        $members = $organization->users()->orderBy('name')->get();
        $invitations = $request->user()->can('manageMembers', $organization)
            ? Invitation::query()
                ->where('organization_id', $organization->id)
                ->whereNull('accepted_at')
                ->where('expires_at', '>', now())
                ->latest()
                ->get()
            : collect();

        return view('settings.organization', compact('organization', 'members', 'invitations'));
    }

    public function update(Request $request): RedirectResponse
    {
        $organization = $request->user()->currentOrganization();
        abort_unless($organization, 404);
        $this->authorize('update', $organization);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
        ]);

        $organization->update($validated);
        $this->activityLogger->record($organization, 'organization.updated', 'Updated organization settings');

        return back()->with('success', 'Organization settings updated.');
    }
}
