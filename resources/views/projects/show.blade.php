<x-layouts.app title="{{ $project->name }} — Foreman">
    <div class="page-head">
        <div><div class="tiny mono" style="color:var(--blue)">PROJECT / PRJ-{{ str_pad($project->id, 3, '0', STR_PAD_LEFT) }}</div><h1 class="page-title" style="margin-top:8px">{{ $project->name }}</h1><p class="page-subtitle">{{ $project->description ?: 'No project description.' }}</p><div class="meta-row" style="margin-top:10px"><span class="status"><span class="dot {{ $project->status }}"></span>{{ $project->status }}</span><span>Created by {{ $project->creator->name }}</span><span>{{ $project->members->count() }} members</span></div></div>
        <div class="actions">@can('update',$project)<a class="btn btn-secondary" href="{{ route('projects.edit', $project) }}">Edit project</a>@endcan @can('create',[App\Models\Task::class,$project])<a class="btn btn-primary" href="{{ route('projects.tasks.create', $project) }}">+ New task</a>@endcan</div>
    </div>

    <div class="grid-2" style="grid-template-columns:minmax(0,2fr) minmax(300px,1fr)">
        <section class="panel">
            <div class="panel-head"><strong style="color:var(--navy)">Tasks</strong><span class="mono tiny muted">{{ $tasks->count() }} ITEMS</span></div>
            @if($tasks->isEmpty())<div class="empty">No tasks yet.</div>@else
            <div class="table-wrap"><table class="table"><thead><tr><th>Task</th><th>Status</th><th>Priority</th><th>Assignee</th><th>Due</th></tr></thead><tbody>
            @foreach($tasks as $task)
                <tr><td><div class="task-ref mono">{{ $task->reference }}</div><a class="row-title" href="{{ route('projects.tasks.show', [$project, $task]) }}">{{ $task->title }}</a></td><td><span class="status"><span class="dot {{ $task->status }}"></span>{{ str_replace('_',' ',$task->status) }}</span></td><td><span class="priority {{ $task->priority }}">{{ $task->priority }}</span></td><td class="small">{{ $task->assignee?->name ?? 'Unassigned' }}</td><td class="mono small">{{ $task->due_date?->format('M d, Y') ?? '—' }}</td></tr>
            @endforeach
            </tbody></table></div>@endif
        </section>

        <div style="display:grid;gap:18px;align-content:start">
            <section class="panel"><div class="panel-head"><strong style="color:var(--navy)">Project members</strong></div><div class="panel-body">
                <div style="display:grid;gap:10px">
                    @foreach($project->members as $member)
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px"><div style="display:flex;align-items:center;gap:9px"><span class="avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($member->name,0,1)) }}</span><span class="small"><strong>{{ $member->name }}</strong><br><span class="muted">{{ $member->roleIn($project->organization) }}</span></span></div>@can('manageMembers',$project) @if($member->id !== $project->created_by)<form method="POST" action="{{ route('projects.members.destroy',[$project,$member]) }}">@csrf @method('DELETE')<button class="btn-link" style="color:var(--danger)" data-confirm="Remove this member from the project?">Remove</button></form>@endif @endcan</div>
                    @endforeach
                </div>
                @can('manageMembers',$project)
                    @if($availableMembers->isNotEmpty())
                    <form method="POST" action="{{ route('projects.members.store',$project) }}" style="margin-top:18px">@csrf<div class="field"><label class="label">Add member</label><select class="select" name="user_id">@foreach($availableMembers as $member)<option value="{{ $member->id }}">{{ $member->name }}</option>@endforeach</select></div><button class="btn btn-secondary" type="submit">Add to project</button></form>
                    @endif
                @endcan
            </div></section>

            @can('delete',$project)
            <section class="panel"><div class="panel-body"><strong style="color:var(--danger)">Danger zone</strong><p class="small muted">Deleting a project also deletes its tasks.</p><form method="POST" action="{{ route('projects.destroy',$project) }}">@csrf @method('DELETE')<button class="btn btn-danger" data-confirm="Delete this project and all of its tasks?" type="submit">Delete project</button></form></div></section>
            @endcan
        </div>
    </div>
</x-layouts.app>
