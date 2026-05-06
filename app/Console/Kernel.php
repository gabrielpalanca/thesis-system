<?php
// app/Console/Kernel.php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Process expired INC grades daily at midnight
        $schedule->call(function () {
            $incService = app(\App\Services\IncGradeService::class);
            $result = $incService->processExpiredInc();
            
            \Log::info("Auto-processed {$result['total']} expired INC grades. {$result['failed']} converted to Failed.");
        })->daily();
        
        // Send expiration reminders weekly (every Monday)
        $schedule->call(function () {
            $incService = app(\App\Services\IncGradeService::class);
            $sent = $incService->sendExpirationReminders();
            
            \Log::info("Sent {$sent} INC expiration reminders.");
        })->weekly()->mondays()->at('08:00');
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