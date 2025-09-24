<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\User;
use App\Notifications\InvoiceAlert;
use App\Models\EmailLog;

class CheckInvoiceOverdueAlerts extends Command
{
    protected $signature = 'check:invoice-alerts';
    protected $description = 'Check for overdue alerts and notify admins';

    public function handle()
    {
        // Get today's date as a string in 'Y-m-d' format
        $today = now()->toDateString();

        // Fetch critical Invoices that are overdue
        $criticalInvoices = Invoice::where('status', 'Unpaid')->whereDate('duedate', '<', $today)->get();
        // $criticalInvoices = Invoice::where('status', '!=', 'Active')->whereDate('duedate', '<', $today)->get();
        // $criticalInvoices = Invoice::whereNotIn('status', ['Paid', 'Cancelled', 'Overdue', 'Draft'])->whereDate('duedate', '<', $today)->get(); // If you want to exclude multiple statuses, use whereNotIn
        
        foreach ($criticalInvoices as $criticalInvoice) {
            // Get the creator of the Invoice
            $creator = User::find($criticalInvoice->created_by);

            if (!$creator) {
                $this->warn("Creator not found for Invoice ID {$criticalInvoice->id}");
                continue;
            }

            // Log the email
            EmailLog::create([
                'to_email' => $creator->email,
                'subject' => 'Invoice Alert Notification',
                'status' => 'Sent',
                'sent_at' => now(),
                'created_by' => $creator->id,
            ]);

            // Send the notification
            $creator->notify(new InvoiceAlert($criticalInvoice));
        }

        $this->info('Critical Invoice alert notifications sent to creators.');
    }
}
