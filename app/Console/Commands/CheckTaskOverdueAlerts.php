<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAlert;
use App\Models\EmailLog;

class CheckTaskOverdueAlerts extends Command
{
    protected $signature = 'check:task-alerts';
    protected $description = 'Check for overdue alerts and notify admins';

    public function handle()
    {
        // Get today's date as a string in 'Y-m-d' format
        $today = now()->toDateString();

        // Fetch critical Tasks that are overdue
        $criticalTasks = Task::where('status', 'Active')->where('activity', 'In Progress')->whereDate('end_date', '<', $today)->get();
        
        foreach ($criticalTasks as $criticalTask) {
            // Get the creator of the Task
            $creator = User::find($criticalTask->created_by);

            if (!$creator) {
                $this->warn("Creator not found for Task ID {$criticalTask->id}");
                continue;
            }

            // Log the email
            EmailLog::create([
                'to_email' => $creator->email,
                'subject' => 'Task Alert Notification',
                'status' => 'Sent',
                'sent_at' => now(),
                'created_by' => $creator->id,
            ]);

            // Send the notification
            $creator->notify(new TaskAlert($criticalTask));
        }

        $this->info('Critical Task alert notifications sent to creators.');
    }
}
