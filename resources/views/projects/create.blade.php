<x-layouts.app title="New project — Foreman">
    <div class="page-head"><div><div class="tiny mono" style="color:var(--blue)">PROJECT / NEW</div><h1 class="page-title" style="margin-top:8px">Create project</h1><p class="page-subtitle">Define the project and the organization members who can access it.</p></div></div>
    <section class="panel" style="max-width:820px"><div class="panel-body"><form method="POST" action="{{ route('projects.store') }}">@include('projects._form')</form></div></section>
</x-layouts.app>
