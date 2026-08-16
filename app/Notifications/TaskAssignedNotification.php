<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Task $task)
    {
        $this->afterCommit();
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject("Assigned: {$this->task->reference} {$this->task->title}")
            ->line("You've been assigned {$this->task->reference}: {$this->task->title}.")
            ->line('Project: '.$this->task->project->name)
            ->action('Open task', route('projects.tasks.show', [$this->task->project, $this->task]));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'reference' => $this->task->reference,
            'title' => $this->task->title,
            'project_id' => $this->task->project_id,
        ];
    }
}
