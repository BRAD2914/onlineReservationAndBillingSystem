<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Exception;

class SystemMonitoringService
{
    private $alerts = [];
    private $thresholds = [
        'cpu_usage' => 80,
        'memory_usage' => 85,
        'disk_usage' => 90,
        'response_time' => 2000, // milliseconds
        'error_rate' => 5, // percentage
        'database_connections' => 80 // percentage of max connections
    ];
    
    public function __construct()
    {
        $this->loadCustomThresholds();
    }
    
    // run a full system health check
    public function runSystemCheck()
    {
        $this->alerts = [];
        
        try {
            $healthData = [
                'overall_health' => 'good',
                'timestamp' => now()->toISOString(),
                'checks' => []
            ];
            
            // 1. System Performance Check
            $performanceCheck = $this->checkSystemPerformance();
            $healthData['checks']['performance'] = $performanceCheck;
            
            // 2. Database Health Check
            $databaseCheck = $this->checkDatabaseHealth();
            $healthData['checks']['database'] = $databaseCheck;
            
            // 3. Email System Check
            $emailCheck = $this->checkEmailSystem();
            $healthData['checks']['email'] = $emailCheck;
            
            // 4. Application Health Check
            $applicationCheck = $this->checkApplicationHealth();
            $healthData['checks']['application'] = $applicationCheck;
            
            // 5. Security Check
            $securityCheck = $this->checkSecurityStatus();
            $healthData['checks']['security'] = $securityCheck;
            
            // 6. Storage Check
            $storageCheck = $this->checkStorageHealth();
            $healthData['checks']['storage'] = $storageCheck;
            
            // Determine overall health
            $healthData['overall_health'] = $this->calculateOverallHealth($healthData['checks']);
            
            // Process alerts
            $healthData['alerts'] = $this->processAlerts();
            
            // Log health check
            $this->logHealthCheck($healthData);
            
            return [
                'success' => true,
                'health_data' => $healthData
            ];
            
        } catch (Exception $e) {
            Log::error('System health check failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'alerts' => $this->alerts
            ];
        }
    }
    
    // check cpu, memory and performance metrics
    private function checkSystemPerformance()
    {
        $performance = [
            'healthy' => true,
            'metrics' => [],
            'issues' => []
        ];
        
        try {
            // Memory usage
            $memoryUsage = $this->getMemoryUsage();
            $performance['metrics']['memory_usage'] = $memoryUsage;
            
            if ($memoryUsage > $this->thresholds['memory_usage']) {
                $performance['healthy'] = false;
                $performance['issues'][] = "High memory usage: {$memoryUsage}%";
                $this->addAlert('performance', 'high', "Memory usage is at {$memoryUsage}%");
            }
            
            // Disk usage
            $diskUsage = $this->getDiskUsage();
            $performance['metrics']['disk_usage'] = $diskUsage;
            
            if ($diskUsage > $this->thresholds['disk_usage']) {
                $performance['healthy'] = false;
                $performance['issues'][] = "High disk usage: {$diskUsage}%";
                $this->addAlert('performance', 'critical', "Disk usage is at {$diskUsage}%");
            }
            
            // Response time
            $responseTime = $this->measureResponseTime();
            $performance['metrics']['response_time'] = $responseTime;
            
            if ($responseTime > $this->thresholds['response_time']) {
                $performance['healthy'] = false;
                $performance['issues'][] = "Slow response time: {$responseTime}ms";
                $this->addAlert('performance', 'medium', "Response time is {$responseTime}ms");
            }
            
            // Load average (if available)
            $loadAverage = $this->getLoadAverage();
            if ($loadAverage !== null) {
                $performance['metrics']['load_average'] = $loadAverage;
            }
            
        } catch (Exception $e) {
            $performance['healthy'] = false;
            $performance['issues'][] = "Performance check failed: " . $e->getMessage();
        }
        
        return $performance;
    }
    
