<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use BelongsToOrganization, HasFactory;

    public const STATUS_TODO = 'todo';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_DONE = 'done';

    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';

    protected $fillable = [
        'project_id',
        'organization_id',
        'reference',
        'title',
        'description',
        'assignee_id',
        'status',
        'priority',
        'due_date',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Task $task): void {
            if (! $task->reference) {
                $task->forceFill([
                    'reference' => 'TASK-'.str_pad($task->id, 4, '0', STR_PAD_LEFT),
                ])->saveQuietly();
            }
        });
    }


    public function scopeAccessibleTo(Builder $query, User $user): Builder
    {
        $organization = $user->currentOrganization();

        if ($organization && $user->isAdminOf($organization)) {
            return $query;
        }

        return $query->whereHas('project', fn (Builder $projectQuery) => $projectQuery->accessibleTo($user));
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
