<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectAlert extends Notification
{
    use Queueable;

    protected $project;

    /**
     * Create a new notification instance.
     */
    public function __construct($project)
    {
        //
        $this->project = $project;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $sitepath = \App\Models\Setting::orderBy('id', 'desc')->value('sitepath');
        $today = now()->toDateString();
        return (new MailMessage)
            ->subject('🛑 Critical Alert Project')
            ->line("Project: {$this->project->title}")
            ->line("Today: {$today} / Alert Overdue: {$this->project->duedate}")
            // ->action('View Project', url("/project/{$this->project->id}"))
            ->action(__('general.View Project'), $sitepath . "/project/{$this->project->id}")
            ->line('Please check the overdue date.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