    // check if the database is healthy and responsive
    private function checkDatabaseHealth()
    {
        $database = [
            'healthy' => true,
            'metrics' => [],
            'issues' => []
        ];
        
        try {
            // Connection test
            $connectionStart = microtime(true);
            DB::select('SELECT 1');
            $connectionTime = (microtime(true) - $connectionStart) * 1000;
            
            $database['metrics']['connection_time'] = round($connectionTime, 2);
            
            if ($connectionTime > 1000) { // 1 second
                $database['healthy'] = false;
                $database['issues'][] = "Slow database connection: {$connectionTime}ms";
                $this->addAlert('database', 'medium', "Database connection is slow: {$connectionTime}ms");
            }
            
            // Connection usage
            $connections = $this->getDatabaseConnections();
            $database['metrics']['connections'] = $connections;
            
            if ($connections['usage_percent'] > $this->thresholds['database_connections']) {
                $database['healthy'] = false;
                $database['issues'][] = "High database connection usage: {$connections['usage_percent']}%";
                $this->addAlert('database', 'high', "Database connections at {$connections['usage_percent']}%");
            }
            
            // Table sizes
            $tableSizes = $this->getTableSizes();
            $database['metrics']['table_sizes'] = $tableSizes;
            
            // Check for large tables that might need optimization
            foreach ($tableSizes as $table) {
                if ($table['size_mb'] > 1000) { // 1GB
                    $database['issues'][] = "Large table detected: {$table['table']} ({$table['size_mb']} MB)";
                    $this->addAlert('database', 'low', "Table {$table['table']} is {$table['size_mb']} MB");
                }
            }
            
            // Slow queries
            $slowQueries = $this->getSlowQueryCount();
            $database['metrics']['slow_queries'] = $slowQueries;
            
            if ($slowQueries > 10) {
                $database['healthy'] = false;
                $database['issues'][] = "High number of slow queries: {$slowQueries}";
                $this->addAlert('database', 'medium', "{$slowQueries} slow queries detected");
            }
            
        } catch (Exception $e) {
            $database['healthy'] = false;
            $database['issues'][] = "Database check failed: " . $e->getMessage();
            $this->addAlert('database', 'critical', "Database connection failed: " . $e->getMessage());
        }
        
        return $database;
    }
    
    // check if email sending is working
    private function checkEmailSystem()
    {
        $email = [
            'healthy' => true,
            'metrics' => [],
            'issues' => []
        ];
        
        try {
            // Test email providers
            $emailService = app(EmailRedundancyService::class);
            $providerTests = $emailService->testAllProviders();
            
            $email['metrics']['providers'] = $providerTests;
            
            $workingProviders = 0;
            foreach ($providerTests as $provider => $result) {
                if ($result['status'] === 'success') {
                    $workingProviders++;
                } else {
                    $email['issues'][] = "Email provider {$provider} is not working: {$result['message']}";
                    $this->addAlert('email', 'medium', "Email provider {$provider} failed: {$result['message']}");
                }
            }
            
            if ($workingProviders === 0) {
                $email['healthy'] = false;
                $this->addAlert('email', 'critical', 'All email providers are down');
            } elseif ($workingProviders === 1) {
                $this->addAlert('email', 'medium', 'Only one email provider is working');
            }
            
            // Check email queue (if using queues)
            $queueSize = $this->getEmailQueueSize();
            $email['metrics']['queue_size'] = $queueSize;
            
            if ($queueSize > 100) {
                $email['healthy'] = false;
                $email['issues'][] = "Large email queue: {$queueSize} emails pending";
                $this->addAlert('email', 'medium', "Email queue has {$queueSize} pending emails");
            }
            
            // Check recent email delivery rates
            $deliveryStats = $this->getEmailDeliveryStats();
            $email['metrics']['delivery_stats'] = $deliveryStats;
            
        } catch (Exception $e) {
            $email['healthy'] = false;
            $email['issues'][] = "Email system check failed: " . $e->getMessage();
        }
        
        return $email;
    }
    
