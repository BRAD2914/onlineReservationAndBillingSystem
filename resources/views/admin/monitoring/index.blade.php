@extends('layouts.app')

@section('title', 'System Monitoring')
@section('page-title', 'System Monitoring')

@section('content')
<div class="dash-header" style="background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%);">
    <div>
        <h3><i class="fas fa-heartbeat"></i> System Monitoring Dashboard</h3>
        <p>Real-time system health and performance monitoring</p>
    </div>
    <div class="dash-header-actions">
        <button onclick="window.location.reload()" class="quick-action-btn" style="background:rgba(255,255,255,.2); color:#fff; border:2px solid #fff;">
            <i class="fas fa-sync-alt"></i> Refresh
        </button>
        @php
            $hc = $overallHealth ?? 'unknown';
            $hcColor = ['excellent'=>'#43a047','good'=>'#1e88e5','fair'=>'#ffa726','poor'=>'#e53935'][$hc] ?? '#8392ab';
        @endphp
        <span class="quick-action-btn" style="background:{{ $hcColor }}; color:#fff; cursor:default;">
            <i class="fas fa-heartbeat"></i> {{ ucfirst($hc) }}
        </span>
    </div>
</div>

@if(isset($error))
<div class="alert alert-danger" style="border-radius:.625rem; border-left:4px solid #e53935; margin-bottom:1.5rem;">
    <i class="fas fa-exclamation-triangle"></i> {{ $error }}
</div>
@endif

<!-- Quick Access -->
<div class="section-title"><i class="fas fa-th-large"></i> Monitoring Tools</div>
<div class="stat-grid stat-grid-3" style="margin-bottom:2.5rem;">
    @php
        $tools = [
            ['icon'=>'fa-heartbeat','color'=>'#1e88e5','title'=>'Health Check','desc'=>'Comprehensive system health monitoring','route'=>'monitoring.health-check','btn'=>'Run Check'],
            ['icon'=>'fa-exclamation-triangle','color'=>'#ffa726','title'=>'System Alerts','desc'=>'View and manage system alerts','route'=>'monitoring.alerts','btn'=>'View Alerts','count'=>isset($alertCounts) ? array_sum($alertCounts) : 0],
            ['icon'=>'fa-envelope','color'=>'#43a047','title'=>'Email Logs','desc'=>'Monitor email delivery and logs','route'=>'monitoring.email-logs','btn'=>'View Logs'],
        ];
    @endphp
    @foreach($tools as $t)
    <div class="stat-card" style="display:flex; flex-direction:column; justify-content:space-between;">
        <div>
            <div class="stat-icon" style="background:{{ $t['color'] }}; margin-bottom:1rem;">
                <i class="fas {{ $t['icon'] }}"></i>
            </div>
            <h5 style="color:#344767; font-weight:700; margin-bottom:.5rem;">{{ $t['title'] }}</h5>
            <p style="color:#8392ab; font-size:.875rem; margin-bottom:1.5rem;">{{ $t['desc'] }}</p>
        </div>
        <a href="{{ route($t['route']) }}" class="quick-action-btn" style="background:{{ $t['color'] }}; color:#fff; justify-content:center;">
            <i class="fas fa-play"></i> {{ $t['btn'] }}
            @if(!empty($t['count']) && $t['count'] > 0)
                <span style="background:rgba(255,255,255,.3); padding:.15rem .5rem; border-radius:1rem; font-size:.75rem;">{{ $t['count'] }}</span>
            @endif
        </a>
    </div>
    @endforeach
</div>

