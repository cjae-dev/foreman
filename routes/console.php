<?php

use App\Models\Task;
use App\Notifications\TaskDueSoonNotification;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('foreman:notify-due-tasks', function (): void {
    $tasks = Task::withoutGlobalScope('organization')
        ->with(['assignee', 'project'])
        ->whereDate('due_date', now()->addDay()->toDateString())
        ->whereNotNull('assignee_id')
        ->where('status', '!=', Task::STATUS_DONE)
        ->get();

    foreach ($tasks as $task) {
        $task->assignee?->notify(new TaskDueSoonNotification($task));
    }

    $this->info("Queued due-soon notifications for {$tasks->count()} task(s).");
})->purpose('Queue task due-soon notifications for assignments due tomorrow.');

Schedule::command('foreman:notify-due-tasks')->dailyAt('08:00');