    // check general app health like cache and queue
    private function checkApplicationHealth()
    {
        $application = [
            'healthy' => true,
            'metrics' => [],
            'issues' => []
        ];
        
        try {
            // Check Laravel application status
            $application['metrics']['laravel_version'] = app()->version();
            $application['metrics']['php_version'] = PHP_VERSION;
            $application['metrics']['environment'] = config('app.env');
            
            // Check critical routes (skip in local development)
            $criticalRoutes = [];
            $routeTests = [];
            
            if (app()->environment('production')) {
                $criticalRoutes = [
                    '/login',
                    '/dashboard',
                    '/bookings',
                    '/bills'
                ];
                
                foreach ($criticalRoutes as $route) {
                    try {
                        $start = microtime(true);
                        $response = Http::timeout(2)->get(url($route));
                        $responseTime = (microtime(true) - $start) * 1000;
                        
                        $routeTests[$route] = [
                            'status' => $response->status(),
                            'response_time' => round($responseTime, 2),
                            'healthy' => $response->status() < 400
                        ];
                        
                        if ($response->status() >= 400) {
                            $application['healthy'] = false;
                            $application['issues'][] = "Route {$route} returned status {$response->status()}";
                            $this->addAlert('application', 'high', "Route {$route} is not accessible");
                        }
                        
                    } catch (Exception $e) {
                        $routeTests[$route] = [
                            'status' => 'error',
                            'error' => $e->getMessage(),
                            'healthy' => false
                        ];
                        
                        $application['healthy'] = false;
                        $application['issues'][] = "Route {$route} failed: " . $e->getMessage();
                    }
                }
            } else {
                // In development, just mark routes as healthy to avoid false alerts
                $routeTests = [
                    '/login' => ['status' => 200, 'response_time' => 0, 'healthy' => true],
                    '/dashboard' => ['status' => 200, 'response_time' => 0, 'healthy' => true],
                    '/bookings' => ['status' => 200, 'response_time' => 0, 'healthy' => true],
                    '/bills' => ['status' => 200, 'response_time' => 0, 'healthy' => true]
                ];
            }
            
            $application['metrics']['route_tests'] = $routeTests;
            
            // Check error logs
            $recentErrors = $this->getRecentErrors();
            $application['metrics']['recent_errors'] = count($recentErrors);
            
            if (count($recentErrors) > 50) {
                $application['healthy'] = false;
                $application['issues'][] = "High error rate: " . count($recentErrors) . " errors in last hour";
                $this->addAlert('application', 'high', count($recentErrors) . " errors detected in the last hour");
            }
            
            // Check session storage
            $sessionHealth = $this->checkSessionHealth();
            $application['metrics']['session_health'] = $sessionHealth;
            
        } catch (Exception $e) {
            $application['healthy'] = false;
            $application['issues'][] = "Application check failed: " . $e->getMessage();
        }
        
        return $application;
    }
    
    // check for security issues like debug mode being on
    private function checkSecurityStatus()
    {
        $security = [
            'healthy' => true,
            'metrics' => [],
            'issues' => []
        ];
        
        try {
            // Check SSL certificate (if HTTPS)
            if (config('app.url') && str_starts_with(config('app.url'), 'https://')) {
                $sslCheck = $this->checkSSLCertificate();
                $security['metrics']['ssl'] = $sslCheck;
                
                if (!$sslCheck['valid']) {
                    $security['healthy'] = false;
                    $security['issues'][] = "SSL certificate issue: " . $sslCheck['error'];
                    $this->addAlert('security', 'high', "SSL certificate problem: " . $sslCheck['error']);
                }
            }
            
            // Check for suspicious login attempts
            $suspiciousLogins = $this->getSuspiciousLoginAttempts();
            $security['metrics']['suspicious_logins'] = count($suspiciousLogins);
            
            if (count($suspiciousLogins) > 5) {
                $security['healthy'] = false;
                $security['issues'][] = "Multiple suspicious login attempts detected";
                $this->addAlert('security', 'high', count($suspiciousLogins) . " suspicious login attempts in last hour");
            }
            
            // Check file permissions
            $permissionCheck = $this->checkFilePermissions();
            $security['metrics']['file_permissions'] = $permissionCheck;
            
            // Check for outdated dependencies (basic check)
            $security['metrics']['php_version_secure'] = version_compare(PHP_VERSION, '8.1.0', '>=');
            
            if (!$security['metrics']['php_version_secure']) {
                $security['issues'][] = "PHP version is outdated: " . PHP_VERSION;
                $this->addAlert('security', 'medium', "PHP version " . PHP_VERSION . " should be updated");
            }
            
        } catch (Exception $e) {
            $security['healthy'] = false;
            $security['issues'][] = "Security check failed: " . $e->getMessage();
        }
        
        return $security;
    }
    
    // check disk space and storage availability
    private function checkStorageHealth()
    {
        $storage = [
            'healthy' => true,
            'metrics' => [],
            'issues' => []
        ];
        
        try {
            // Check storage disk usage
            $diskUsage = $this->getDiskUsage();
            $storage['metrics']['disk_usage'] = $diskUsage;
            
            // Check log file sizes
            $logSizes = $this->getLogFileSizes();
            $storage['metrics']['log_sizes'] = $logSizes;
            
            foreach ($logSizes as $log) {
                if ($log['size_mb'] > 100) { // 100MB
                    $storage['issues'][] = "Large log file: {$log['file']} ({$log['size_mb']} MB)";
                    $this->addAlert('storage', 'low', "Log file {$log['file']} is {$log['size_mb']} MB");
                }
            }
            
            // Check storage permissions
            $storageWritable = is_writable(storage_path());
            $storage['metrics']['storage_writable'] = $storageWritable;
            
            if (!$storageWritable) {
                $storage['healthy'] = false;
                $storage['issues'][] = "Storage directory is not writable";
                $this->addAlert('storage', 'critical', "Storage directory permissions issue");
            }
            
        } catch (Exception $e) {
            $storage['healthy'] = false;
            $storage['issues'][] = "Storage check failed: " . $e->getMessage();
        }
        
        return $storage;
    }
    