<!-- System Metrics -->
<div class="section-title"><i class="fas fa-chart-line"></i> System Metrics</div>
<div class="stat-grid stat-grid-4" style="margin-bottom:2.5rem;">
    @php
        $mem  = $systemMetrics['memory_usage'] ?? null;
        $disk = $systemMetrics['disk_usage']   ?? null;
        $resp = $systemMetrics['response_time'] ?? null;
        $dbConn = $healthData['checks']['database']['metrics']['connections']['current'] ?? null;
        $dbMax  = $healthData['checks']['database']['metrics']['connections']['max'] ?? null;
    @endphp
    <!-- Memory -->
    <div class="stat-card" style="border-left:4px solid #1e88e5;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:1rem;">
            <div>
                <div class="stat-label">Memory Usage</div>
                <div class="stat-value">{{ $mem !== null ? number_format($mem,1).'%' : 'N/A' }}</div>
            </div>
            <div class="stat-icon" style="background:rgba(30,136,229,.1); color:#1e88e5;"><i class="fas fa-memory"></i></div>
        </div>
        @if($mem !== null)
        <div style="height:6px; background:#e9ecef; border-radius:3px; overflow:hidden;">
            <div style="height:100%; width:{{ $mem }}%; background:{{ $mem>85?'#e53935':($mem>70?'#ffa726':'#1e88e5') }}; border-radius:3px;"></div>
        </div>
        @endif
    </div>
    <!-- Disk -->
    <div class="stat-card" style="border-left:4px solid {{ $disk!==null&&$disk>90?'#e53935':'#43a047' }};">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:1rem;">
            <div>
                <div class="stat-label">Disk Usage</div>
                <div class="stat-value">{{ $disk !== null ? number_format($disk,1).'%' : 'N/A' }}</div>
            </div>
            <div class="stat-icon" style="background:rgba(67,160,71,.1); color:#43a047;"><i class="fas fa-hdd"></i></div>
        </div>
        @if($disk !== null)
        <div style="height:6px; background:#e9ecef; border-radius:3px; overflow:hidden;">
            <div style="height:100%; width:{{ $disk }}%; background:{{ $disk>90?'#e53935':($disk>80?'#ffa726':'#43a047') }}; border-radius:3px;"></div>
        </div>
        @endif
    </div>
    <!-- DB Connections -->
    <div class="stat-card" style="border-left:4px solid #17a2b8;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
            <div>
                <div class="stat-label">DB Connections</div>
                <div class="stat-value">{{ $dbConn ?? 'N/A' }}</div>
                @if($dbMax) <div class="stat-sub">of {{ $dbMax }} max</div> @endif
            </div>
            <div class="stat-icon" style="background:rgba(23,162,184,.1); color:#17a2b8;"><i class="fas fa-database"></i></div>
        </div>
    </div>
    <!-- Response Time -->
    <div class="stat-card" style="border-left:4px solid #ffa726;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
            <div>
                <div class="stat-label">Response Time</div>
                <div class="stat-value">{{ $resp !== null ? number_format($resp,0) : 'N/A' }}<span style="font-size:1rem; color:#8392ab;">ms</span></div>
            </div>
            <div class="stat-icon" style="background:rgba(255,167,38,.1); color:#ffa726;"><i class="fas fa-clock"></i></div>
        </div>
    </div>
</div>

