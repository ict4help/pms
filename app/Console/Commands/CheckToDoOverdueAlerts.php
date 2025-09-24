<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ToDo;
use App\Models\User;
use App\Notifications\ToDoAlert;
use App\Models\EmailLog;

class CheckToDoOverdueAlerts extends Command
{
    protected $signature = 'check:todo-alerts';
    protected $description = 'Check for overdue alerts and notify admins';

    public function handle()
    {
        // Get today's date as a string in 'Y-m-d' format
        $today = now()->toDateString();

        // Fetch critical ToDos that are overdue
        $criticalToDos = ToDo::where('status', 'Active')->whereDate('duedate', '<', $today)->get();
        
        foreach ($criticalToDos as $criticalToDo) {
            // Get the creator of the ToDo
            $creator = User::find($criticalToDo->created_by);

            if (!$creator) {
                $this->warn("Creator not found for ToDo ID {$criticalToDo->id}");
                continue;
            }

            // Log the email
            EmailLog::create([
                'to_email' => $creator->email,
                'subject' => 'ToDo Alert Notification',
                'status' => 'Sent',
                'sent_at' => now(),
                'created_by' => $creator->id,
            ]);

            // Send the notification
            $creator->notify(new ToDoAlert($criticalToDo));
        }

        $this->info('Critical ToDo alert notifications sent to creators.');
    }
}
