<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    // define the application's command schedule.
    protected function schedule(Schedule $schedule): void
    {
        // send daily payment reminders to guests with unpaid bills — every morning at 9 AM
        $schedule->command('bookings:send-payment-reminders')
            ->dailyAt('09:00')
            ->withoutOverlapping()
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/payment-reminders.log'));

        // cancel unpaid bookings 3 days before check-in (no-show prevention) — daily at 8 AM
        $schedule->command('bookings:cancel-unpaid')
            ->dailyAt('08:00')
            ->withoutOverlapping()
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/cancel-unpaid.log'));

        // Auto check-in confirmed bookings — daily at 2:00 PM
        $schedule->command('bookings:auto-checkin')
            ->dailyAt('14:00')
            ->withoutOverlapping()
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/auto-checkin.log'));

        // Auto-checkout overdue bookings — daily at midnight
        $schedule->command('bookings:auto-checkout')
            ->dailyAt('00:05')
            ->withoutOverlapping()
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/auto-checkout.log'));

        // System Health Monitoring — every 5 minutes
        $schedule->command('system:health-check --alerts-only')
            ->everyFiveMinutes()
            ->withoutOverlapping()
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/health-check.log'));

        // System Performance Check — every 15 minutes during business hours
        $schedule->command('system:health-check --detailed')
            ->everyFifteenMinutes()
            ->between('08:00', '18:00')
            ->weekdays()
            ->withoutOverlapping()
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/performance-check.log'));

        // Database Optimization — daily at 2 AM
        $schedule->command('db:optimize --force')
            ->dailyAt('02:00')
            ->withoutOverlapping()
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/db-optimization.log'));

        // Daily health report — daily at 6 AM
        $schedule->call(function () {
            try {
                $monitoringService = app(\App\Services\SystemMonitoringService::class);
                $result = $monitoringService->runSystemCheck();
                if ($result['success']) {
                    $reportPath = storage_path('reports/daily-health-' . date('Y-m-d') . '.json');
                    if (!is_dir(dirname($reportPath))) {
                        mkdir(dirname($reportPath), 0755, true);
                    }
                    file_put_contents($reportPath, json_encode($result['health_data'], JSON_PRETTY_PRINT));
                }
            } catch (\Exception $e) {
                \Log::error('Failed to generate daily health report: ' . $e->getMessage());
            }
        })->dailyAt('06:00');

        // Clean up old log files — weekly Sunday at 3 AM
        $schedule->call(function () {
            foreach (glob(storage_path('logs/*.log')) as $file) {
                if (filemtime($file) < strtotime('-30 days')) unlink($file);
            }
        })->weekly()->sundays()->at('03:00');

        // Clean up old health reports — monthly
        $schedule->call(function () {
            $path = storage_path('reports');
            if (is_dir($path)) {
                foreach (glob($path . '/daily-health-*.json') as $file) {
                    if (filemtime($file) < strtotime('-90 days')) unlink($file);
                }
            }
        })->monthly();
    }

    // the artisan commands provided by your application.
    protected $commands = [
        Commands\SystemHealthCheck::class,
        Commands\OptimizeDatabase::class,
        Commands\AutoCheckoutBookings::class,
        Commands\AutoCheckinBookings::class,
        Commands\CancelUnpaidBookings::class,
        Commands\SendPaymentReminders::class,
    ];

    // register the commands for the application.
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}