<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\User;
use App\Notifications\OrganizationInvitationNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function __construct(private readonly ActivityLogger $activityLogger)
    {
    }
    public function store(Request $request): RedirectResponse
    {
        $organization = $request->user()->currentOrganization();
        abort_unless($organization, 404);
        $this->authorize('manageMembers', $organization);

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'role' => ['required', Rule::in(['admin', 'member', 'viewer'])],
        ]);

        if ($organization->users()->where('email', $validated['email'])->exists()) {
            return back()->with('error', 'That email already belongs to an organization member.');
        }

        $plainToken = Str::random(64);
        $invitation = Invitation::updateOrCreate(
            ['organization_id' => $organization->id, 'email' => strtolower($validated['email']), 'accepted_at' => null],
            [
                'role' => $validated['role'],
                'token_hash' => hash('sha256', $plainToken),
                'invited_by' => $request->user()->id,
                'expires_at' => now()->addDays(7),
            ]
        );

        Notification::route('mail', $invitation->email)
            ->notify(new OrganizationInvitationNotification($invitation, $plainToken));

        $this->activityLogger->record(
            $invitation,
            'member.invited',
            "Invited {$invitation->email} as {$invitation->role}"
        );

        return back()->with('success', 'Invitation queued for delivery.');
    }


    public function resend(Request $request, Invitation $invitation): RedirectResponse
    {
        $organization = $request->user()->currentOrganization();
        abort_unless($organization && $invitation->organization_id === $organization->id, 404);
        $this->authorize('manageMembers', $organization);
        abort_if($invitation->isAccepted(), 422, 'This invitation was already accepted.');

        $plainToken = Str::random(64);
        $invitation->update([
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addDays(7),
        ]);

        Notification::route('mail', $invitation->email)
            ->notify(new OrganizationInvitationNotification($invitation, $plainToken));

        $this->activityLogger->record(
            $invitation,
            'member.invitation_resent',
            "Resent invitation to {$invitation->email}"
        );

        return back()->with('success', 'Invitation queued again with a new 7-day expiry.');
    }

    public function show(string $token): View
    {
        $invitation = Invitation::findByToken($token);
        abort_unless($invitation && ! $invitation->isExpired(), 404, 'Invitation is invalid or expired.');
        $existingUser = User::where('email', $invitation->email)->exists();

        return view('invitations.accept', compact('invitation', 'token', 'existingUser'));
    }

    public function accept(Request $request, string $token): RedirectResponse
    {
        $invitation = Invitation::findByToken($token);
        abort_unless($invitation && ! $invitation->isExpired(), 404, 'Invitation is invalid or expired.');

        if (Auth::check() && strtolower($request->user()->email) !== strtolower($invitation->email)) {
            abort(403, 'This invitation belongs to another email address.');
        }

        $user = User::where('email', $invitation->email)->first();

        if ($user) {
            if (! Auth::check()) {
                $request->validate(['password' => ['required', 'string']]);

                if (! Auth::attempt(['email' => $invitation->email, 'password' => $request->input('password')])) {
                    return back()->withErrors(['password' => 'Password is incorrect.']);
                }

                $request->session()->regenerate();
                $user = $request->user();
            } elseif ($request->user()->id !== $user->id) {
                abort(403, 'This invitation belongs to another account.');
            }
        } else {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'password' => ['required', 'confirmed', Password::defaults()],
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $invitation->email,
                'password' => $validated['password'],
            ]);

            Auth::login($user);
            $request->session()->regenerate();
        }

        $invitation->organization->users()->syncWithoutDetaching([
            $user->id => ['role' => $invitation->role, 'joined_at' => now()],
        ]);

        $invitation->update(['accepted_at' => now()]);
        $this->activityLogger->record($invitation, 'member.joined', "{$user->name} joined the organization");
        $user->forceFill(['current_organization_id' => $invitation->organization_id])->save();
        $request->session()->put('current_organization_id', $invitation->organization_id);

        return redirect()->route('dashboard')->with('success', "Joined {$invitation->organization->name}.");
    }
}
