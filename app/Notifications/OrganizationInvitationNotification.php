<?php

namespace App\Notifications;

use App\Models\Invitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrganizationInvitationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Invitation $invitation,
        public readonly string $plainToken,
    ) {
        $this->afterCommit();
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject("You're invited to {$this->invitation->organization->name} on Foreman")
            ->greeting('You have a Foreman invitation')
            ->line("You've been invited to join {$this->invitation->organization->name} as {$this->invitation->role}.")
            ->action('Accept invitation', route('invitations.show', $this->plainToken))
            ->line('This invitation expires in 7 days.');
    }
}
