<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use App\Models\General;
use Carbon\Carbon;

class CleanupUpdates extends Command
{
    protected $signature = 'run:updatecleanup';
    protected $description = 'Delete update backups and logs older than 30 days';

    public function handle()
    {
        $dateclearcommandstatus = General::orderBy('id', 'desc')->value('cronjobupdateclearcommandstatus');

        if ($dateclearcommandstatus === 'YES') {

            if (! file_exists(storage_path('app/updates'))) {
                mkdir(storage_path('app/updates'), 0755, true);
            }

            $backupPath = storage_path('app/updates');
            $logFile = storage_path('logs/update.log');
            $laravelLogs = storage_path('logs/laravel.log');
            $cronLogs = storage_path('logs/cron.log');
            $now = Carbon::now();

            // Cleanup backups older than 30 days
            $files = File::files($backupPath);
            foreach ($files as $file) {
                if (preg_match('/backup_(\d{8})_\d+\.zip/', $file->getFilename(), $matches)) {
                    $fileDate = Carbon::createFromFormat('Ymd', $matches[1]);
                    $daysOld = $fileDate->diffInDays(now());
                    if ($daysOld > 0) {
                        File::delete($file->getRealPath());
                        $this->info("Deleted backup by filename date: " . $file->getFilename());
                    }
                }
            }

            // Delete update.log if exists
            if (File::exists($logFile)) {
                File::delete($logFile);
                $this->info('Deleted update.log');
            }

            // Delete laravel.log if exists
            if (File::exists($laravelLogs)) {
                File::delete($laravelLogs);
                $this->info('Deleted laravel.log');
            }

            // Delete cron.log if exists
            if (File::exists($cronLogs)) {
                File::delete($cronLogs);
                $this->info('Deleted cron.log');
            }

            $this->info('Updates Backups/Logs & Laravel Logs cleanup completed.');
            \Log::debug("Cron Job Updates Backups/Logs & Laravel Logs Commands executed at" . Now());

        }else{
            $this->info('Cron not executed...');
            \Log::debug("Cron Job Updates Backups/Logs & Laravel Logs Commands not executed at " . Now() .' because is Disabled');
        }
    }
}
