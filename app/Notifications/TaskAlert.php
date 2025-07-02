<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAlert extends Notification
{
    use Queueable;

    protected $task;

    /**
     * Create a new notification instance.
     */
    public function __construct($task)
    {
        //
        $this->task = $task;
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
            ->subject('🛑 Critical Alert Task')
            ->line("Task: {$this->task->title}")
            ->line("Today: {$today} / Alert Overdue: {$this->task->end_date}")
            // ->action('View Task', url("/task/{$this->task->id}"))
            ->action(__('general.View Task'), $sitepath . "/task/{$this->task->id}")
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
