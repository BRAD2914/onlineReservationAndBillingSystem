<?php

return [
    /*
    |--------------------------------------------------------------------------
    | System Monitoring Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration options for the system monitoring
    | and alerting system.
    |
    */

    'enabled' => env('MONITORING_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Alert Thresholds
    |--------------------------------------------------------------------------
    |
    | Define thresholds for various system metrics. When these thresholds
    | are exceeded, alerts will be generated.
    |
    */
    'thresholds' => [
        'cpu_usage' => env('MONITORING_CPU_THRESHOLD', 80),
        'memory_usage' => env('MONITORING_MEMORY_THRESHOLD', 85),
        'disk_usage' => env('MONITORING_DISK_THRESHOLD', 90),
        'response_time' => env('MONITORING_RESPONSE_TIME_THRESHOLD', 2000), // milliseconds
        'error_rate' => env('MONITORING_ERROR_RATE_THRESHOLD', 5), // percentage
        'database_connections' => env('MONITORING_DB_CONNECTION_THRESHOLD', 80), // percentage
        'email_queue_size' => env('MONITORING_EMAIL_QUEUE_THRESHOLD', 100),
        'log_file_size' => env('MONITORING_LOG_FILE_SIZE_THRESHOLD', 100), // MB
    ],

    /*
    |--------------------------------------------------------------------------
    | Email Redundancy Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for email redundancy and failover system.
    |
    */
    'email_redundancy' => [
        'enabled' => env('EMAIL_REDUNDANCY_ENABLED', true),
        'max_retries' => env('EMAIL_MAX_RETRIES', 3),
        'retry_delay' => env('EMAIL_RETRY_DELAY', 60), // seconds
        
        'providers' => [
            'brevo' => [
                'enabled' => env('BREVO_ENABLED', true),
                'priority' => 1,
                'api_key' => env('BREVO_API_KEY'),
                'sender_email' => env('BREVO_SENDER_EMAIL'),
                'sender_name' => env('BREVO_SENDER_NAME', 'Casa Rafael'),
            ],
            
            'smtp_fallback' => [
                'enabled' => env('SMTP_FALLBACK_ENABLED', true),
                'priority' => 2,
                'host' => env('SMTP_FALLBACK_HOST', 'smtp.gmail.com'),
                'port' => env('SMTP_FALLBACK_PORT', 587),
                'username' => env('SMTP_FALLBACK_USERNAME'),
                'password' => env('SMTP_FALLBACK_PASSWORD'),
                'encryption' => env('SMTP_FALLBACK_ENCRYPTION', 'tls'),
            ],
            
            'sendgrid' => [
                'enabled' => env('SENDGRID_ENABLED', false),
                'priority' => 3,
                'api_key' => env('SENDGRID_API_KEY'),
            ],
            
            'mailgun' => [
                'enabled' => env('MAILGUN_ENABLED', false),
                'priority' => 4,
                'api_key' => env('MAILGUN_API_KEY'),
                'domain' => env('MAILGUN_DOMAIN'),
            ],
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Database Optimization Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for automated database optimization and maintenance.
    |
    */
    'database_optimization' => [
        'enabled' => env('DB_OPTIMIZATION_ENABLED', true),
        'auto_optimize' => env('DB_AUTO_OPTIMIZE', true),
        'optimization_schedule' => env('DB_OPTIMIZATION_SCHEDULE', 'daily'),
        
        'cleanup_rules' => [
            'activity_logs' => [
                'enabled' => true,
                'retention_days' => env('ACTIVITY_LOGS_RETENTION', 90),
            ],
            'email_logs' => [
                'enabled' => true,
                'retention_days' => env('EMAIL_LOGS_RETENTION', 30),
            ],
            'sessions' => [
                'enabled' => true,
                'retention_days' => env('SESSION_RETENTION', 7),
            ],
            'cancelled_bookings' => [
                'enabled' => true,
                'retention_days' => env('CANCELLED_BOOKINGS_RETENTION', 365),
            ],
        ],
        
        'index_optimization' => [
            'enabled' => true,
            'auto_create_indexes' => env('DB_AUTO_CREATE_INDEXES', true),
            'analyze_slow_queries' => env('DB_ANALYZE_SLOW_QUERIES', true),
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Alert Notification Configuration
    |--------------------------------------------------------------------------
    |
    | Configure how and where alerts should be sent.
    |
    */
    'alerts' => [
        'enabled' => env('ALERTS_ENABLED', true),
        
        'channels' => [
            'email' => [
                'enabled' => env('ALERT_EMAIL_ENABLED', true),
                'recipients' => explode(',', env('ALERT_EMAIL_RECIPIENTS', 'admin@casarafael.com')),
                'severity_threshold' => env('ALERT_EMAIL_SEVERITY', 'medium'), // low, medium, high, critical
            ],
            
            'log' => [
                'enabled' => env('ALERT_LOG_ENABLED', true),
                'channel' => env('ALERT_LOG_CHANNEL', 'single'),
            ],
            
            'database' => [
                'enabled' => env('ALERT_DB_ENABLED', true),
                'table' => 'system_alerts',
            ],
            
            'slack' => [
                'enabled' => env('ALERT_SLACK_ENABLED', false),
                'webhook_url' => env('SLACK_WEBHOOK_URL'),
                'channel' => env('SLACK_ALERT_CHANNEL', '#alerts'),
                'severity_threshold' => env('ALERT_SLACK_SEVERITY', 'high'),
            ],
        ],
        
        'rate_limiting' => [
            'enabled' => true,
            'max_alerts_per_hour' => env('MAX_ALERTS_PER_HOUR', 10),
            'duplicate_suppression_minutes' => env('DUPLICATE_ALERT_SUPPRESSION', 60),
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Health Check Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for automated health checks and monitoring intervals.
    |
    */
    'health_checks' => [
        'enabled' => env('HEALTH_CHECKS_ENABLED', true),
        'interval_minutes' => env('HEALTH_CHECK_INTERVAL', 5),
        'timeout_seconds' => env('HEALTH_CHECK_TIMEOUT', 30),
        
        'checks' => [
            'database' => [
                'enabled' => true,
                'timeout' => 10,
                'critical' => true,
            ],
            'email' => [
                'enabled' => true,
                'timeout' => 15,
                'critical' => false,
            ],
            'storage' => [
                'enabled' => true,
                'timeout' => 5,
                'critical' => true,
            ],
            'performance' => [
                'enabled' => true,
                'timeout' => 10,
                'critical' => false,
            ],
            'security' => [
                'enabled' => true,
                'timeout' => 20,
                'critical' => false,
            ],
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Reporting Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for automated reporting and health summaries.
    |
    */
    'reporting' => [
        'enabled' => env('MONITORING_REPORTING_ENABLED', true),
        'daily_summary' => env('DAILY_HEALTH_SUMMARY', true),
        'weekly_report' => env('WEEKLY_HEALTH_REPORT', true),
        'monthly_report' => env('MONTHLY_HEALTH_REPORT', true),
        
        'recipients' => explode(',', env('HEALTH_REPORT_RECIPIENTS', 'admin@casarafael.com')),
        
        'storage' => [
            'retention_days' => env('HEALTH_REPORT_RETENTION', 90),
            'format' => env('HEALTH_REPORT_FORMAT', 'json'), // json, csv, pdf
        ]
    ]
];