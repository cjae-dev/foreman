<x-layouts.app title="Edit {{ $task->reference }} — Foreman">
    <div class="page-head"><div><div class="task-ref mono">{{ $task->reference }} / EDIT</div><h1 class="page-title" style="margin-top:8px">{{ $task->title }}</h1></div></div>
    <section class="panel" style="max-width:820px"><div class="panel-body"><form method="POST" action="{{ route('projects.tasks.update',[$project,$task]) }}">@include('tasks._form')</form></div></section>
</x-layouts.app>
