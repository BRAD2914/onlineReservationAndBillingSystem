<?php

namespace App\Console\Commands;

use App\Services\SystemMonitoringService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SystemHealthCheck extends Command
{
    protected $signature = 'system:health-check 
                            {--detailed : Show detailed health information}
                            {--alerts-only : Show only alerts}
                            {--json : Output in JSON format}';

    protected $description = 'Run comprehensive system health check';

    public function handle()
    {
        $this->info('🏥 Starting Casa Rafael System Health Check...');
        $this->newLine();

        try {
            $monitoringService = app(SystemMonitoringService::class);
            $result = $monitoringService->runSystemCheck();

            if (!$result['success']) {
                $this->error('❌ Health check failed: ' . $result['error']);
                return Command::FAILURE;
            }

            $healthData = $result['health_data'];

            if ($this->option('json')) {
                $this->line(json_encode($healthData, JSON_PRETTY_PRINT));
                return Command::SUCCESS;
            }

            // Display overall health
            $this->displayOverallHealth($healthData);

            // Display alerts if any
            if (!empty($healthData['alerts'])) {
                $this->displayAlerts($healthData['alerts']);
            }

            // Display detailed information if requested
            if ($this->option('detailed') && !$this->option('alerts-only')) {
                $this->displayDetailedHealth($healthData['checks']);
            }

            // Summary
            if (!$this->option('alerts-only')) {
                $this->displaySummary($healthData);
            }

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Health check failed: ' . $e->getMessage());
            Log::error('System health check command failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    private function displayOverallHealth($healthData)
    {
        $health = $healthData['overall_health'];
        $icon = $this->getHealthIcon($health);
        $color = $this->getHealthColor($health);

        $this->line("<{$color}>$icon Overall System Health: " . strtoupper($health) . "</{$color}>");
        $this->line("<comment>Last checked: {$healthData['timestamp']}</comment>");
        $this->newLine();
    }

    private function displayAlerts($alerts)
    {
        if (empty($alerts)) {
            $this->line('<info>✅ No alerts detected</info>');
            return;
        }

        $this->line('<fg=yellow>⚠️  SYSTEM ALERTS (' . count($alerts) . ')</>');
        $this->line(str_repeat('=', 50));

        foreach ($alerts as $alert) {
            $icon = $this->getAlertIcon($alert['severity']);
            $color = $this->getAlertColor($alert['severity']);
            
            $this->line("<{$color}>$icon [{$alert['severity']}] {$alert['message']}</{$color}>");
            $this->line("   Type: {$alert['type']} | Time: {$alert['timestamp']}");
            $this->newLine();
        }
    }

    private function displayDetailedHealth($checks)
    {
        $this->line('<fg=cyan>📊 DETAILED HEALTH REPORT</>');
        $this->line(str_repeat('=', 50));

        foreach ($checks as $checkName => $checkData) {
            $icon = $checkData['healthy'] ? '✅' : '❌';
            $status = $checkData['healthy'] ? 'HEALTHY' : 'ISSUES DETECTED';
            $color = $checkData['healthy'] ? 'info' : 'error';

            $this->line("<{$color}>$icon " . strtoupper($checkName) . ": $status</{$color}>");

            // Show metrics if available
            if (!empty($checkData['metrics'])) {
                $this->displayMetrics($checkData['metrics']);
            }

            // Show issues if any
            if (!empty($checkData['issues'])) {
                foreach ($checkData['issues'] as $issue) {
                    $this->line("   <fg=red>• $issue</>");
                }
            }

            $this->newLine();
        }
    }

    private function displayMetrics($metrics, $indent = '   ')
    {
        foreach ($metrics as $key => $value) {
            if (is_array($value)) {
                $this->line("{$indent}<comment>$key:</comment>");
                $this->displayMetrics($value, $indent . '  ');
            } else {
                $this->line("{$indent}<comment>$key:</comment> $value");
            }
        }
    }

    private function displaySummary($healthData)
    {
        $this->line('<fg=cyan>📋 SUMMARY</>');
        $this->line(str_repeat('-', 30));

        $totalChecks = count($healthData['checks']);
        $healthyChecks = 0;

        foreach ($healthData['checks'] as $check) {
            if ($check['healthy']) {
                $healthyChecks++;
            }
        }

        $this->line("<info>Total Checks: $totalChecks</info>");
        $this->line("<info>Healthy: $healthyChecks</info>");
        $this->line("<comment>Issues: " . ($totalChecks - $healthyChecks) . "</comment>");
        $this->line("<comment>Alerts: " . count($healthData['alerts']) . "</comment>");

        if ($healthData['overall_health'] === 'excellent' || $healthData['overall_health'] === 'good') {
            $this->newLine();
            $this->line('<info>🎉 System is running smoothly!</info>');
        } elseif (!empty($healthData['alerts'])) {
            $this->newLine();
            $this->line('<comment>⚠️  Please review the alerts above.</comment>');
        }
    }

    private function getHealthIcon($health)
    {
        return match($health) {
            'excellent' => '🟢',
            'good' => '🟡',
            'fair' => '🟠',
            'poor' => '🔴',
            default => '⚪'
        };
    }

    private function getHealthColor($health)
    {
        return match($health) {
            'excellent' => 'info',
            'good' => 'comment',
            'fair' => 'fg=yellow',
            'poor' => 'error',
            default => 'comment'
        };
    }

    private function getAlertIcon($severity)
    {
        return match($severity) {
            'critical' => '🚨',
            'high' => '⚠️',
            'medium' => '⚡',
            'low' => 'ℹ️',
            default => '•'
        };
    }

    private function getAlertColor($severity)
    {
        return match($severity) {
            'critical' => 'error',
            'high' => 'fg=red',
            'medium' => 'fg=yellow',
            'low' => 'comment',
            default => 'comment'
        };
    }
}