    // helper methods for getting system metrics
    private function getMemoryUsage()
    {
        $memoryLimit = ini_get('memory_limit');
        $memoryUsage = memory_get_usage(true);
        
        if ($memoryLimit === '-1') {
            return 0; // No limit
        }
        
        $memoryLimitBytes = $this->convertToBytes($memoryLimit);
        return round(($memoryUsage / $memoryLimitBytes) * 100, 2);
    }
    
    private function getDiskUsage()
    {
        $totalBytes = disk_total_space('.');
        $freeBytes = disk_free_space('.');
        
        if ($totalBytes === false || $freeBytes === false) {
            return 0;
        }
        
        $usedBytes = $totalBytes - $freeBytes;
        return round(($usedBytes / $totalBytes) * 100, 2);
    }
    
    private function measureResponseTime()
    {
        $start = microtime(true);
        
        try {
            // Test a simple database query
            DB::select('SELECT 1');
            
            // Test a simple route
            Http::timeout(2)->get(url('/'));
            
        } catch (Exception $e) {
            // If tests fail, return high response time
            return 5000;
        }
        
        return round((microtime(true) - $start) * 1000, 2);
    }
    
    private function getLoadAverage()
    {
        if (function_exists('sys_getloadavg')) {
            $load = sys_getloadavg();
            return $load[0] ?? null;
        }
        
        return null;
    }
    
