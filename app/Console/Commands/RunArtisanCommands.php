<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\General;

class RunArtisanCommands extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:artisancommands';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run Artisan Commands for View, Language, Config, Cache, Dump-Autoload, Route clear';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $artisancommandstatus = General::orderBy('id', 'desc')->value('cronjobartisancommandstatus');

        if ($artisancommandstatus === 'YES') {

            \Artisan::call('cache:clear');
            \Artisan::call('cache:forget available_locales');
            \Artisan::call('config:clear');
            \Artisan::call('view:clear');
            \Artisan::call('route:clear');
            shell_exec('composer dump-autoload');
            Artisan::call('optimize:clear');
            // \Artisan::call('key:generate');

            $this->info('Cron executed...');
            \Log::debug("Cron Job Artisan Commands executed at" . Now());

        }else{
            $this->info('Cron Job Artisan Commands not executed because is Disabled');
            \Log::debug("Cron Job Artisan Commands not executed at " . Now() .' because is Disabled');
        }
    }
}
