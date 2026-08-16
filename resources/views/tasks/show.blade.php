<x-layouts.app title="{{ $task->reference }} — Foreman">
    <div class="page-head">
        <div><div class="task-ref mono">{{ $task->reference }}</div><h1 class="page-title" style="margin-top:7px">{{ $task->title }}</h1><div class="meta-row" style="margin-top:10px"><a style="color:var(--blue);font-weight:700" href="{{ route('projects.show',$project) }}">{{ $project->name }}</a><span class="status"><span class="dot {{ $task->status }}"></span>{{ str_replace('_',' ',$task->status) }}</span><span class="priority {{ $task->priority }}">{{ $task->priority }} priority</span></div></div>
        <div class="actions">@can('update',$task)<a class="btn btn-primary" href="{{ route('projects.tasks.edit',[$project,$task]) }}">Edit task</a>@endcan</div>
    </div>

    <div class="grid-2" style="grid-template-columns:minmax(0,2fr) minmax(280px,1fr)">
        <section class="panel"><div class="panel-head"><strong style="color:var(--navy)">Description</strong></div><div class="panel-body" style="white-space:pre-wrap;line-height:1.7">{{ $task->description ?: 'No description provided.' }}</div></section>
        <div style="display:grid;gap:18px;align-content:start">
            <section class="panel"><div class="panel-head"><strong style="color:var(--navy)">Task details</strong></div><div class="panel-body" style="display:grid;gap:14px">
                <div><div class="tiny muted">Assignee</div><div style="margin-top:4px;font-weight:700">{{ $task->assignee?->name ?? 'Unassigned' }}</div></div>
                <div><div class="tiny muted">Due date</div><div class="mono" style="margin-top:4px">{{ $task->due_date?->format('M d, Y') ?? 'No due date' }}</div></div>
                <div><div class="tiny muted">Created by</div><div style="margin-top:4px">{{ $task->creator->name }}</div></div>
                <div><div class="tiny muted">Last updated</div><div class="mono small" style="margin-top:4px">{{ $task->updated_at->format('M d, Y H:i') }}</div></div>
            </div></section>
            @can('delete',$task)<section class="panel"><div class="panel-body"><strong style="color:var(--danger)">Danger zone</strong><p class="small muted">This action cannot be undone.</p><form method="POST" action="{{ route('projects.tasks.destroy',[$project,$task]) }}">@csrf @method('DELETE')<button class="btn btn-danger" type="submit" data-confirm="Delete this task?">Delete task</button></form></div></section>@endcan
        </div>
    </div>
</x-layouts.app>
