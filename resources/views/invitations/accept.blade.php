<x-layouts.guest title="Accept invitation — Foreman">
    <div class="tiny mono" style="color:var(--blue)">INVITATION / {{ strtoupper($invitation->role) }}</div>
    <h1 class="page-title" style="margin-top:10px">Join {{ $invitation->organization->name }}</h1>
    <p class="page-subtitle" style="margin-bottom:22px">You were invited as <strong>{{ $invitation->role }}</strong> using {{ $invitation->email }}.</p>
    <form method="POST" action="{{ route('invitations.accept',$token) }}">@csrf
        @if($existingUser)
            @guest<div class="field"><label class="label">Password for {{ $invitation->email }}</label><input class="input" type="password" name="password" required>@error('password')<div class="error">{{ $message }}</div>@enderror</div>@endguest
        @else
            <div class="field"><label class="label">Your name</label><input class="input" name="name" value="{{ old('name') }}" required>@error('name')<div class="error">{{ $message }}</div>@enderror</div>
            <div class="field"><label class="label">Create password</label><input class="input" type="password" name="password" required>@error('password')<div class="error">{{ $message }}</div>@enderror</div>
            <div class="field"><label class="label">Confirm password</label><input class="input" type="password" name="password_confirmation" required></div>
        @endif
        <button class="btn btn-primary" style="width:100%" type="submit">Accept invitation</button>
    </form>
    <p class="help" style="margin-top:14px">Invitation expires {{ $invitation->expires_at->format('M d, Y H:i') }}.</p>
</x-layouts.guest>
