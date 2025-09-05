<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Console\Scheduling\Schedule;

class ScheduleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(Schedule $schedule): void
    {
        // * * * * * php /path/to/your/project/artisan schedule:run >> /dev/null 2>&1
        // Schedule the cleanup command daily
        $schedule->command('run:updatecleanup')->daily();
    }

    // or use the function bellow
    // run this to check the schedule - php artisan schedule:list

    // * * * * * php /path/to/your/project/artisan schedule:run >> /dev/null 2>&1
    public function schedule(Schedule $schedule): void
    {
        $schedule->command('run:updatecleanup')->daily();
    }
}
