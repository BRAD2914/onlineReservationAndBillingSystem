<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class SystemAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'alert_id',
        'type',
        'severity',
        'title',
        'message',
        'metadata',
        'status',
        'first_occurred_at',
        'last_occurred_at',
        'occurrence_count',
        'acknowledged_at',
        'acknowledged_by',
        'resolved_at',
        'resolved_by',
        'resolution_notes'
    ];

    protected $casts = [
        'metadata' => 'array',
        'first_occurred_at' => 'datetime',
        'last_occurred_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'resolved_at' => 'datetime'
    ];

    // Get the user who acknowledged this alert
    public function acknowledgedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }

    // Get the user who resolved this alert
    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    // Scope for active alerts
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope for acknowledged alerts
    public function scopeAcknowledged($query)
    {
        return $query->where('status', 'acknowledged');
    }

    // Scope for resolved alerts
    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    // Scope for alerts by severity
    public function scopeBySeverity($query, $severity)
    {
        return $query->where('severity', $severity);
    }

    // Scope for alerts by type
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Scope for critical alerts
    public function scopeCritical($query)
    {
        return $query->where('severity', 'critical');
    }

    // Scope for high priority alerts
    public function scopeHighPriority($query)
    {
        return $query->where('severity', 'high');
    }

    // Scope for recent alerts
    public function scopeRecent($query, $hours = 24)
    {
        return $query->where('first_occurred_at', '>=', Carbon::now()->subHours($hours));
    }

    // Create or update an alert
    public static function createOrUpdate($alertId, $data)
    {
        $alert = self::where('alert_id', $alertId)->first();

        if ($alert) {
            // Update existing alert
            $alert->update([
                'last_occurred_at' => now(),
                'occurrence_count' => $alert->occurrence_count + 1,
                'message' => $data['message'] ?? $alert->message,
                'metadata' => array_merge($alert->metadata ?? [], $data['metadata'] ?? [])
            ]);
        } else {
            // Create new alert
            $alert = self::create([
                'alert_id' => $alertId,
                'type' => $data['type'],
                'severity' => $data['severity'],
                'title' => $data['title'],
                'message' => $data['message'],
                'metadata' => $data['metadata'] ?? [],
                'first_occurred_at' => now(),
                'last_occurred_at' => now(),
                'occurrence_count' => 1
            ]);
        }

        return $alert;
    }

    // Acknowledge this alert
    public function acknowledge($userId = null, $notes = null)
    {
        $this->update([
            'status' => 'acknowledged',
            'acknowledged_at' => now(),
            'acknowledged_by' => $userId,
            'resolution_notes' => $notes
        ]);
    }

    // Resolve this alert
    public function resolve($userId = null, $notes = null)
    {
        $this->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'resolved_by' => $userId,
            'resolution_notes' => $notes
        ]);
    }

    // Suppress this alert
    public function suppress()
    {
        $this->update(['status' => 'suppressed']);
    }

    // Get alert statistics
    public static function getStatistics($days = 7)
    {
        $alerts = self::where('first_occurred_at', '>=', Carbon::now()->subDays($days))->get();

        return [
            'total' => $alerts->count(),
            'by_severity' => $alerts->groupBy('severity')->map->count(),
            'by_type' => $alerts->groupBy('type')->map->count(),
            'by_status' => $alerts->groupBy('status')->map->count(),
            'avg_resolution_time' => $alerts->where('status', 'resolved')
                ->filter(function ($alert) {
                    return $alert->resolved_at && $alert->first_occurred_at;
                })
                ->avg(function ($alert) {
                    return $alert->first_occurred_at->diffInMinutes($alert->resolved_at);
                })
        ];
    }

    // Get active alerts summary
    public static function getActiveSummary()
    {
        return self::active()
            ->selectRaw('severity, type, COUNT(*) as count')
            ->groupBy(['severity', 'type'])
            ->get()
            ->groupBy('severity');
    }

    // Check if alert should be suppressed due to rate limiting
    public static function shouldSuppressAlert($alertId, $maxPerHour = 10)
    {
        $recentCount = self::where('alert_id', $alertId)
            ->where('first_occurred_at', '>=', Carbon::now()->subHour())
            ->count();

        return $recentCount >= $maxPerHour;
    }

    // Clean up old resolved alerts
    public static function cleanup($days = 90)
    {
        return self::where('status', 'resolved')
            ->where('resolved_at', '<', Carbon::now()->subDays($days))
            ->delete();
    }

    // Get severity color for UI
    public function getSeverityColorAttribute()
    {
        return match($this->severity) {
            'critical' => 'red',
            'high' => 'orange',
            'medium' => 'yellow',
            'low' => 'blue',
            default => 'gray'
        };
    }

    // Get severity icon for UI
    public function getSeverityIconAttribute()
    {
        return match($this->severity) {
            'critical' => '🚨',
            'high' => '⚠️',
            'medium' => '⚡',
            'low' => 'ℹ️',
            default => '•'
        };
    }

    // Get type icon for UI
    public function getTypeIconAttribute()
    {
        return match($this->type) {
            'performance' => '📊',
            'database' => '🗄️',
            'email' => '📧',
            'application' => '🖥️',
            'security' => '🔒',
            'storage' => '💾',
            'system' => '⚙️',
            default => '📋'
        };
    }
}