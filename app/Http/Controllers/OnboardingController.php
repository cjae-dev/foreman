<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user()->organizations()->exists() && $request->user()->currentOrganizationId()) {
            return redirect()->route('dashboard');
        }

        return view('onboarding');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
        ]);

        $organization = Organization::create(['name' => $validated['name']]);

        $request->user()->organizations()->attach($organization->id, [
            'role' => 'admin',
            'joined_at' => now(),
        ]);

        $request->user()->forceFill(['current_organization_id' => $organization->id])->save();
        $request->session()->put('current_organization_id', $organization->id);

        return redirect()->route('dashboard')->with('success', 'Organization created. Welcome to Foreman.');
    }
}
