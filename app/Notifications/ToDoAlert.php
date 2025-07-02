<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ToDoAlert extends Notification
{
    use Queueable;

    protected $todo;

    /**
     * Create a new notification instance.
     */
    public function __construct($todo)
    {
        //
        $this->todo = $todo;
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
            ->subject('🛑 Critical Alert ToDo')
            ->line("ToDo: {$this->todo->title}")
            ->line("Today: {$today} / Alert Overdue: {$this->todo->duedate}")
            // ->action('View ToDo', url("/todo/{$this->todo->id}"))
            ->action(__('general.View ToDo'), $sitepath . "/todo/{$this->todo->id}")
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
