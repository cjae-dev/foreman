<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrganizationSwitchController extends Controller
{
    public function __invoke(Request $request, Organization $organization): RedirectResponse
    {
        abort_unless($request->user()->organizations()->whereKey($organization->id)->exists(), 403);

        $request->user()->forceFill(['current_organization_id' => $organization->id])->save();
        $request->session()->put('current_organization_id', $organization->id);

        return redirect()->route('dashboard')->with('success', "Switched to {$organization->name}.");
    }
}
