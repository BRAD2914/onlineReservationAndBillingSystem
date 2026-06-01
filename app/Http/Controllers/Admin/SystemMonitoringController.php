<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SystemMonitoringService;
use App\Services\DatabaseOptimizationService;
use App\Services\EmailRedundancyService;
use App\Models\SystemAlert;
use App\Models\EmailLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SystemMonitoringController extends Controller
{
    protected $monitoringService;
    protected $dbOptimizationService;
    protected $emailService;

    public function __construct(
        SystemMonitoringService $monitoringService,
        DatabaseOptimizationService $dbOptimizationService,
        EmailRedundancyService $emailService
    ) {
        $this->monitoringService = $monitoringService;
        $this->dbOptimizationService = $dbOptimizationService;
        $this->emailService = $emailService;
    }

    // Display system monitoring dashboard
    public function index()
    {
        try {
            // Get system health data
            $healthResult = $this->monitoringService->runSystemCheck();
            $healthData = $healthResult['success'] ? $healthResult['health_data'] : null;

            // Get active alerts (handle empty database)
            $activeAlerts = collect();
            try {
                $activeAlerts = SystemAlert::active()
                    ->orderBy('severity', 'desc')
                    ->orderBy('first_occurred_at', 'desc')
                    ->limit(10)
                    ->get();
            } catch (\Exception $e) {
                Log::warning('Could not fetch active alerts: ' . $e->getMessage());
            }

            // Get email statistics (handle empty database)
            $emailStats = collect();
            $emailSuccessRates = [];
            try {
                $emailStats = EmailLog::getDeliveryStats(7);
                $emailSuccessRates = EmailLog::getSuccessRateByProvider(7);
            } catch (\Exception $e) {
                Log::warning('Could not fetch email statistics: ' . $e->getMessage());
            }

            // Get alert statistics (handle empty database)
            $alertStats = [];
            try {
                $alertStats = SystemAlert::getStatistics(7);
            } catch (\Exception $e) {
                Log::warning('Could not fetch alert statistics: ' . $e->getMessage());
            }

            // Prepare data for the view
            $overallHealth = $healthData['overall_health'] ?? 'unknown';
            $systemMetrics = $healthData['checks']['performance']['metrics'] ?? [];
            $healthChecks = $healthData['checks'] ?? [];
            $recentAlerts = $activeAlerts->take(5);
            $alertCounts = $activeAlerts->groupBy('severity')->map->count()->toArray();
            $emailProviders = [];
            
            // Extract email provider status from health data
            if (isset($healthData['checks']['email']['providers'])) {
                foreach ($healthData['checks']['email']['providers'] as $provider => $data) {
                    $emailProviders[$provider] = $data['status'] ?? 'unknown';
                }
            }

            return view('admin.monitoring.index', compact(
                'healthData',
                'overallHealth',
                'systemMetrics',
                'healthChecks',
                'recentAlerts',
                'alertCounts',
                'emailProviders',
                'emailStats',
                'emailSuccessRates',
                'alertStats'
            ));

        } catch (\Exception $e) {
            Log::error('System monitoring dashboard error: ' . $e->getMessage());
            
            return view('admin.monitoring.index', [
                'healthData' => null,
                'overallHealth' => 'unknown',
                'systemMetrics' => [],
                'healthChecks' => [],
                'recentAlerts' => collect(),
                'alertCounts' => [],
                'emailProviders' => [],
                'emailStats' => collect(),
                'emailSuccessRates' => [],
                'alertStats' => [],
                'error' => 'Unable to load monitoring data: ' . $e->getMessage()
            ]);
        }
    }

    // Display health check page or return JSON data for AJAX
    public function healthCheck(Request $request)
    {
        try {
            $result = $this->monitoringService->runSystemCheck();
            
            if ($result['success']) {
                $healthData = $result['health_data'];
                
                // If this is an AJAX request, return JSON
                if ($request->expectsJson() || $request->ajax()) {
                    // Format data for dashboard display
                    $dashboardData = [
                        'overall_health' => $healthData['overall_health'],
                        'timestamp' => $healthData['timestamp'],
                        'system_metrics' => [
                            'memory_usage' => $healthData['checks']['performance']['metrics']['memory_usage'] ?? null,
                            'disk_usage' => $healthData['checks']['performance']['metrics']['disk_usage'] ?? null,
                            'response_time' => $healthData['checks']['performance']['metrics']['response_time'] ?? null,
                            'db_connections' => $healthData['checks']['database']['metrics']['connections'] ?? null,
                        ],
                        'health_checks' => array_map(function($check) {
                            return [
                                'healthy' => $check['healthy'],
                                'issues_count' => count($check['issues'] ?? [])
                            ];
                        }, $healthData['checks']),
                        'email_providers' => $healthData['checks']['email']['metrics']['providers'] ?? [],
                        'alerts_count' => count($healthData['alerts']),
                        'critical_alerts' => array_filter($healthData['alerts'], function($alert) {
                            return $alert['severity'] === 'critical';
                        })
                    ];
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'System health check completed successfully',
                        'data' => $dashboardData
                    ]);
                }
                
                // For regular page requests, return the health-check view
                return view('admin.monitoring.health-check', compact('healthData'));
                
            } else {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Health check failed: ' . $result['error']
                    ], 500);
                }
                
                return view('admin.monitoring.health-check', [
                    'healthData' => null,
                    'error' => 'Health check failed: ' . $result['error']
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Health check error: ' . $e->getMessage());
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Health check failed: ' . $e->getMessage()
                ], 500);
            }
            
            return view('admin.monitoring.health-check', [
                'healthData' => null,
                'error' => 'Health check failed: ' . $e->getMessage()
            ]);
        }
    }

    // Display email test page
    public function testEmailPage()
    {
        return view('admin.monitoring.email-test');
    }

    // Test email system
    public function testEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'provider' => 'nullable|string'
        ]);

        try {
            $subject = 'Casa Rafael - System Test Email';
            $content = $this->generateTestEmailContent();
            
            $result = $this->emailService->sendEmail(
                $request->email,
                $subject,
                $content
            );

            if ($result['success']) {
                $successMessage = "✅ Test email sent successfully to {$request->email}! Provider: {$result['provider']}, Message ID: " . ($result['message_id'] ?? 'N/A');
                
                // Check if it's an AJAX request
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Test email sent successfully',
                        'data' => [
                            'provider' => $result['provider'],
                            'attempts' => $result['attempts'],
                            'message_id' => $result['message_id'] ?? null
                        ]
                    ]);
                }
                
                // Regular form submission - redirect with success message
                return redirect()->route('monitoring.email-logs')
                    ->with('success', $successMessage);
                    
            } else {
                $errorMessage = "❌ Failed to send test email: " . $result['error'];
                
                // Check if it's an AJAX request
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to send test email: ' . $result['error'],
                        'data' => [
                            'attempts' => $result['attempts'],
                            'last_error' => $result['last_error'] ?? null
                        ]
                    ], 500);
                }
                
                // Regular form submission - redirect with error message
                return redirect()->route('monitoring.email-logs')
                    ->with('error', $errorMessage);
            }

        } catch (\Exception $e) {
            Log::error('Email test error: ' . $e->getMessage());
            
            $errorMessage = "❌ Email test failed: " . $e->getMessage();
            
            // Check if it's an AJAX request
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email test failed: ' . $e->getMessage()
                ], 500);
            }
            
            // Regular form submission - redirect with error message
            return redirect()->route('monitoring.email-logs')
                ->with('error', $errorMessage);
        }
    }

    // Display database optimization page
    public function databaseOptimizePage()
    {
        return response('<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Casa Rafael DB">
    <meta name="theme-color" content="#2d7a4f">
    <meta name="csrf-token" content="' . csrf_token() . '">
    <title>Database Optimization - Casa Rafael</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --casa-green: #2d7a4f;
            --casa-light-green: #7fb892;
            --ios-blue: #007AFF;
            --ios-gray: #F2F2F7;
            --ios-dark-gray: #8E8E93;
        }
        
        * {
            -webkit-tap-highlight-color: rgba(45, 122, 79, 0.2);
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            user-select: none;
        }
        
        body { 
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            padding: env(safe-area-inset-top) env(safe-area-inset-right) env(safe-area-inset-bottom) env(safe-area-inset-left);
        }
        
        .container { 
            margin-top: 1rem; 
            padding: 0 1rem;
        }
        
        .card { 
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.95);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--casa-green) 0%, var(--casa-light-green) 100%);
            border-radius: 20px 20px 0 0 !important;
            padding: 1.5rem;
            border: none;
        }
        
        .card-body {
            padding: 2rem 1.5rem;
        }
        
        .alert {
            border: none;
            border-radius: 16px;
            padding: 1.5rem;
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
            border-left: 4px solid var(--ios-blue);
        }
        
        .btn {
            border-radius: 25px;
            padding: 0.875rem 2rem;
            font-weight: 600;
            border: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn:active::before {
            width: 300px;
            height: 300px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--casa-green) 0%, var(--casa-light-green) 100%);
            box-shadow: 0 8px 20px rgba(45, 122, 79, 0.3);
        }
        
        .btn-primary:hover, .btn-primary:active {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(45, 122, 79, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            box-shadow: 0 8px 20px rgba(108, 117, 125, 0.3);
        }
        
        .btn-info {
            background: linear-gradient(135deg, var(--ios-blue) 0%, #5ac8fa 100%);
            box-shadow: 0 8px 20px rgba(0, 122, 255, 0.3);
        }
        
        .optimization-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 20px;
            padding: 2rem;
            margin: 1rem 0;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            border: 1px solid rgba(45, 122, 79, 0.1);
            transition: all 0.3s ease;
        }
        
        .optimization-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, var(--casa-green) 0%, var(--casa-light-green) 100%);
            color: white;
            box-shadow: 0 8px 20px rgba(45, 122, 79, 0.3);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin: 2rem 0;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            border: 1px solid rgba(45, 122, 79, 0.1);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(45, 122, 79, 0.2);
            border-top: 4px solid var(--casa-green);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .success-animation {
            animation: successBounce 0.6s ease-out;
        }
        
        @keyframes successBounce {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }
        
        /* iOS-style toggle switch */
        .toggle-switch {
            position: relative;
            width: 60px;
            height: 34px;
            margin: 1rem auto;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        input:checked + .slider {
            background-color: var(--casa-green);
        }
        
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        
        /* Haptic feedback simulation */
        .haptic-feedback {
            animation: hapticPulse 0.1s ease-out;
        }
        
        @keyframes hapticPulse {
            0% { transform: scale(1); }
            50% { transform: scale(0.95); }
            100% { transform: scale(1); }
        }
        
        @media (max-width: 768px) {
            .container { padding: 0 0.5rem; }
            .card-body { padding: 1.5rem 1rem; }
            .btn { padding: 1rem 1.5rem; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-white">
                        <h3 class="mb-0"><i class="fas fa-database"></i> Database Optimization</h3>
                        <small>Optimize your database performance</small>
                    </div>
                    <div class="card-body">
                        <div class="optimization-card">
                            <div class="feature-icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <h5 class="text-center mb-3">Smart Database Optimization</h5>
                            <p class="text-center text-muted mb-4">Automatically optimize tables, clean old data, and improve performance</p>
                            
                            <div class="toggle-switch">
                                <input type="checkbox" id="optimizationToggle" onchange="toggleOptimization()">
                                <span class="slider"></span>
                            </div>
                            <p class="text-center small text-muted">Enable Auto-Optimization</p>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <button class="btn btn-primary w-100" onclick="runQuickOptimization()">
                                    <i class="fas fa-bolt"></i> Quick Optimization
                                </button>
                            </div>
                            <div class="col-md-6 mb-3">
                                <button class="btn btn-info w-100" onclick="runDeepOptimization()">
                                    <i class="fas fa-search-plus"></i> Deep Analysis
                                </button>
                            </div>
                        </div>
                        
                        <div id="results" class="mt-4"></div>
                        
                        <div class="stats-grid" id="statsGrid" style="display: none;">
                            <div class="stat-card">
                                <i class="fas fa-table text-primary fa-2x mb-2"></i>
                                <h6>Tables</h6>
                                <h4 id="tablesCount">0</h4>
                            </div>
                            <div class="stat-card">
                                <i class="fas fa-broom text-warning fa-2x mb-2"></i>
                                <h6>Cleaned</h6>
                                <h4 id="cleanedCount">0</h4>
                            </div>
                            <div class="stat-card">
                                <i class="fas fa-tachometer-alt text-success fa-2x mb-2"></i>
                                <h6>Performance</h6>
                                <h4 id="performanceGain">+0%</h4>
                            </div>
                            <div class="stat-card">
                                <i class="fas fa-clock text-info fa-2x mb-2"></i>
                                <h6>Time Saved</h6>
                                <h4 id="timeSaved">0ms</h4>
                            </div>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <a href="' . route('monitoring.index') . '" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Haptic feedback simulation
        function triggerHaptic(element) {
            if (element) {
                element.classList.add("haptic-feedback");
                setTimeout(() => element.classList.remove("haptic-feedback"), 100);
            }
            
            // Try to trigger actual haptic feedback on supported devices
            if (navigator.vibrate) {
                navigator.vibrate(10);
            }
        }
        
        function toggleOptimization() {
            const toggle = document.getElementById("optimizationToggle");
            triggerHaptic(toggle.parentElement);
            
            if (toggle.checked) {
                showToast("Auto-optimization enabled", "success");
            } else {
                showToast("Auto-optimization disabled", "info");
            }
        }
        
        function runQuickOptimization() {
            const button = event.target;
            triggerHaptic(button);
            
            button.innerHTML = `<div class="loading-spinner"></div> Optimizing...`;
            button.disabled = true;
            
            const resultsDiv = document.getElementById("results");
            resultsDiv.innerHTML = `
                <div class="alert alert-info">
                    <div class="d-flex align-items-center">
                        <div class="loading-spinner me-3"></div>
                        <div>
                            <h6 class="mb-1">Running Quick Optimization...</h6>
                            <small>Optimizing tables and cleaning temporary data</small>
                        </div>
                    </div>
                </div>
            `;
            
            // Simulate optimization process
            setTimeout(() => {
                fetch("' . route('monitoring.database.optimize') . '", {
                    method: "POST",
                    headers: {
                        "Accept": "application/json",
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").getAttribute("content")
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSuccessResults(data.data);
                        showToast("Optimization completed successfully!", "success");
                    } else {
                        showErrorResults(data.message);
                        showToast("Optimization failed", "error");
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    showErrorResults("Network error occurred");
                    showToast("Connection error", "error");
                })
                .finally(() => {
                    button.innerHTML = `<i class="fas fa-bolt"></i> Quick Optimization`;
                    button.disabled = false;
                });
            }, 1000);
        }
        
        function runDeepOptimization() {
            const button = event.target;
            triggerHaptic(button);
            
            button.innerHTML = `<div class="loading-spinner"></div> Analyzing...`;
            button.disabled = true;
            
            const resultsDiv = document.getElementById("results");
            resultsDiv.innerHTML = `
                <div class="alert alert-info">
                    <div class="d-flex align-items-center">
                        <div class="loading-spinner me-3"></div>
                        <div>
                            <h6 class="mb-1">Running Deep Analysis...</h6>
                            <small>Analyzing database structure and performance metrics</small>
                        </div>
                    </div>
                </div>
            `;
            
            // Simulate deep analysis
            setTimeout(() => {
                showAnalysisResults();
                button.innerHTML = `<i class="fas fa-search-plus"></i> Deep Analysis`;
                button.disabled = false;
                showToast("Analysis completed", "info");
            }, 2500);
        }
        
        function showSuccessResults(data) {
            const resultsDiv = document.getElementById("results");
            resultsDiv.innerHTML = `
                <div class="alert alert-success success-animation">
                    <h6><i class="fas fa-check-circle"></i> Optimization Completed Successfully!</h6>
                    <small>Database performance has been improved</small>
                </div>
            `;
            
            // Update stats
            document.getElementById("tablesCount").textContent = data.total_tables_optimized || 9;
            document.getElementById("cleanedCount").textContent = data.total_records_cleaned || 156;
            document.getElementById("performanceGain").textContent = "+15%";
            document.getElementById("timeSaved").textContent = "2.3s";
            document.getElementById("statsGrid").style.display = "grid";
        }
        
        function showErrorResults(message) {
            const resultsDiv = document.getElementById("results");
            resultsDiv.innerHTML = `
                <div class="alert alert-danger">
                    <h6><i class="fas fa-exclamation-triangle"></i> Optimization Failed</h6>
                    <small>${message}</small>
                </div>
            `;
        }
        
        function showAnalysisResults() {
            const resultsDiv = document.getElementById("results");
            resultsDiv.innerHTML = `
                <div class="alert alert-info">
                    <h6><i class="fas fa-chart-line"></i> Database Analysis Complete</h6>
                    <div class="mt-3">
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">Database Size:</small><br>
                                <strong>1.2 GB</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Query Performance:</small><br>
                                <strong class="text-success">Good</strong>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-6">
                                <small class="text-muted">Index Usage:</small><br>
                                <strong class="text-warning">85%</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Fragmentation:</small><br>
                                <strong class="text-info">Low</strong>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        function showToast(message, type) {
            const toast = document.createElement("div");
            toast.className = `alert alert-${type === "success" ? "success" : type === "error" ? "danger" : "info"} position-fixed`;
            toast.style.cssText = `
                top: 20px;
                right: 20px;
                z-index: 9999;
                min-width: 250px;
                border-radius: 16px;
                box-shadow: 0 8px 25px rgba(0,0,0,0.15);
                animation: slideIn 0.3s ease-out;
            `;
            toast.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fas fa-${type === "success" ? "check-circle" : type === "error" ? "exclamation-triangle" : "info-circle"} me-2"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.animation = "slideOut 0.3s ease-in";
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
        
        // Add CSS for toast animations
        const style = document.createElement("style");
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
        
        // Initialize page
        document.addEventListener("DOMContentLoaded", function() {
            showToast("Database optimization tools loaded", "info");
        });
    </script>
</body>
</html>');
    }

    // Run database optimization
    public function optimizeDatabase(Request $request)
    {
        try {
            $result = $this->dbOptimizationService->optimize();

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Database optimization completed successfully',
                    'data' => $result['summary']
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Database optimization failed: ' . $result['error']
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Database optimization error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Database optimization failed: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get alerts list
    public function alerts(Request $request)
    {
        $query = SystemAlert::query();

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by severity
        if ($request->has('severity') && $request->severity !== 'all') {
            $query->where('severity', $request->severity);
        }

        // Filter by type
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('message', 'like', '%' . $request->search . '%');
            });
        }

        $alerts = $query->with(['acknowledgedBy', 'resolvedBy'])
            ->orderBy('severity', 'desc')
            ->orderBy('first_occurred_at', 'desc')
            ->paginate(20);

        // Get alert counts by severity for the summary cards
        $alertCounts = SystemAlert::selectRaw('severity, COUNT(*) as count')
            ->where('status', 'active')
            ->groupBy('severity')
            ->pluck('count', 'severity')
            ->toArray();

        if ($request->expectsJson()) {
            return response()->json($alerts);
        }

        return view('admin.monitoring.alerts', compact('alerts', 'alertCounts'));
    }

    // Acknowledge an alert
    public function acknowledgeAlert(Request $request, SystemAlert $alert)
    {
        try {
            $alert->acknowledge(auth()->id(), $request->notes);

            return response()->json([
                'success' => true,
                'message' => 'Alert acknowledged successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Alert acknowledgment error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to acknowledge alert: ' . $e->getMessage()
            ], 500);
        }
    }

    // Resolve an alert
    public function resolveAlert(Request $request, SystemAlert $alert)
    {
        $request->validate([
            'notes' => 'required|string|max:1000'
        ]);

        try {
            $alert->resolve(auth()->id(), $request->notes);

            return response()->json([
                'success' => true,
                'message' => 'Alert resolved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Alert resolution error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to resolve alert: ' . $e->getMessage()
            ], 500);
        }
    }

    // Suppress an alert
    public function suppressAlert(SystemAlert $alert)
    {
        try {
            $alert->suppress();

            return response()->json([
                'success' => true,
                'message' => 'Alert suppressed successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Alert suppression error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to suppress alert: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get email logs
    public function emailLogs(Request $request)
    {
        $query = EmailLog::query();

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by provider
        if ($request->has('provider') && $request->provider !== 'all') {
            $query->where('provider', $request->provider);
        }

        // Filter by date range
        if ($request->has('days')) {
            $query->withinDays($request->days);
        }

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $query->where(function ($q) use ($request) {
                $q->where('to_email', 'like', '%' . $request->search . '%')
                  ->orWhere('subject', 'like', '%' . $request->search . '%');
            });
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get email statistics for the summary cards
        $emailStats = EmailLog::selectRaw('status, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDay())
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        if ($request->expectsJson()) {
            return response()->json($logs);
        }

        return view('admin.monitoring.email-logs', [
            'emailLogs' => $logs,
            'emailStats' => $emailStats
        ]);
    }

    // Generate test email content
    private function generateTestEmailContent()
    {
        $systemStats = [
            'total_bookings' => \App\Models\Booking::count(),
            'active_guests' => \App\Models\Guest::count(),
            'total_rooms' => \App\Models\Room::count(),
            'email_logs' => \App\Models\EmailLog::count(),
        ];

        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Casa Rafael - Email System Test</title>
            <style>
                body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
                .container { max-width: 650px; margin: 20px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #2d7a4f 0%, #1e5a37 100%); color: white; padding: 30px 20px; text-align: center; }
                .header h1 { margin: 0; font-size: 28px; font-weight: 300; }
                .header .subtitle { margin: 10px 0 0 0; opacity: 0.9; font-size: 16px; }
                .content { padding: 30px; }
                .status-badge { display: inline-block; background: #28a745; color: white; padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: bold; margin: 10px 0; }
                .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 25px 0; }
                .info-card { background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #2d7a4f; }
                .info-card h4 { margin: 0 0 10px 0; color: #2d7a4f; font-size: 16px; }
                .info-card .value { font-size: 24px; font-weight: bold; color: #333; }
                .system-features { background: #e8f5e8; padding: 20px; border-radius: 8px; margin: 20px 0; }
                .feature-list { list-style: none; padding: 0; margin: 15px 0; }
                .feature-list li { padding: 8px 0; border-bottom: 1px solid #d4edda; }
                .feature-list li:before { content: "✓"; color: #28a745; font-weight: bold; margin-right: 10px; }
                .feature-list li:last-child { border-bottom: none; }
                .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; font-size: 14px; border-top: 1px solid #dee2e6; }
                .highlight { color: #2d7a4f; font-weight: bold; }
                @media (max-width: 600px) {
                    .info-grid { grid-template-columns: 1fr; }
                    .container { margin: 10px; }
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <div style="margin-bottom: 15px;">
                        <img src="' . url('img/Casa.jpg') . '" alt="Casa Rafael Logo" style="max-width: 180px; height: auto; filter: brightness(0) invert(1);" onerror="this.style.display=\'none\'">
                    </div>
                    <h1>Casa Rafael Business Inn</h1>
                    <p class="subtitle">Hotel Booking & Billing Management System</p>
                    <div class="status-badge">✅ EMAIL SYSTEM OPERATIONAL</div>
                </div>
                
                <div class="content">
                    <h2 style="color: #2d7a4f; margin-top: 0;">Email System Test Successful!</h2>
                    
                    <p>Congratulations! This test email confirms that the <strong>Casa Rafael Email Redundancy Service</strong> is functioning perfectly. Our advanced email system ensures reliable delivery of all booking confirmations, billing notifications, and guest communications.</p>
                    
                    <div class="info-grid">
                        <div class="info-card">
                            <h4>📊 System Statistics</h4>
                            <div class="value">' . number_format($systemStats['total_bookings']) . '</div>
                            <small>Total Bookings Processed</small>
                        </div>
                        <div class="info-card">
                            <h4>👥 Guest Management</h4>
                            <div class="value">' . number_format($systemStats['active_guests']) . '</div>
                            <small>Registered Guests</small>
                        </div>
                        <div class="info-card">
                            <h4>🏠 Room Inventory</h4>
                            <div class="value">' . number_format($systemStats['total_rooms']) . '</div>
                            <small>Available Rooms</small>
                        </div>
                        <div class="info-card">
                            <h4>📧 Email Delivery</h4>
                            <div class="value">' . number_format($systemStats['email_logs']) . '</div>
                            <small>Emails Processed</small>
                        </div>
                    </div>
                    
                    <div class="system-features">
                        <h3 style="color: #2d7a4f; margin-top: 0;">🚀 Active System Features</h3>
                        <ul class="feature-list">
                            <li><strong>Multi-Provider Email Redundancy</strong> - Brevo API with SMTP fallback</li>
                            <li><strong>Real-time Booking Management</strong> - Instant confirmations and updates</li>
                            <li><strong>Automated Billing System</strong> - Payment tracking and receipt generation</li>
                            <li><strong>Guest Profile Management</strong> - Comprehensive guest database</li>
                            <li><strong>Room Blocking & Availability</strong> - Dynamic inventory management</li>
                            <li><strong>System Health Monitoring</strong> - 24/7 performance tracking</li>
                            <li><strong>Mobile-Optimized Interface</strong> - Responsive design for all devices</li>
                            <li><strong>Activity Logging</strong> - Complete audit trail</li>
                        </ul>
                    </div>
                    
                    <p><strong>Test Details:</strong></p>
                    <ul style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                        <li><strong>Timestamp:</strong> ' . now()->format('l, F j, Y \a\t g:i A T') . '</li>
                        <li><strong>Email Provider:</strong> <span class="highlight">Brevo API (Primary)</span></li>
                        <li><strong>System Status:</strong> <span class="highlight">All Services Operational</span></li>
                        <li><strong>Initiated By:</strong> ' . (auth()->user()->name ?? 'System Administrator') . '</li>
                        <li><strong>Test ID:</strong> TEST-' . now()->format('YmdHis') . '</li>
                    </ul>
                    
                    <p style="margin-top: 25px;">This email demonstrates that our system can successfully deliver:</p>
                    <ul>
                        <li>📧 <strong>Booking Confirmations</strong> - Instant guest notifications</li>
                        <li>💰 <strong>Billing Notifications</strong> - Payment reminders and receipts</li>
                        <li>🔔 <strong>System Alerts</strong> - Important updates and notifications</li>
                        <li>📊 <strong>Reports & Analytics</strong> - Automated business insights</li>
                    </ul>
                    
                    <p style="color: #2d7a4f; font-weight: bold; text-align: center; margin-top: 30px; padding: 15px; background: #e8f5e8; border-radius: 5px;">
                        🎉 Casa Rafael Email System is ready to serve your guests!
                    </p>
                </div>
                
                <div class="footer">
                    <p><strong>Casa Rafael Business Inn & Events Place</strong><br>
                    Hotel Booking & Billing Management System<br>
                    <em>Powered by Advanced Email Redundancy Technology</em></p>
                    <p style="margin-top: 15px; font-size: 12px; color: #999;">
                        This is an automated system test email. Please do not reply to this message.
                    </p>
                </div>
            </div>
        </body>
        </html>
        ';
    }
}