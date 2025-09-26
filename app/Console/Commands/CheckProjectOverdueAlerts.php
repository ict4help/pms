<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Project;
use App\Models\User;
use App\Notifications\ProjectAlert;
use App\Models\EmailLog;

class CheckProjectOverdueAlerts extends Command
{
    protected $signature = 'check:project-alerts';
    protected $description = 'Check for overdue alerts and notify admins';

    public function handle()
    {
        // Get today's date as a string in 'Y-m-d' format
        $today = now()->toDateString();

        // Fetch critical Projects that are overdue
        $criticalProjects = Project::where('status', 'Active')->where('stage', 'In Progress')->whereDate('end_date', '<', $today)->get();
        // $criticalProjects = Project::where('status', 'Active')->whereIn('stage', ['Paid', 'Cancelled', 'Overdue'])->whereDate('end_date', '<', $today)->get();
        
        foreach ($criticalProjects as $criticalProject) {
            // Get the creator of the Project
            $creator = User::find($criticalProject->created_by);

            if (!$creator) {
                $this->warn("Creator not found for Project ID {$criticalProject->id}");
                continue;
            }

            // Log the email
            EmailLog::create([
                'to_email' => $creator->email,
                'subject' => 'Project Alert Notification',
                'status' => 'Sent',
                'sent_at' => now(),
                'created_by' => $creator->id,
            ]);

            // Send the notification
            $creator->notify(new ProjectAlert($criticalProject));
        }

        $this->info('Critical Project alert notifications sent to creators.');
    }
}
