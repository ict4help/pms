<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RunAllCronJobsCommands extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:allcronjobs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run multiple artisan commands: cleanup, logs, tasks, todos, projects, invoices, etc.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Running all cronjobs...');

        Artisan::call('run:updatecleanup');
        Artisan::call('run:artisancommands');
        Artisan::call('check:invoice-alerts');
        Artisan::call('check:project-alerts');
        Artisan::call('check:task-alerts');
        Artisan::call('check:todo-alerts');

        /*$commands = [
            'run:artisancommands',
            'run:updatecleanup',
            'check:invoice-alerts',
            'check:project-alerts',
            'check:task-alerts',
            'check:todo-alerts',
        ];

        foreach ($commands as $command) {
            $this->info("Executing: {$command}");
            $this->call($command);
        }*/

        $this->info('✅ All cronjobs executed successfully!');
    }
}
