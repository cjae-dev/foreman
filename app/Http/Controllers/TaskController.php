<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function create(Project $project): View
    {
        $this->authorize('create', [Task::class, $project]);
        $members = $project->members()->orderBy('name')->get();

        return view('tasks.create', compact('project', 'members'));
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('create', [Task::class, $project]);
        $validated = $this->validated($request, $project);

        $task = Task::create([
            ...$validated,
            'project_id' => $project->id,
            'organization_id' => $project->organization_id,
            'created_by' => $request->user()->id,
        ]);

        $this->notifyAssignee($task);

        return redirect()->route('projects.tasks.show', [$project, $task])->with('success', 'Task created.');
    }

    public function show(Project $project, Task $task): View
    {
        $this->authorize('view', $task);
        abort_unless($task->project_id === $project->id, 404);
        $task->load(['assignee', 'creator', 'project']);

        return view('tasks.show', compact('project', 'task'));
    }

    public function edit(Project $project, Task $task): View
    {
        $this->authorize('update', $task);
        abort_unless($task->project_id === $project->id, 404);
        $members = $project->members()->orderBy('name')->get();

        return view('tasks.edit', compact('project', 'task', 'members'));
    }

    public function update(Request $request, Project $project, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);
        abort_unless($task->project_id === $project->id, 404);

        $previousAssignee = $task->assignee_id;
        $task->update($this->validated($request, $project));

        if ($task->assignee_id && $task->assignee_id !== $previousAssignee) {
            $this->notifyAssignee($task);
        }

        return redirect()->route('projects.tasks.show', [$project, $task])->with('success', 'Task updated.');
    }

    public function destroy(Project $project, Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);
        abort_unless($task->project_id === $project->id, 404);
        $task->delete();

        return redirect()->route('projects.show', $project)->with('success', 'Task deleted.');
    }

    private function validated(Request $request, Project $project): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:10000'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', Rule::in([Task::STATUS_TODO, Task::STATUS_IN_PROGRESS, Task::STATUS_DONE])],
            'priority' => ['required', Rule::in([Task::PRIORITY_LOW, Task::PRIORITY_MEDIUM, Task::PRIORITY_HIGH])],
            'due_date' => ['nullable', 'date'],
        ]);

        if (! empty($validated['assignee_id'])) {
            $isProjectMember = $project->members()->whereKey($validated['assignee_id'])->exists();
            abort_unless($isProjectMember, 422, 'Assignee must be a project member.');
        }

        return $validated;
    }

    private function notifyAssignee(Task $task): void
    {
        $task->load(['assignee', 'project']);
        $task->assignee?->notify(new TaskAssignedNotification($task));
    }
}
