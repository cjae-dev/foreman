<?php

namespace App\Providers;

use App\Models\Project;
use App\Models\Task;
use App\Observers\ProjectObserver;
use App\Observers\TaskObserver;
use App\Policies\OrganizationPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\TaskPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(\App\Models\Organization::class, OrganizationPolicy::class);
        Gate::policy(Project::class, ProjectPolicy::class);
        Gate::policy(Task::class, TaskPolicy::class);

        Project::observe(ProjectObserver::class);
        Task::observe(TaskObserver::class);

        View::composer('components.layouts.app', function ($view): void {
            $user = auth()->user();

            $view->with([
                'layoutOrganizations' => $user?->organizations()->orderBy('name')->get() ?? collect(),
                'layoutCurrentOrganization' => $user?->currentOrganization(),
            ]);
        });
    }
}
