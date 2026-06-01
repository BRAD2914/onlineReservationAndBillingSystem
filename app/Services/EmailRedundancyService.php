<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Exception;

class EmailRedundancyService
{
    private $providers = [];
    private $currentProvider = 0;
    private $maxRetries = 3;
    
    public function __construct()
    {
        $this->initializeProviders();
    }
    
    // set up email providers in priority order
    private function initializeProviders()
    {
        $this->providers = [
            'brevo' => [
                'name' => 'Brevo API',
                'type' => 'api',
                'enabled' => config('mail.brevo.enabled', true),
                'config' => [
                    'api_key' => config('mail.brevo.api_key'),
                    'sender_email' => config('mail.brevo.sender_email'),
                    'sender_name' => config('mail.brevo.sender_name'),
                ]
            ],
            'smtp' => [
                'name' => 'SMTP Fallback',
                'type' => 'smtp',
                'enabled' => config('mail.smtp_fallback.enabled', true),
                'config' => [
                    'host' => config('mail.smtp_fallback.host', 'smtp.gmail.com'),
                    'port' => config('mail.smtp_fallback.port', 587),
                    'username' => config('mail.smtp_fallback.username'),
                    'password' => config('mail.smtp_fallback.password'),
                ]
            ],
            'sendgrid' => [
                'name' => 'SendGrid API',
                'type' => 'api',
                'enabled' => config('mail.sendgrid.enabled', false),
                'config' => [
                    'api_key' => config('mail.sendgrid.api_key'),
                ]
            ],
            'mailgun' => [
                'name' => 'Mailgun API',
                'type' => 'api',
                'enabled' => config('mail.mailgun.enabled', false),
                'config' => [
                    'api_key' => config('mail.mailgun.api_key'),
                    'domain' => config('mail.mailgun.domain'),
                ]
            ]
        ];
    }
    
    // send email and automatically try the next provider if one fails
    public function sendEmail($to, $subject, $content, $attachments = [])
    {
        $attempts = 0;
        $lastError = null;
        
        foreach ($this->providers as $providerKey => $provider) {
            if (!$provider['enabled']) {
                continue;
            }
            
            $attempts++;
            
            try {
                Log::info("Attempting to send email via {$provider['name']}", [
                    'provider' => $providerKey,
                    'to' => $to,
                    'subject' => $subject,
                    'attempt' => $attempts
                ]);
                
                $result = $this->sendViaProvider($providerKey, $provider, $to, $subject, $content, $attachments);
                
                if ($result['success']) {
                    Log::info("Email sent successfully via {$provider['name']}", [
                        'provider' => $providerKey,
                        'to' => $to,
                        'message_id' => $result['message_id'] ?? null
                    ]);
                    
                    // Log successful delivery
                    $this->logEmailDelivery($to, $subject, $providerKey, 'success', $result);
                    
                    return [
                        'success' => true,
                        'provider' => $providerKey,
                        'message_id' => $result['message_id'] ?? null,
                        'attempts' => $attempts
                    ];
                }
                
            } catch (Exception $e) {
                $lastError = $e;
                Log::warning("Email failed via {$provider['name']}: {$e->getMessage()}", [
                    'provider' => $providerKey,
                    'to' => $to,
                    'error' => $e->getMessage(),
                    'attempt' => $attempts
                ]);
                
                // Continue to next provider
                continue;
            }
        }
        
        // All providers failed - log to file system as backup
        $this->logFailedEmail($to, $subject, $content, $lastError);
        
        Log::error("All email providers failed", [
            'to' => $to,
            'subject' => $subject,
            'attempts' => $attempts,
            'last_error' => $lastError ? $lastError->getMessage() : 'Unknown error'
        ]);
        
        return [
            'success' => false,
            'error' => 'All email providers failed',
            'attempts' => $attempts,
            'last_error' => $lastError ? $lastError->getMessage() : 'Unknown error'
        ];
    }
    
    // send via a specific provider
    private function sendViaProvider($providerKey, $provider, $to, $subject, $content, $attachments = [])
    {
        switch ($provider['type']) {
            case 'api':
                return $this->sendViaAPI($providerKey, $provider, $to, $subject, $content, $attachments);
            case 'smtp':
                return $this->sendViaSMTP($provider, $to, $subject, $content, $attachments);
            default:
                throw new Exception("Unknown provider type: {$provider['type']}");
        }
    }
    
