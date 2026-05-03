<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    
     /**
     * Register the custom Artisan commands.
     */
    protected $commands = [
        \App\Console\Commands\SendReminderEmails::class,
        \App\Console\Commands\CheckCrmUptime::class,
    ];
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('emails:send-reminder-emails')->everyMinute()
            ->appendOutputTo(storage_path('logs/scheduler.log'));

         $schedule->command('emails:fetch')
                    ->everyMinute()
                    ->withoutOverlapping(10)
                    ->runInBackground()
                    ->appendOutputTo(storage_path('logs/email-fetch.log'));


        // SNMP data collection
        // $schedule->command('snmp:collect')->hourly()
        // ->appendOutputTo(storage_path('logs/snmp.log'));
        //  $schedule->command('system:check-uptime')->everyMinute()
        //         ->appendOutputTo(storage_path('logs/system-uptime.log'));


    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
