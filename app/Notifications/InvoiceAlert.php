<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvoiceAlert extends Notification
{
    use Queueable;

    protected $invoice;

    /**
     * Create a new notification instance.
     */
    public function __construct($invoice)
    {
        //
        $this->invoice = $invoice;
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
            ->subject('🛑 Critical Alert Invoice')
            ->line("Invoice: {$this->invoice->title}")
            ->line("Today: {$today} / Alert Overdue: {$this->invoice->duedate}")
            // ->action('View Invoice', url("/invoice/{$this->invoice->id}"))
            ->action(__('general.View Invoice'), $sitepath . "/invoice/{$this->invoice->id}")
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
