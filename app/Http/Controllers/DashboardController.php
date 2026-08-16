<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $organization = $user->currentOrganization();

        $projects = Project::query()
            ->accessibleTo($user)
            ->where('status', Project::STATUS_ACTIVE)
            ->withCount('tasks')
            ->latest()
            ->take(6)
            ->get();

        $myTasks = Task::query()
            ->accessibleTo($user)
            ->where('assignee_id', $user->id)
            ->where('status', '!=', Task::STATUS_DONE)
            ->with('project')
            ->orderByRaw('due_date IS NULL, due_date ASC')
            ->take(8)
            ->get();

        $dueSoon = Task::query()
            ->accessibleTo($user)
            ->where('status', '!=', Task::STATUS_DONE)
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [today(), today()->addDays(7)])
            ->with(['project', 'assignee'])
            ->orderBy('due_date')
            ->take(8)
            ->get();

        $taskCounts = Task::query()
            ->accessibleTo($user)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $canViewAudit = $organization && $user->isAdminOf($organization);
        $activities = $canViewAudit
            ? Activity::query()->with('actor')->latest()->take(10)->get()
            : collect();

        return view('dashboard', compact('organization', 'projects', 'myTasks', 'dueSoon', 'taskCounts', 'activities', 'canViewAudit'));
    }
}
