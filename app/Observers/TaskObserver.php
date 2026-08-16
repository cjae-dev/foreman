<?php

namespace App\Observers;

use App\Models\Task;
use App\Services\ActivityLogger;

class TaskObserver
{
    public function __construct(private readonly ActivityLogger $activityLogger)
    {
    }

    public function created(Task $task): void
    {
        $this->activityLogger->record($task, 'task.created', "Created {$task->reference}: {$task->title}");
    }

    public function updated(Task $task): void
    {
        if ($task->wasChanged('status')) {
            $this->activityLogger->record(
                $task,
                'task.status_changed',
                "Changed {$task->reference} status to ".str_replace('_', ' ', $task->status),
                ['status' => $task->status]
            );

            return;
        }

        if ($task->wasChanged('assignee_id')) {
            $this->activityLogger->record($task, 'task.reassigned', "Reassigned {$task->reference}");

            return;
        }

        $this->activityLogger->record($task, 'task.updated', "Updated {$task->reference}");
    }

    public function deleted(Task $task): void
    {
        $this->activityLogger->record($task, 'task.deleted', "Deleted {$task->reference}: {$task->title}");
    }
}