    // send via api-based providers like brevo, sendgrid, mailgun
    private function sendViaAPI($providerKey, $provider, $to, $subject, $content, $attachments = [])
    {
        switch ($providerKey) {
            case 'brevo':
                return $this->sendViaBrevo($provider, $to, $subject, $content, $attachments);
            case 'sendgrid':
                return $this->sendViaSendGrid($provider, $to, $subject, $content, $attachments);
            case 'mailgun':
                return $this->sendViaMailgun($provider, $to, $subject, $content, $attachments);
            default:
                throw new Exception("Unknown API provider: $providerKey");
        }
    }
    
    // send via brevo api
    private function sendViaBrevo($provider, $to, $subject, $content, $attachments = [])
    {
        $response = Http::withHeaders([
            'api-key' => $provider['config']['api_key'],
            'Content-Type' => 'application/json',
        ])->post('https://api.brevo.com/v3/smtp/email', [
            'sender' => [
                'name' => $provider['config']['sender_name'],
                'email' => $provider['config']['sender_email']
            ],
            'to' => [
                ['email' => $to]
            ],
            'subject' => $subject,
            'htmlContent' => $content,
            'textContent' => strip_tags($content)
        ]);
        
        if ($response->successful()) {
            return [
                'success' => true,
                'message_id' => $response->json('messageId')
            ];
        }
        
        throw new Exception("Brevo API error: " . $response->body());
    }
    
