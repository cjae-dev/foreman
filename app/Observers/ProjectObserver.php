<?php

namespace App\Observers;

use App\Models\Project;
use App\Services\ActivityLogger;

class ProjectObserver
{
    public function __construct(private readonly ActivityLogger $activityLogger)
    {
    }

    public function created(Project $project): void
    {
        $this->activityLogger->record($project, 'project.created', "Created project {$project->name}");
    }

    public function updated(Project $project): void
    {
        if ($project->wasChanged('status')) {
            $this->activityLogger->record(
                $project,
                'project.status_changed',
                "Changed {$project->name} status to {$project->status}"
            );

            return;
        }

        $this->activityLogger->record($project, 'project.updated', "Updated project {$project->name}");
    }

    public function deleted(Project $project): void
    {
        $this->activityLogger->record($project, 'project.deleted', "Deleted project {$project->name}");
    }
}
