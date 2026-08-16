<x-layouts.app title="New task — Foreman">
    <div class="page-head"><div><div class="tiny mono" style="color:var(--blue)">{{ strtoupper($project->name) }} / NEW TASK</div><h1 class="page-title" style="margin-top:8px">Create task</h1><p class="page-subtitle">Assignments are limited to members who already have project access.</p></div></div>
    <section class="panel" style="max-width:820px"><div class="panel-body"><form method="POST" action="{{ route('projects.tasks.store',$project) }}">@include('tasks._form')</form></div></section>
</x-layouts.app>