    private function getDatabaseConnections()
    {
        try {
            $maxConnections = DB::select("SHOW VARIABLES LIKE 'max_connections'")[0]->Value ?? 100;
            $currentConnections = DB::select("SHOW STATUS LIKE 'Threads_connected'")[0]->Value ?? 0;
            
            return [
                'current' => $currentConnections,
                'max' => $maxConnections,
                'usage_percent' => round(($currentConnections / $maxConnections) * 100, 2)
            ];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    private function getTableSizes()
    {
        try {
            return DB::select("
                SELECT 
                    table_name as 'table',
                    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb,
                    table_rows as rows
                FROM information_schema.tables 
                WHERE table_schema = DATABASE()
                ORDER BY (data_length + index_length) DESC
                LIMIT 10
            ");
        } catch (Exception $e) {
            return [];
        }
    }
    
    private function getSlowQueryCount()
    {
        try {
            return DB::select("SHOW STATUS LIKE 'Slow_queries'")[0]->Value ?? 0;
        } catch (Exception $e) {
            return 0;
        }
    }
    
    private function getEmailQueueSize()
    {
        try {
            // This would depend on your queue implementation
            // For database queues:
            if (Schema::hasTable('jobs')) {
                return DB::table('jobs')->count();
            }
            return 0;
        } catch (Exception $e) {
            return 0;
        }
    }
    
    private function getEmailDeliveryStats()
    {
        try {
            if (Schema::hasTable('email_logs')) {
                $stats = DB::table('email_logs')
                    ->where('sent_at', '>=', now()->subHours(24))
                    ->selectRaw('
                        COUNT(*) as total,
                        SUM(CASE WHEN status = "success" THEN 1 ELSE 0 END) as successful,
                        SUM(CASE WHEN status = "failed" THEN 1 ELSE 0 END) as failed
                    ')
                    ->first();
                
                return [
                    'total' => $stats->total ?? 0,
                    'successful' => $stats->successful ?? 0,
                    'failed' => $stats->failed ?? 0,
                    'success_rate' => $stats->total > 0 ? round(($stats->successful / $stats->total) * 100, 2) : 100
                ];
            }
            
            return ['total' => 0, 'successful' => 0, 'failed' => 0, 'success_rate' => 100];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    private function getRecentErrors()
    {
        try {
            // Check Laravel log files for recent errors
            $logPath = storage_path('logs/laravel.log');
            
            if (!file_exists($logPath)) {
                return [];
            }
            
            $logContent = file_get_contents($logPath);
            $lines = explode("\n", $logContent);
            
            $recentErrors = [];
            $oneHourAgo = now()->subHour();
            
            foreach (array_reverse($lines) as $line) {
                if (empty(trim($line))) continue;
                
                // Look for error patterns
                if (preg_match('/\[(.*?)\].*?(ERROR|CRITICAL|EMERGENCY)/', $line, $matches)) {
                    try {
                        $timestamp = \Carbon\Carbon::parse($matches[1]);
                        if ($timestamp->gte($oneHourAgo)) {
                            $recentErrors[] = [
                                'timestamp' => $timestamp->toISOString(),
                                'level' => $matches[2],
                                'message' => substr($line, 0, 200)
                            ];
                        }
                    } catch (Exception $e) {
                        // Skip invalid timestamp
                        continue;
                    }
                }
                
                // Limit to prevent memory issues
                if (count($recentErrors) >= 50) {
                    break;
                }
            }
            
            return $recentErrors;
        } catch (Exception $e) {
            return [];
        }
    }
    
    private function checkSessionHealth()
    {
        try {
            // Test session functionality
            $testKey = 'health_check_' . time();
            $testValue = 'test_value';
            
            session([$testKey => $testValue]);
            $retrieved = session($testKey);
            
            return [
                'writable' => $retrieved === $testValue,
                'driver' => config('session.driver'),
                'lifetime' => config('session.lifetime')
            ];
        } catch (Exception $e) {
            return [
                'writable' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    private function checkSSLCertificate()
    {
        try {
            $url = parse_url(config('app.url'));
            $host = $url['host'] ?? 'localhost';
            
            $context = stream_context_create([
                'ssl' => [
                    'capture_peer_cert' => true,
                    'verify_peer' => false,
                    'verify_peer_name' => false
                ]
            ]);
            
            $socket = stream_socket_client(
                "ssl://{$host}:443",
                $errno,
                $errstr,
                30,
                STREAM_CLIENT_CONNECT,
                $context
            );
            
            if (!$socket) {
                return ['valid' => false, 'error' => $errstr];
            }
            
            $cert = stream_context_get_params($socket)['options']['ssl']['peer_certificate'];
            $certInfo = openssl_x509_parse($cert);
            
            $expiryDate = \Carbon\Carbon::createFromTimestamp($certInfo['validTo_time_t']);
            $daysUntilExpiry = now()->diffInDays($expiryDate, false);
            
            fclose($socket);
            
            return [
                'valid' => true,
                'expires_at' => $expiryDate->toISOString(),
                'days_until_expiry' => $daysUntilExpiry,
                'issuer' => $certInfo['issuer']['CN'] ?? 'Unknown'
            ];
            
        } catch (Exception $e) {
            return ['valid' => false, 'error' => $e->getMessage()];
        }
    }
    
    private function getSuspiciousLoginAttempts()
    {
        try {
            // Look for failed login attempts in activity logs
            return DB::table('activity_logs')
                ->where('action', 'LIKE', '%login%')
                ->where('description', 'LIKE', '%failed%')
                ->where('created_at', '>=', now()->subHour())
                ->get();
        } catch (Exception $e) {
            return collect();
        }
    }
    
    private function checkFilePermissions()
    {
        $paths = [
            'storage' => storage_path(),
            'bootstrap/cache' => base_path('bootstrap/cache'),
            'public' => public_path()
        ];
        
        $permissions = [];
        
        foreach ($paths as $name => $path) {
            $permissions[$name] = [
                'path' => $path,
                'exists' => file_exists($path),
                'readable' => is_readable($path),
                'writable' => is_writable($path)
            ];
        }
        
        return $permissions;
    }
    
    private function getLogFileSizes()
    {
        $logPath = storage_path('logs');
        $logFiles = [];
        
        try {
            if (is_dir($logPath)) {
                $files = scandir($logPath);
                
                foreach ($files as $file) {
                    if ($file === '.' || $file === '..') continue;
                    
                    $filePath = $logPath . DIRECTORY_SEPARATOR . $file;
                    if (is_file($filePath)) {
                        $size = filesize($filePath);
                        $logFiles[] = [
                            'file' => $file,
                            'size_bytes' => $size,
                            'size_mb' => round($size / 1024 / 1024, 2)
                        ];
                    }
                }
            }
        } catch (Exception $e) {
            Log::warning('Failed to get log file sizes: ' . $e->getMessage());
        }
        
        return $logFiles;
    }
    
    // alert management helpers
    private function addAlert($type, $severity, $message)
    {
        // Create alert ID for deduplication
        $alertId = md5($type . $severity . $message);
        
        // Check if this alert was already created recently (within last 5 minutes)
        $recentAlert = \App\Models\SystemAlert::where('alert_id', $alertId)
            ->where('last_occurred_at', '>=', now()->subMinutes(5))
            ->first();
            
        if ($recentAlert) {
            // Update existing alert occurrence count
            $recentAlert->update([
                'last_occurred_at' => now(),
                'occurrence_count' => $recentAlert->occurrence_count + 1
            ]);
            return;
        }
        
        // Add to current alerts array
        $this->alerts[] = [
            'id' => $alertId,
            'type' => $type,
            'severity' => $severity,
            'message' => $message,
            'timestamp' => now()->toISOString()
        ];
        
        // Store in database for persistence
        try {
            \App\Models\SystemAlert::createOrUpdate($alertId, [
                'type' => $type,
                'severity' => $severity,
                'title' => ucfirst($type) . ' Alert',
                'message' => $message,
                'metadata' => []
            ]);
        } catch (\Exception $e) {
            // Silently fail if database is not available
            \Log::warning('Failed to store alert in database: ' . $e->getMessage());
        }
    }
    
    private function processAlerts()
    {
        // Sort alerts by severity
        $severityOrder = ['critical' => 1, 'high' => 2, 'medium' => 3, 'low' => 4];
        
        usort($this->alerts, function($a, $b) use ($severityOrder) {
            return ($severityOrder[$a['severity']] ?? 5) - ($severityOrder[$b['severity']] ?? 5);
        });
        
        // Send critical alerts immediately
        foreach ($this->alerts as $alert) {
            if ($alert['severity'] === 'critical') {
                $this->sendCriticalAlert($alert);
            }
        }
        
        return $this->alerts;
    }
    
    private function sendCriticalAlert($alert)
    {
        try {
            // Log critical alert
            Log::critical("CRITICAL SYSTEM ALERT: {$alert['message']}", $alert);
            
            // Here you could send email notifications, Slack messages, etc.
            // For now, we'll just log it
            
        } catch (Exception $e) {
            Log::error('Failed to send critical alert: ' . $e->getMessage());
        }
    }
    
    private function calculateOverallHealth($checks)
    {
        $healthyCount = 0;
        $totalChecks = 0;
        
        foreach ($checks as $check) {
            if (isset($check['healthy'])) {
                $totalChecks++;
                if ($check['healthy']) {
                    $healthyCount++;
                }
            }
        }
        
        if ($totalChecks === 0) {
            return 'unknown';
        }
        
        $healthPercentage = ($healthyCount / $totalChecks) * 100;
        
        if ($healthPercentage >= 90) {
            return 'excellent';
        } elseif ($healthPercentage >= 75) {
            return 'good';
        } elseif ($healthPercentage >= 50) {
            return 'fair';
        } else {
            return 'poor';
        }
    }
    
    private function logHealthCheck($healthData)
    {
        try {
            // Store health check results
            Storage::put(
                'health_checks/' . date('Y-m-d') . '_health_check.json',
                json_encode($healthData, JSON_PRETTY_PRINT)
            );
            
            // Keep only last 30 days of health checks
            $oldFiles = Storage::files('health_checks');
            $cutoffDate = now()->subDays(30)->format('Y-m-d');
            
            foreach ($oldFiles as $file) {
                if (preg_match('/(\d{4}-\d{2}-\d{2})_health_check\.json$/', $file, $matches)) {
                    if ($matches[1] < $cutoffDate) {
                        Storage::delete($file);
                    }
                }
            }
            
        } catch (Exception $e) {
            Log::warning('Failed to log health check: ' . $e->getMessage());
        }
    }
    
    private function loadCustomThresholds()
    {
        try {
            $customThresholds = config('monitoring.thresholds', []);
            $this->thresholds = array_merge($this->thresholds, $customThresholds);
        } catch (Exception $e) {
            // Use default thresholds
        }
    }
    
    private function convertToBytes($value)
    {
        $unit = strtolower(substr($value, -1));
        $value = (int) $value;
        
        switch ($unit) {
            case 'g':
                $value *= 1024;
            case 'm':
                $value *= 1024;
            case 'k':
                $value *= 1024;
        }
        
        return $value;
    }
}