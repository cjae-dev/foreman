<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrganizationSelected
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $organizationId = $user?->currentOrganizationId();

        if (! $user || ! $organizationId) {
            return redirect()->route('onboarding');
        }

        if (! $user->organizations()->whereKey($organizationId)->exists()) {
            $request->session()->forget('current_organization_id');
            $user->forceFill(['current_organization_id' => null])->save();

            return redirect()->route('onboarding')
                ->with('error', 'Choose an organization before continuing.');
        }

        return $next($request);
    }
}
