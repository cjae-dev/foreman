<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Project::class);

        $projects = Project::query()
            ->accessibleTo($request->user())
            ->withCount(['tasks', 'members'])
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(12);

        return view('projects.index', compact('projects'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Project::class);

        $members = $request->user()->currentOrganization()?->users()->orderBy('name')->get() ?? collect();

        return view('projects.create', compact('members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Project::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in([Project::STATUS_ACTIVE, Project::STATUS_ARCHIVED])],
            'members' => ['nullable', 'array'],
            'members.*' => ['exists:users,id'],
        ]);

        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'created_by' => $request->user()->id,
        ]);

        $allowedMemberIds = $request->user()->currentOrganization()
            ?->users()->whereIn('users.id', $validated['members'] ?? [])->pluck('users.id')->all() ?? [];

        $project->members()->sync(array_values(array_unique([...$allowedMemberIds, $request->user()->id])));

        return redirect()->route('projects.show', $project)->with('success', 'Project created.');
    }

    public function show(Project $project): View
    {
        $this->authorize('view', $project);

        $project->load(['members', 'creator']);
        $tasks = $project->tasks()->with('assignee')->orderByRaw("CASE status WHEN 'in_progress' THEN 0 WHEN 'todo' THEN 1 ELSE 2 END")->orderBy('due_date')->get();

        $availableMembers = $project->organization->users()
            ->whereNotIn('users.id', $project->members->pluck('id'))
            ->orderBy('name')
            ->get();

        return view('projects.show', compact('project', 'tasks', 'availableMembers'));
    }

    public function edit(Project $project): View
    {
        $this->authorize('update', $project);
        $project->load('members');
        $members = $project->organization->users()->orderBy('name')->get();

        return view('projects.edit', compact('project', 'members'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in([Project::STATUS_ACTIVE, Project::STATUS_ARCHIVED])],
            'members' => ['nullable', 'array'],
            'members.*' => ['exists:users,id'],
        ]);

        $project->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        $allowedMemberIds = $project->organization->users()
            ->whereIn('users.id', $validated['members'] ?? [])
            ->pluck('users.id')
            ->all();

        $project->members()->sync(array_values(array_unique([...$allowedMemberIds, $project->created_by])));

        return redirect()->route('projects.show', $project)->with('success', 'Project updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }
}
