<?php

namespace App\Console\Commands;

use App\Services\EmailRedundancyService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TestEmailSystem extends Command
{
    protected $signature = 'email:test 
                            {--to= : Email address to send test email to}
                            {--provider= : Test specific provider only}
                            {--send-test : Send actual test email}
                            {--retry-failed : Retry failed emails from queue}';

    protected $description = 'Test email system and providers';

    public function handle()
    {
        $this->info('📧 Testing Casa Rafael Email System...');
        $this->newLine();

        try {
            $emailService = app(EmailRedundancyService::class);

            if ($this->option('retry-failed')) {
                return $this->retryFailedEmails($emailService);
            }

            if ($this->option('send-test')) {
                return $this->sendTestEmail($emailService);
            }

            // Default: Test all providers
            $this->testAllProviders($emailService);

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Email system test failed: ' . $e->getMessage());
            Log::error('Email system test command failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    private function testAllProviders($emailService)
    {
        $this->line('<fg=cyan>🔍 TESTING EMAIL PROVIDERS</>');
        $this->line(str_repeat('=', 40));

        $specificProvider = $this->option('provider');
        $results = $emailService->testAllProviders();

        $workingProviders = 0;
        $totalProviders = 0;

        foreach ($results as $provider => $result) {
            if ($specificProvider && $provider !== $specificProvider) {
                continue;
            }

            $totalProviders++;
            $this->displayProviderResult($provider, $result);

            if ($result['status'] === 'success') {
                $workingProviders++;
            }
        }

        $this->newLine();
        $this->displayProviderSummary($workingProviders, $totalProviders);

        // Show email statistics
        $this->displayEmailStats($emailService);
    }

    private function displayProviderResult($provider, $result)
    {
        $providerName = ucfirst(str_replace('_', ' ', $provider));
        
        switch ($result['status']) {
            case 'success':
                $icon = '✅';
                $color = 'info';
                $message = 'Working';
                if (isset($result['response_time'])) {
                    $message .= " ({$result['response_time']}ms)";
                }
                break;
                
            case 'failed':
                $icon = '❌';
                $color = 'error';
                $message = 'Failed: ' . $result['message'];
                break;
                
            case 'disabled':
                $icon = '⏸️';
                $color = 'comment';
                $message = 'Disabled';
                break;
                
            default:
                $icon = '❓';
                $color = 'comment';
                $message = 'Unknown status';
        }

        $this->line("<{$color}>$icon $providerName: $message</{$color}>");
    }

    private function displayProviderSummary($working, $total)
    {
        $this->line('<fg=cyan>📊 PROVIDER SUMMARY</>');
        $this->line(str_repeat('-', 20));
        
        $this->line("<info>Working Providers: $working/$total</info>");
        
        if ($working === 0) {
            $this->line('<error>🚨 CRITICAL: No email providers are working!</error>');
            $this->line('<comment>Check your email configuration and API keys.</comment>');
        } elseif ($working === 1) {
            $this->line('<fg=yellow>⚠️  WARNING: Only one provider is working.</fg=yellow>');
            $this->line('<comment>Consider setting up additional providers for redundancy.</comment>');
        } else {
            $this->line('<info>✅ Email redundancy is working properly.</info>');
        }
        
        $this->newLine();
    }

    private function displayEmailStats($emailService)
    {
        $this->line('<fg=cyan>📈 EMAIL STATISTICS (Last 7 Days)</>');
        $this->line(str_repeat('-', 35));

        try {
            $stats = $emailService->getEmailStats(7);
            
            if ($stats->isEmpty()) {
                $this->line('<comment>No email statistics available.</comment>');
                return;
            }

            foreach ($stats as $provider => $statuses) {
                $providerName = ucfirst(str_replace('_', ' ', $provider));
                $this->line("<info>$providerName:</info>");
                
                foreach ($statuses as $status => $records) {
                    $total = $records->sum('count');
                    $statusIcon = $status === 'success' ? '✅' : '❌';
                    $this->line("   $statusIcon $status: " . number_format($total));
                }
                $this->newLine();
            }
            
        } catch (\Exception $e) {
            $this->line('<comment>Unable to retrieve email statistics.</comment>');
        }
    }

    private function sendTestEmail($emailService)
    {
        $to = $this->option('to');
        
        if (!$to) {
            $to = $this->ask('Enter email address to send test email to:');
        }

        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $this->error('❌ Invalid email address.');
            return Command::FAILURE;
        }

        $this->line('<fg=cyan>📤 SENDING TEST EMAIL</>');
        $this->line(str_repeat('-', 25));
        $this->line("<comment>To: $to</comment>");
        $this->newLine();

        $subject = 'Casa Rafael - Email System Test';
        $content = $this->generateTestEmailContent();

        $startTime = microtime(true);
        $result = $emailService->sendEmail($to, $subject, $content);
        $duration = round((microtime(true) - $startTime) * 1000, 2);

        if ($result['success']) {
            $this->line("<info>✅ Test email sent successfully!</info>");
            $this->line("<comment>Provider: {$result['provider']}</comment>");
            $this->line("<comment>Duration: {$duration}ms</comment>");
            $this->line("<comment>Attempts: {$result['attempts']}</comment>");
            
            if (isset($result['message_id'])) {
                $this->line("<comment>Message ID: {$result['message_id']}</comment>");
            }
        } else {
            $this->line("<error>❌ Test email failed to send.</error>");
            $this->line("<error>Error: {$result['error']}</error>");
            $this->line("<comment>Attempts: {$result['attempts']}</comment>");
            
            if (isset($result['last_error'])) {
                $this->line("<comment>Last Error: {$result['last_error']}</comment>");
            }
        }

        $this->newLine();
        return $result['success'] ? Command::SUCCESS : Command::FAILURE;
    }

    private function retryFailedEmails($emailService)
    {
        $this->line('<fg=cyan>🔄 RETRYING FAILED EMAILS</>');
        $this->line(str_repeat('-', 25));

        try {
            $retriedCount = $emailService->retryFailedEmails();
            
            if ($retriedCount > 0) {
                $this->line("<info>✅ Successfully retried $retriedCount failed emails.</info>");
            } else {
                $this->line('<comment>No failed emails to retry.</comment>');
            }
            
            $this->newLine();
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to retry emails: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    private function generateTestEmailContent()
    {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Casa Rafael - Email System Test</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #2d7a4f; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
                .content { background: #f9f9f9; padding: 20px; border-radius: 0 0 5px 5px; }
                .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
                .success { color: #2d7a4f; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>🏨 Casa Rafael Hotel</h1>
                    <p>Email System Test</p>
                </div>
                <div class="content">
                    <h2>✅ Email System Working!</h2>
                    <p>This is a test email from the Casa Rafael Hotel Management System.</p>
                    
                    <p><strong>Test Details:</strong></p>
                    <ul>
                        <li>Sent at: ' . now()->format('Y-m-d H:i:s T') . '</li>
                        <li>System: Casa Rafael Email Redundancy Service</li>
                        <li>Status: <span class="success">Operational</span></li>
                    </ul>
                    
                    <p>If you received this email, it means our email system is working correctly and can deliver messages to your inbox.</p>
                    
                    <p>Thank you for using Casa Rafael Hotel Management System!</p>
                </div>
                <div class="footer">
                    <p>Casa Rafael Hotel Management System<br>
                    Automated Email System Test</p>
                </div>
            </div>
        </body>
        </html>
        ';
    }
}