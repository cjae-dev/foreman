<x-layouts.app title="Projects — Foreman">
    <div class="page-head">
        <div><div class="tiny mono" style="color:var(--blue)">PROJECT REGISTER</div><h1 class="page-title" style="margin-top:8px">Projects</h1><p class="page-subtitle">Workspaces available to you inside the current organization.</p></div>
        @can('create', App\Models\Project::class)<a class="btn btn-primary" href="{{ route('projects.create') }}">+ New project</a>@endcan
    </div>

    @if($projects->isEmpty())
        <section class="panel"><div class="empty"><h3 style="color:var(--navy)">No projects yet</h3><p>Create the first project for this organization.</p>@can('create', App\Models\Project::class)<a class="btn btn-primary" href="{{ route('projects.create') }}">Create project</a>@endcan</div></section>
    @else
        <div class="grid-3">
            @foreach($projects as $project)
                <a class="project-card" href="{{ route('projects.show', $project) }}">
                    <div style="display:flex;justify-content:space-between;gap:12px"><span class="status"><span class="dot {{ $project->status }}"></span>{{ $project->status }}</span><span class="mono tiny muted">PRJ-{{ str_pad($project->id, 3, '0', STR_PAD_LEFT) }}</span></div>
                    <h3>{{ $project->name }}</h3>
                    <p class="small muted" style="line-height:1.55;min-height:44px">{{ \Illuminate\Support\Str::limit($project->description, 110) }}</p>
                    <div class="meta-row"><span class="mono">{{ $project->tasks_count }} tasks</span><span class="mono">{{ $project->members_count }} members</span></div>
                </a>
            @endforeach
        </div>
        <div style="margin-top:20px">{{ $projects->links() }}</div>
    @endif
</x-layouts.app>
