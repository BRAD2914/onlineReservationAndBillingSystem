<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class EmailLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'to_email', 'from_email', 'subject', 'content',
        'provider', 'status', 'message_id', 'error_message',
        'retry_count', 'sent_at', 'metadata'
    ];

    protected $casts = [
        'sent_at'  => 'datetime',
        'metadata' => 'array'
    ];

    // only successful emails
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    // only failed emails
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    // only pending emails
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // emails that still need to be retried
    public function scopeNeedsRetry($query)
    {
        return $query->where('status', 'retry')
                    ->where('retry_count', '<', config('monitoring.email.max_retries', 3));
    }

    // filter by provider name
    public function scopeByProvider($query, $provider)
    {
        return $query->where('provider', $provider);
    }

    // emails within the last x days
    public function scopeWithinDays($query, $days)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays($days));
    }

    // get delivery stats grouped by provider and status
    public static function getDeliveryStats($days = 7)
    {
        return self::selectRaw('
                provider,
                status,
                COUNT(*) as count,
                AVG(CASE WHEN sent_at IS NOT NULL THEN TIMESTAMPDIFF(SECOND, created_at, sent_at) END) as avg_delivery_time
            ')
            ->withinDays($days)
            ->groupBy(['provider', 'status'])
            ->get()
            ->groupBy('provider');
    }

    // get success rate per provider
    public static function getSuccessRateByProvider($days = 7)
    {
        $stats = self::selectRaw('provider, status, COUNT(*) as count')
            ->withinDays($days)
            ->groupBy(['provider', 'status'])
            ->get()
            ->groupBy('provider');

        $successRates = [];
        foreach ($stats as $provider => $statuses) {
            $total      = $statuses->sum('count');
            $successful = $statuses->where('status', 'success')->sum('count');
            $successRates[$provider] = [
                'total'        => $total,
                'successful'   => $successful,
                'success_rate' => $total > 0 ? round(($successful / $total) * 100, 2) : 0
            ];
        }

        return $successRates;
    }

    // get failed emails that are eligible for retry
    public static function getFailedEmailsForRetry()
    {
        return self::needsRetry()
            ->where('created_at', '>=', Carbon::now()->subHours(24))
            ->orderBy('created_at')
            ->get();
    }

    // mark email as successfully sent
    public function markAsSent($provider, $messageId = null)
    {
        $this->update([
            'status'        => 'success',
            'provider'      => $provider,
            'message_id'    => $messageId,
            'sent_at'       => now(),
            'error_message' => null
        ]);
    }

    // mark email as failed and increment retry count
    public function markAsFailed($provider, $errorMessage)
    {
        $this->update([
            'status'        => 'failed',
            'provider'      => $provider,
            'error_message' => $errorMessage,
            'retry_count'   => $this->retry_count + 1
        ]);
    }

    // queue email for retry if under max retries, otherwise mark as failed
    public function markForRetry($errorMessage)
    {
        $maxRetries = config('monitoring.email.max_retries', 3);

        if ($this->retry_count < $maxRetries) {
            $this->update([
                'status'        => 'retry',
                'error_message' => $errorMessage,
                'retry_count'   => $this->retry_count + 1
            ]);
        } else {
            $this->markAsFailed($this->provider, 'Max retries exceeded: ' . $errorMessage);
        }
    }

    // clean up old logs older than x days
    public static function cleanup($days = 30)
    {
        return self::where('created_at', '<', Carbon::now()->subDays($days))->delete();
    }
}