    // send via sendgrid api
    private function sendViaSendGrid($provider, $to, $subject, $content, $attachments = [])
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $provider['config']['api_key'],
            'Content-Type' => 'application/json',
        ])->post('https://api.sendgrid.com/v3/mail/send', [
            'personalizations' => [
                [
                    'to' => [
                        ['email' => $to]
                    ]
                ]
            ],
            'from' => [
                'email' => config('mail.from.address'),
                'name' => config('mail.from.name')
            ],
            'subject' => $subject,
            'content' => [
                [
                    'type' => 'text/html',
                    'value' => $content
                ]
            ]
        ]);
        
        if ($response->successful()) {
            return [
                'success' => true,
                'message_id' => $response->header('X-Message-Id')
            ];
        }
        
        throw new Exception("SendGrid API error: " . $response->body());
    }
    
    // send via mailgun api
    private function sendViaMailgun($provider, $to, $subject, $content, $attachments = [])
    {
        $response = Http::withBasicAuth('api', $provider['config']['api_key'])
            ->asForm()
            ->post("https://api.mailgun.net/v3/{$provider['config']['domain']}/messages", [
                'from' => config('mail.from.name') . ' <' . config('mail.from.address') . '>',
                'to' => $to,
                'subject' => $subject,
                'html' => $content,
                'text' => strip_tags($content)
            ]);
        
        if ($response->successful()) {
            return [
                'success' => true,
                'message_id' => $response->json('id')
            ];
        }
        
        throw new Exception("Mailgun API error: " . $response->body());
    }
    
    // send via smtp as a last resort fallback
    private function sendViaSMTP($provider, $to, $subject, $content, $attachments = [])
    {
        // Temporarily switch mail configuration
        $originalConfig = config('mail');
        
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => $provider['config']['host'],
            'mail.mailers.smtp.port' => $provider['config']['port'],
            'mail.mailers.smtp.username' => $provider['config']['username'],
            'mail.mailers.smtp.password' => $provider['config']['password'],
            'mail.mailers.smtp.encryption' => 'tls',
        ]);
        
        try {
            Mail::raw($content, function ($message) use ($to, $subject) {
                $message->to($to)->subject($subject);
            });
            
            // Restore original configuration
            config(['mail' => $originalConfig]);
            
            return [
                'success' => true,
                'message_id' => 'smtp_' . time()
            ];
            
        } catch (Exception $e) {
            // Restore original configuration
            config(['mail' => $originalConfig]);
            throw $e;
        }
    }
    
    // log a successful email delivery
    private function logEmailDelivery($to, $subject, $provider, $status, $result)
    {
        try {
            \DB::table('email_logs')->insert([
                'to_email' => $to,
                'subject' => $subject,
                'provider' => $provider,
                'status' => $status,
                'message_id' => $result['message_id'] ?? null,
                'sent_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } catch (Exception $e) {
            Log::warning("Failed to log email delivery: " . $e->getMessage());
        }
    }
    
    // save failed email to file so we can retry later
    private function logFailedEmail($to, $subject, $content, $error)
    {
        $failedEmail = [
            'to' => $to,
            'subject' => $subject,
            'content' => $content,
            'error' => $error ? $error->getMessage() : 'Unknown error',
            'timestamp' => now()->toISOString(),
            'retry_count' => 0
        ];
        
        $filename = 'failed_emails/' . date('Y-m-d') . '_failed_emails.json';
        
        try {
            $existingData = [];
            if (Storage::exists($filename)) {
                $existingData = json_decode(Storage::get($filename), true) ?: [];
            }
            
            $existingData[] = $failedEmail;
            
            Storage::put($filename, json_encode($existingData, JSON_PRETTY_PRINT));
            
            Log::info("Failed email logged to file system", [
                'filename' => $filename,
                'to' => $to,
                'subject' => $subject
            ]);
            
        } catch (Exception $e) {
            Log::error("Failed to log email to file system: " . $e->getMessage());
        }
    }
    
    // test all configured providers and return results
    public function testAllProviders()
    {
        $results = [];
        
        foreach ($this->providers as $providerKey => $provider) {
            if (!$provider['enabled']) {
                $results[$providerKey] = [
                    'status' => 'disabled',
                    'message' => 'Provider is disabled'
                ];
                continue;
            }
            
            try {
                $testResult = $this->testProvider($providerKey, $provider);
                $results[$providerKey] = [
                    'status' => 'success',
                    'message' => 'Provider is working',
                    'response_time' => $testResult['response_time'] ?? null
                ];
            } catch (Exception $e) {
                $results[$providerKey] = [
                    'status' => 'failed',
                    'message' => $e->getMessage()
                ];
            }
        }
        
        return $results;
    }
    
    // test a single provider
    private function testProvider($providerKey, $provider)
    {
        $startTime = microtime(true);
        
        switch ($providerKey) {
            case 'brevo':
                $response = Http::withHeaders([
                    'api-key' => $provider['config']['api_key'],
                ])->get('https://api.brevo.com/v3/account');
                break;
                
            case 'sendgrid':
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $provider['config']['api_key'],
                ])->get('https://api.sendgrid.com/v3/user/profile');
                break;
                
            case 'mailgun':
                $response = Http::withBasicAuth('api', $provider['config']['api_key'])
                    ->get("https://api.mailgun.net/v3/{$provider['config']['domain']}");
                break;
                
            case 'smtp':
                // For SMTP, we'll just check if credentials are configured
                if (empty($provider['config']['username']) || empty($provider['config']['password'])) {
                    throw new Exception('SMTP credentials not configured');
                }
                $response = new class {
                    public function successful() { return true; }
                    public function body() { return 'SMTP configuration valid'; }
                };
                break;
                
            default:
                throw new Exception("Unknown provider: $providerKey");
        }
        
        $responseTime = (microtime(true) - $startTime) * 1000; // Convert to milliseconds
        
        if (!$response->successful()) {
            throw new Exception("Provider test failed: " . $response->body());
        }
        
        return [
            'response_time' => round($responseTime, 2)
        ];
    }
    
    // get email stats for the last x days
    public function getEmailStats($days = 7)
    {
        try {
            $stats = \DB::table('email_logs')
                ->where('sent_at', '>=', now()->subDays($days))
                ->selectRaw('
                    provider,
                    status,
                    COUNT(*) as count,
                    DATE(sent_at) as date
                ')
                ->groupBy('provider', 'status', 'date')
                ->orderBy('date', 'desc')
                ->get();
                
            return $stats->groupBy(['provider', 'status']);
            
        } catch (Exception $e) {
            Log::warning("Failed to get email stats: " . $e->getMessage());
            return collect();
        }
    }
    
    // retry any emails that failed previously
    public function retryFailedEmails()
    {
        $retryCount = 0;
        $files = Storage::files('failed_emails');
        
        foreach ($files as $file) {
            try {
                $failedEmails = json_decode(Storage::get($file), true);
                
                if (!is_array($failedEmails)) {
                    continue;
                }
                
                $remainingEmails = [];
                
                foreach ($failedEmails as $email) {
                    if (($email['retry_count'] ?? 0) >= 3) {
                        // Max retries reached, keep in file
                        $remainingEmails[] = $email;
                        continue;
                    }
                    
                    $result = $this->sendEmail(
                        $email['to'],
                        $email['subject'],
                        $email['content']
                    );
                    
                    if ($result['success']) {
                        $retryCount++;
                        Log::info("Successfully retried failed email", [
                            'to' => $email['to'],
                            'subject' => $email['subject']
                        ]);
                    } else {
                        // Increment retry count and keep in file
                        $email['retry_count'] = ($email['retry_count'] ?? 0) + 1;
                        $email['last_retry'] = now()->toISOString();
                        $remainingEmails[] = $email;
                    }
                }
                
                // Update file with remaining failed emails
                if (empty($remainingEmails)) {
                    Storage::delete($file);
                } else {
                    Storage::put($file, json_encode($remainingEmails, JSON_PRETTY_PRINT));
                }
                
            } catch (Exception $e) {
                Log::error("Failed to process failed emails file: $file", [
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        return $retryCount;
    }
}