<x-layouts.app title="Dashboard — Foreman">
    <div class="page-head">
        <div>
            <div class="tiny mono" style="color:var(--blue)">OVERVIEW / {{ strtoupper($organization->name) }}</div>
            <h1 class="page-title" style="margin-top:8px">Dashboard</h1>
            <p class="page-subtitle">Active work, assignments, deadlines, and the latest organization activity.</p>
        </div>
        @can('create', App\Models\Project::class)
            <a class="btn btn-primary" href="{{ route('projects.create') }}">+ New project</a>
        @endcan
    </div>

    <div class="grid-3" style="margin-bottom:18px">
        <div class="stat"><div class="tiny muted">Active projects</div><div class="stat-number mono">{{ $projects->count() }}</div></div>
        <div class="stat"><div class="tiny muted">My open tasks</div><div class="stat-number mono">{{ $myTasks->count() }}</div></div>
        <div class="stat"><div class="tiny muted">Due within 7 days</div><div class="stat-number mono">{{ $dueSoon->count() }}</div></div>
    </div>

    <div class="grid-2" style="margin-bottom:18px">
        <section class="panel">
            <div class="panel-head"><strong style="color:var(--navy)">My tasks</strong><a class="small" style="color:var(--blue);font-weight:700" href="{{ route('projects.index') }}">All projects</a></div>
            @if($myTasks->isEmpty())
                <div class="empty">No open tasks are assigned to you.</div>
            @else
                <div class="table-wrap"><table class="table"><tbody>
                @foreach($myTasks as $task)
                    <tr>
                        <td><div class="task-ref mono">{{ $task->reference }}</div><a class="row-title" href="{{ route('projects.tasks.show', [$task->project, $task]) }}">{{ $task->title }}</a><div class="small muted">{{ $task->project->name }}</div></td>
                        <td><span class="status"><span class="dot {{ $task->status }}"></span>{{ str_replace('_', ' ', $task->status) }}</span></td>
                        <td class="mono small">{{ $task->due_date?->format('M d') ?? '—' }}</td>
                    </tr>
                @endforeach
                </tbody></table></div>
            @endif
        </section>

        <section class="panel">
            <div class="panel-head"><strong style="color:var(--navy)">Task distribution</strong><span class="tiny mono muted">CURRENT ORG</span></div>
            <div class="panel-body">
                @php($totalTasks = max(1, $taskCounts->sum()))
                @foreach(['todo' => 'To do', 'in_progress' => 'In progress', 'done' => 'Done'] as $key => $label)
                    @php($count = $taskCounts[$key] ?? 0)
                    <div style="margin-bottom:17px">
                        <div style="display:flex;justify-content:space-between;margin-bottom:7px"><span class="status"><span class="dot {{ $key }}"></span>{{ $label }}</span><strong class="mono">{{ $count }}</strong></div>
                        <div style="height:6px;background:#edf0f2;border-radius:999px;overflow:hidden"><div style="height:100%;width:{{ ($count / $totalTasks) * 100 }}%;background:var(--blue)"></div></div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <section class="panel" style="margin-bottom:18px">
        <div class="panel-head"><strong style="color:var(--navy)">Active projects</strong><a class="small" style="color:var(--blue);font-weight:700" href="{{ route('projects.index') }}">View all</a></div>
        <div class="panel-body">
            @if($projects->isEmpty())
                <div class="empty">No active projects yet.</div>
            @else
                <div class="grid-3">
                    @foreach($projects as $project)
                        <a class="project-card" href="{{ route('projects.show', $project) }}">
                            <span class="status"><span class="dot {{ $project->status }}"></span>{{ $project->status }}</span>
                            <h3>{{ $project->name }}</h3>
                            <div class="small muted">{{ \Illuminate\Support\Str::limit($project->description, 90) }}</div>
                            <div class="meta-row" style="margin-top:14px"><span class="mono">{{ $project->tasks_count }} tasks</span></div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div class="grid-2">
        <section class="panel">
            <div class="panel-head"><strong style="color:var(--navy)">Due soon</strong><span class="tiny mono muted">NEXT 7 DAYS</span></div>
            @if($dueSoon->isEmpty())<div class="empty">No upcoming deadlines.</div>@else
            <div class="table-wrap"><table class="table"><tbody>
            @foreach($dueSoon as $task)
                <tr><td><div class="task-ref mono">{{ $task->reference }}</div><a class="row-title" href="{{ route('projects.tasks.show', [$task->project, $task]) }}">{{ $task->title }}</a></td><td class="small">{{ $task->assignee?->name ?? 'Unassigned' }}</td><td class="mono small">{{ $task->due_date->format('M d') }}</td></tr>
            @endforeach
            </tbody></table></div>@endif
        </section>
        <section class="panel">
            <div class="panel-head"><strong style="color:var(--navy)">Recent activity</strong><span class="tiny mono muted">AUDIT TRAIL</span></div>
            @if(! $canViewAudit)<div class="empty">The audit trail is available to organization admins.</div>@elseif($activities->isEmpty())<div class="empty">Activity will appear as work changes.</div>@else
            <div class="panel-body" style="padding-top:10px;padding-bottom:10px">
                @foreach($activities as $activity)
                    <div style="padding:11px 0;border-bottom:1px solid #edf0f1">
                        <div class="small"><strong>{{ $activity->actor?->name ?? 'System' }}</strong> {{ lcfirst($activity->description) }}</div>
                        <div class="tiny mono muted" style="margin-top:4px">{{ $activity->created_at->diffForHumans() }}</div>
                    </div>
                @endforeach
            </div>@endif
        </section>
    </div>
</x-layouts.app>