<!-- Alerts -->
@if(isset($healthData['alerts']) && count($healthData['alerts']) > 0)
<div class="card mb-4">
    <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5; display:flex; justify-content:space-between; align-items:center;">
        <h6 class="section-title mb-0" style="color:#ffa726;"><i class="fas fa-exclamation-triangle"></i> Recent Alerts
            <span class="badge-modern badge-partial" style="margin-left:.5rem;">{{ count($healthData['alerts']) }}</span>
        </h6>
        <a href="{{ route('monitoring.alerts') }}" class="btn btn-primary btn-sm"><i class="fas fa-list"></i> View All</a>
    </div>
    <div class="card-body" style="padding:0; overflow-x:auto;">
        <table class="table-modern">
            <thead><tr><th>Severity</th><th>Type</th><th>Message</th><th>Time</th></tr></thead>
            <tbody>
                @foreach(array_slice($healthData['alerts'],0,10) as $alert)
                @php
                    $sc = ['critical'=>'badge-cancelled','high'=>'badge-partial','medium'=>'badge-confirmed','low'=>'badge-checked_out'];
                @endphp
                <tr>
                    <td><span class="badge-modern {{ $sc[$alert['severity']] ?? '' }}">{{ ucfirst($alert['severity']) }}</span></td>
                    <td><span class="badge-modern" style="background:#f8f9fa; color:#344767;">{{ ucfirst($alert['type']) }}</span></td>
                    <td style="color:#344767; font-size:.875rem; max-width:500px;">{{ $alert['message'] }}</td>
                    <td style="color:#8392ab; font-size:.875rem; white-space:nowrap;">{{ \Carbon\Carbon::parse($alert['timestamp'])->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div style="padding:1.5rem; background:#e8f5e9; border-radius:.75rem; border-left:4px solid #43a047; margin-bottom:2rem; display:flex; align-items:center; gap:1rem;">
    <i class="fas fa-check-circle" style="font-size:2rem; color:#43a047;"></i>
    <div>
        <strong style="color:#2e7d32; font-size:1.1rem;">No Active Alerts</strong>
        <p style="margin:.25rem 0 0; color:#388e3c;">Your system is running smoothly!</p>
    </div>
</div>
@endif

<!-- Health Checks + Email Status -->
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(380px,1fr)); gap:1.5rem;">
    <!-- Health Checks -->
    <div class="card">
        <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5;">
            <h6 class="section-title mb-0" style="color:#1e88e5;"><i class="fas fa-heartbeat"></i> System Health Checks</h6>
        </div>
        <div class="card-body" style="padding:1.25rem;">
            @if(isset($healthData['checks']) && count($healthData['checks']) > 0)
                @foreach($healthData['checks'] as $name => $check)
                <div style="display:flex; justify-content:space-between; align-items:center; padding:.875rem 1rem; border-radius:.625rem; margin-bottom:.625rem; background:{{ $check['healthy'] ? '#e8f5e9' : '#ffebee' }};">
                    <div style="display:flex; align-items:center; gap:.75rem;">
                        <div class="stat-icon sm" style="background:{{ $check['healthy'] ? '#43a047' : '#e53935' }}; margin:0;">
                            @php $icons=['performance'=>'fa-tachometer-alt','database'=>'fa-database','email'=>'fa-envelope','application'=>'fa-desktop','security'=>'fa-shield-alt','storage'=>'fa-hdd']; @endphp
                            <i class="fas {{ $icons[$name] ?? 'fa-cog' }}"></i>
                        </div>
                        <div>
                            <div style="font-weight:600; color:#344767;">{{ ucfirst(str_replace('_',' ',$name)) }}</div>
                            <div style="font-size:.75rem; color:#8392ab;">{{ empty($check['issues']) ? 'All systems operational' : count($check['issues']).' issue(s) detected' }}</div>
                        </div>
                    </div>
                    <span class="badge-modern {{ $check['healthy'] ? 'badge-paid' : 'badge-cancelled' }}">
                        {{ $check['healthy'] ? 'Healthy' : 'Issues' }}
                    </span>
                </div>
                @endforeach
            @else
                <div style="text-align:center; padding:2rem; color:#8392ab;">
                    <i class="fas fa-spinner fa-spin" style="font-size:2rem; margin-bottom:1rem;"></i>
                    <p style="margin:0;">Loading health check data...</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Email Status -->
    <div class="card">
        <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5;">
            <h6 class="section-title mb-0" style="color:#43a047;"><i class="fas fa-envelope"></i> Email System Status</h6>
        </div>
        <div class="card-body" style="padding:1.25rem;">
            @if(isset($healthData['checks']['email']['metrics']['providers']))
                @foreach($healthData['checks']['email']['metrics']['providers'] as $provider => $data)
                @php $ok = $data['status']==='success'; $dis = $data['status']==='disabled'; @endphp
                <div style="display:flex; justify-content:space-between; align-items:center; padding:.875rem 1rem; border-radius:.625rem; margin-bottom:.625rem; background:{{ $ok?'#e8f5e9':($dis?'#f8f9fa':'#ffebee') }};">
                    <div style="display:flex; align-items:center; gap:.75rem;">
                        <div class="stat-icon sm" style="background:{{ $ok?'#43a047':($dis?'#8392ab':'#e53935') }}; margin:0;"><i class="fas fa-envelope"></i></div>
                        <div>
                            <div style="font-weight:600; color:#344767;">{{ ucfirst($provider) }}</div>
                            <div style="font-size:.75rem; color:#8392ab;">{{ isset($data['response_time']) ? $data['response_time'].'ms' : ($dis?'Not configured':'No data') }}</div>
                        </div>
                    </div>
                    <span class="badge-modern {{ $ok?'badge-paid':($dis?'badge-checked_out':'badge-cancelled') }}">
                        {{ $ok?'Working':($dis?'Disabled':'Failed') }}
                    </span>
                </div>
                @endforeach

                <div class="occ-mini" style="margin-top:1.25rem;">
                    <div class="occ-mini-item">
                        <div class="occ-mini-label">Queue Size</div>
                        <div class="occ-mini-val">{{ $healthData['checks']['email']['metrics']['queue_size'] ?? 0 }}</div>
                    </div>
                    <div class="occ-mini-item">
                        <div class="occ-mini-label">Success Rate</div>
                        <div class="occ-mini-val" style="color:#43a047;">{{ $healthData['checks']['email']['metrics']['delivery_stats']['success_rate'] ?? 100 }}%</div>
                    </div>
                    <div class="occ-mini-item">
                        <div class="occ-mini-label">Total Sent</div>
                        <div class="occ-mini-val">{{ $healthData['checks']['email']['metrics']['delivery_stats']['total'] ?? 0 }}</div>
                    </div>
                </div>
            @else
                <div style="text-align:center; padding:2rem; color:#8392ab;">
                    <i class="fas fa-envelope" style="font-size:2rem; margin-bottom:1rem;"></i>
                    <p style="margin:0 0 1rem;">Email system data not available</p>
                    <button class="btn btn-success btn-sm" onclick="$('#testEmailModal').modal('show')">
                        <i class="fas fa-paper-plane"></i> Test Email System
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
