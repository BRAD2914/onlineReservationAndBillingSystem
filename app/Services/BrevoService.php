<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.brevo.api_key');
    }

    // send a transactional email via brevo api
    public function sendEmail($toEmail, $toName, $subject, $htmlContent, $textContent = null, $params = [])
    {
        try {
            $emailData = [
                'subject' => $subject,
                'sender' => [
                    'name' => config('mail.from.name'),
                    'email' => config('mail.from.address')
                ],
                'to' => [[
                    'email' => $toEmail,
                    'name' => $toName
                ]],
                'htmlContent' => $htmlContent,
                'tags' => ['booking-system', 'transactional']
            ];
            
            // only add textContent if provided
            if ($textContent) {
                $emailData['textContent'] = $textContent;
            }
            
            // only add params if not empty
            if (!empty($params)) {
                $emailData['params'] = $params;
            }
            
            $response = Http::withHeaders([
                'api-key' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.brevo.com/v3/smtp/email', $emailData);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('Brevo API email sent successfully', [
                    'to' => $toEmail,
                    'subject' => $subject,
                    'messageId' => $data['messageId'] ?? 'N/A'
                ]);

                return [
                    'success' => true,
                    'messageId' => $data['messageId'] ?? null,
                    'message' => 'Email sent successfully'
                ];
            } else {
                Log::error('Brevo API email failed', [
                    'to' => $toEmail,
                    'subject' => $subject,
                    'status' => $response->status(),
                    'error' => $response->body()
                ]);

                return [
                    'success' => false,
                    'error' => 'HTTP ' . $response->status() . ': ' . $response->body()
                ];
            }
        } catch (\Exception $e) {
            Log::error('Brevo API email exception', [
                'to' => $toEmail,
                'subject' => $subject,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    // send email using a brevo template by template id
    public function sendTemplateEmail($toEmail, $toName, $templateId, $params = [])
    {
        try {
            $emailData = [
                'templateId' => $templateId,
                'sender' => [
                    'name' => config('mail.from.name'),
                    'email' => config('mail.from.address')
                ],
                'to' => [[
                    'email' => $toEmail,
                    'name' => $toName
                ]],
                'params' => $params,
                'tags' => ['booking-system', 'transactional']
            ];

            $response = Http::withHeaders([
                'api-key' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.brevo.com/v3/smtp/email', $emailData);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('Brevo API template email sent successfully', [
                    'to' => $toEmail,
                    'templateId' => $templateId,
                    'messageId' => $data['messageId'] ?? 'N/A'
                ]);

                return [
                    'success' => true,
                    'messageId' => $data['messageId'] ?? null,
                    'message' => 'Email sent successfully'
                ];
            } else {
                Log::error('Brevo API template email failed', [
                    'to' => $toEmail,
                    'templateId' => $templateId,
                    'status' => $response->status(),
                    'error' => $response->body()
                ]);

                return [
                    'success' => false,
                    'error' => 'HTTP ' . $response->status() . ': ' . $response->body()
                ];
            }
        } catch (\Exception $e) {
            Log::error('Brevo API template email exception', [
                'to' => $toEmail,
                'templateId' => $templateId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    // get brevo account info, useful for checking api key is working
    public function getAccountInfo()
    {
        try {
            $response = Http::withHeaders([
                'api-key' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->get('https://api.brevo.com/v3/account');
            
            if ($response->successful()) {
                $data = $response->json();
                
                return [
                    'success' => true,
                    'data' => [
                        'email' => $data['email'] ?? null,
                        'firstName' => $data['firstName'] ?? null,
                        'lastName' => $data['lastName'] ?? null,
                        'companyName' => $data['companyName'] ?? null,
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'HTTP ' . $response->status() . ': ' . $response->body()
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}
