<x-layouts.app title="Edit {{ $project->name }} — Foreman">
    <div class="page-head"><div><div class="tiny mono" style="color:var(--blue)">PROJECT / EDIT</div><h1 class="page-title" style="margin-top:8px">Edit {{ $project->name }}</h1></div></div>
    <section class="panel" style="max-width:820px"><div class="panel-body"><form method="POST" action="{{ route('projects.update', $project) }}">@include('projects._form')</form></div></section>
</x-layouts.app>
