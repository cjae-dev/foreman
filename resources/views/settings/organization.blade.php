<x-layouts.app title="Organization settings — Foreman">
    <div class="page-head"><div><div class="tiny mono" style="color:var(--blue)">SETTINGS / ORGANIZATION</div><h1 class="page-title" style="margin-top:8px">{{ $organization->name }}</h1><p class="page-subtitle">Manage organization identity, roles, and pending invitations.</p></div></div>

    <div class="grid-2" style="align-items:start">
        <div style="display:grid;gap:18px">
            <section class="panel"><div class="panel-head"><strong style="color:var(--navy)">Organization profile</strong></div><div class="panel-body">
                @can('update',$organization)
                <form method="POST" action="{{ route('organization.update') }}">@csrf @method('PATCH')<div class="field"><label class="label">Name</label><input class="input" name="name" value="{{ old('name',$organization->name) }}" required>@error('name')<div class="error">{{ $message }}</div>@enderror</div><button class="btn btn-primary" type="submit">Save organization</button></form>
                @else
                <div><div class="tiny muted">Name</div><strong>{{ $organization->name }}</strong></div>
                @endcan
            </div></section>

            <section class="panel"><div class="panel-head"><strong style="color:var(--navy)">Members</strong><span class="mono tiny muted">{{ $members->count() }} TOTAL</span></div><div class="table-wrap"><table class="table"><thead><tr><th>Person</th><th>Role</th><th></th></tr></thead><tbody>
            @foreach($members as $member)
                <tr><td><div class="row-title">{{ $member->name }}</div><div class="small muted">{{ $member->email }}</div></td><td>
                    @can('manageMembers',$organization)
                    <form method="POST" action="{{ route('organization.members.update',$member) }}" style="display:flex;gap:8px">@csrf @method('PATCH')<select class="select" name="role" style="min-width:120px"><option value="admin" @selected($member->pivot->role==='admin')>Admin</option><option value="member" @selected($member->pivot->role==='member')>Member</option><option value="viewer" @selected($member->pivot->role==='viewer')>Viewer</option></select><button class="btn btn-secondary" type="submit">Save</button></form>
                    @else <span style="text-transform:capitalize">{{ $member->pivot->role }}</span> @endcan
                </td><td style="text-align:right">@can('manageMembers',$organization)<form method="POST" action="{{ route('organization.members.destroy',$member) }}">@csrf @method('DELETE')<button class="btn-link" style="color:var(--danger)" type="submit" data-confirm="Remove this member from the organization?">Remove</button></form>@endcan</td></tr>
            @endforeach
            </tbody></table></div></section>
        </div>

        <div style="display:grid;gap:18px">
            @can('manageMembers',$organization)
            <section class="panel"><div class="panel-head"><strong style="color:var(--navy)">Invite teammate</strong></div><div class="panel-body"><form method="POST" action="{{ route('invitations.store') }}">@csrf<div class="field"><label class="label">Email</label><input class="input" type="email" name="email" value="{{ old('email') }}" required>@error('email')<div class="error">{{ $message }}</div>@enderror</div><div class="field"><label class="label">Role</label><select class="select" name="role"><option value="member">Member</option><option value="viewer">Viewer</option><option value="admin">Admin</option></select></div><button class="btn btn-primary" type="submit">Queue invitation</button><p class="help">With the default local setup, queued mail is written to <span class="mono">storage/logs/laravel.log</span> after the queue worker runs.</p></form></div></section>
            @endcan

            <section class="panel"><div class="panel-head"><strong style="color:var(--navy)">Pending invitations</strong></div>
                @if($invitations->isEmpty())<div class="empty">No pending invitations.</div>@else<div class="table-wrap"><table class="table"><tbody>@foreach($invitations as $invitation)<tr><td><div class="row-title">{{ $invitation->email }}</div><div class="small muted">{{ ucfirst($invitation->role) }}</div></td><td class="mono small">Expires {{ $invitation->expires_at->format('M d') }}</td><td>@can('manageMembers',$organization)<form method="POST" action="{{ route('invitations.resend',$invitation) }}">@csrf<button class="btn btn-secondary" type="submit">Resend</button></form>@endcan</td></tr>@endforeach</tbody></table></div>@endif
            </section>
        </div>
    </div>
</x-layouts.app>
