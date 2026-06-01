@extends('layouts.app')

@section('title', 'Health Check')
@section('page-title', 'System Health Check')

@section('content')
<div class="dash-header" style="background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%);">
    <div>
        <h3><i class="fas fa-heartbeat"></i> System Health Check</h3>
        <p>Comprehensive system health monitoring</p>
    </div>
    <div class="dash-header-actions">
        <button onclick="runHealthCheck()" class="quick-action-btn" style="background:#fff; color:#1e88e5;" id="runBtn">
            <i class="fas fa-sync-alt"></i> Run Health Check
        </button>
        <a href="{{ route('monitoring.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.2); color:#fff; border:2px solid #fff;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div id="healthCheckResults">
@if(isset($healthData) && $healthData)
    @php
        $hc = $healthData['overall_health'] ?? 'unknown';
        $hcColor = ['excellent'=>'#43a047','good'=>'#1e88e5','fair'=>'#ffa726','poor'=>'#e53935'][$hc] ?? '#8392ab';
    @endphp
    <div style="padding:1.25rem 1.5rem; background:{{ $hcColor }}; border-radius:.875rem; color:#fff; margin-bottom:2rem; display:flex; align-items:center; gap:1rem;">
        <i class="fas fa-heartbeat" style="font-size:2rem;"></i>
        <div>
            <h5 style="margin:0; font-weight:700;">Overall System Health: {{ strtoupper($hc) }}</h5>
            <small style="opacity:.9;">Last checked: {{ \Carbon\Carbon::parse($healthData['timestamp'])->format('M j, Y H:i:s') }}</small>
        </div>
    </div>

    @if(isset($healthData['checks']['performance']['metrics']))
    @php $pm = $healthData['checks']['performance']['metrics']; @endphp
    <div class="stat-grid stat-grid-4" style="margin-bottom:2rem;">
        <div class="stat-card" style="border-left:4px solid #1e88e5;">
            <div class="stat-label">Memory Usage</div>
            <div class="stat-value" style="color:{{ ($pm['memory_usage']??0)>85?'#e53935':'#43a047' }};">{{ isset($pm['memory_usage']) ? number_format($pm['memory_usage'],1).'%' : 'N/A' }}</div>
        </div>
        <div class="stat-card" style="border-left:4px solid #43a047;">
            <div class="stat-label">Disk Usage</div>
            <div class="stat-value" style="color:{{ ($pm['disk_usage']??0)>90?'#e53935':'#ffa726' }};">{{ isset($pm['disk_usage']) ? number_format($pm['disk_usage'],1).'%' : 'N/A' }}</div>
        </div>
        <div class="stat-card" style="border-left:4px solid #17a2b8;">
            <div class="stat-label">DB Connections</div>
            <div class="stat-value" style="color:#17a2b8;">
                @if(isset($healthData['checks']['database']['metrics']['connections']))
                    {{ $healthData['checks']['database']['metrics']['connections']['current'] }}/{{ $healthData['checks']['database']['metrics']['connections']['max'] }}
                @else N/A @endif
            </div>
        </div>
        <div class="stat-card" style="border-left:4px solid #ffa726;">
            <div class="stat-label">Response Time</div>
            <div class="stat-value" style="color:#ffa726;">{{ isset($pm['response_time']) ? number_format($pm['response_time'],0).'ms' : 'N/A' }}</div>
        </div>
    </div>
    @endif

    @if(isset($healthData['checks']))
    <div class="card mb-4">
        <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5;">
            <h6 class="section-title mb-0"><i class="fas fa-list-check"></i> Component Health Status</h6>
        </div>
        <div class="card-body" style="padding:1.25rem;">
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:1rem;">
                @php $icons=['performance'=>'fa-tachometer-alt','database'=>'fa-database','email'=>'fa-envelope','application'=>'fa-desktop','security'=>'fa-shield-alt','storage'=>'fa-hdd']; @endphp
                @foreach($healthData['checks'] as $name => $check)
                <div style="display:flex; align-items:center; gap:.875rem; padding:1rem; border-radius:.75rem; background:{{ $check['healthy']?'#e8f5e9':'#ffebee' }}; border:1px solid {{ $check['healthy']?'#c8e6c9':'#ffcdd2' }};">
                    <div class="stat-icon" style="background:{{ $check['healthy']?'#43a047':'#e53935' }}; margin:0; flex-shrink:0;">
                        <i class="fas {{ $icons[$name] ?? 'fa-cog' }}"></i>
                    </div>
                    <div>
                        <div style="font-weight:700; color:#344767;">{{ ucfirst($name) }}</div>
                        <span class="badge-modern {{ $check['healthy']?'badge-paid':'badge-cancelled' }}">
                            {{ $check['healthy'] ? 'Healthy' : count($check['issues']??[]).' Issues' }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    @if(isset($healthData['checks']['email']['metrics']['providers']))
    <div class="card mb-4">
        <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5;">
            <h6 class="section-title mb-0"><i class="fas fa-envelope"></i> Email Provider Status</h6>
        </div>
        <div class="card-body" style="padding:1.25rem;">
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:1rem;">
                @foreach($healthData['checks']['email']['metrics']['providers'] as $provider => $data)
                @php $ok=$data['status']==='success'; $dis=$data['status']==='disabled'; @endphp
                <div style="display:flex; justify-content:space-between; align-items:center; padding:1rem; border-radius:.75rem; border:1px solid #e9ecef;">
                    <div style="display:flex; align-items:center; gap:.75rem;">
                        <div class="stat-icon sm" style="background:{{ $ok?'#43a047':($dis?'#8392ab':'#e53935') }}; margin:0;"><i class="fas fa-envelope"></i></div>
                        <div>
                            <div style="font-weight:600; color:#344767;">{{ ucfirst($provider) }}</div>
                            @if(isset($data['response_time'])) <small style="color:#8392ab;">{{ $data['response_time'] }}ms</small> @endif
                        </div>
                    </div>
                    <span class="badge-modern {{ $ok?'badge-paid':($dis?'badge-checked_out':'badge-cancelled') }}">
                        {{ $ok?'Working':($dis?'Disabled':'Failed') }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    @if(isset($healthData['alerts']))
    @php $critical = array_filter($healthData['alerts'], fn($a) => $a['severity']==='critical'); @endphp
    @if(count($critical) > 0)
    <div class="card" style="border:2px solid #e53935;">
        <div class="card-grad-header" style="background:linear-gradient(135deg,#e53935,#d32f2f);">
            <h6><i class="fas fa-exclamation-triangle"></i> Critical Alerts</h6>
        </div>
        <div class="card-body" style="padding:1.25rem;">
            @foreach($critical as $alert)
            <div style="padding:1rem; background:#ffebee; border-radius:.625rem; border-left:4px solid #e53935; margin-bottom:.75rem; display:flex; align-items:flex-start; gap:.75rem;">
                <i class="fas fa-exclamation-triangle" style="color:#e53935; margin-top:.1rem;"></i>
                <div>
                    <strong style="color:#344767;">{{ $alert['message'] }}</strong>
                    <div style="font-size:.75rem; color:#8392ab; margin-top:.25rem;">Type: {{ $alert['type'] }} | {{ \Carbon\Carbon::parse($alert['timestamp'])->format('M j, Y H:i:s') }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    @endif

@elseif(isset($error))
    <div style="padding:1.5rem; background:#ffebee; border-radius:.75rem; border-left:4px solid #e53935; display:flex; align-items:center; gap:1rem;">
        <i class="fas fa-exclamation-triangle" style="font-size:2rem; color:#e53935;"></i>
        <div><h5 style="color:#344767; margin:0 0 .25rem;">Health Check Failed</h5><p style="margin:0; color:#8392ab;">{{ $error }}</p></div>
    </div>
@else
    <div style="text-align:center; padding:4rem 2rem; color:#8392ab;">
        <i class="fas fa-heartbeat" style="font-size:3rem; opacity:.3; display:block; margin-bottom:1rem;"></i>
        <h4 style="color:#344767; margin-bottom:.5rem;">System Health Check</h4>
        <p style="margin-bottom:2rem;">Click "Run Health Check" to analyze your system's current status</p>
        <button onclick="runHealthCheck()" class="btn btn-primary"><i class="fas fa-play"></i> Start Health Check</button>
    </div>
@endif
</div>

<script>
function runHealthCheck() {
    const btn = document.getElementById('runBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Running...';
    btn.disabled = true;
    document.getElementById('healthCheckResults').innerHTML = `
        <div style="text-align:center; padding:4rem 2rem; color:#8392ab;">
            <i class="fas fa-spinner fa-spin" style="font-size:3rem; margin-bottom:1rem; color:#1e88e5;"></i>
            <h4 style="color:#344767;">Running System Health Check...</h4>
            <p>Analyzing system components and performance</p>
        </div>`;
    fetch('{{ route("monitoring.health-check") }}', {
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    .then(r => r.json())
    .then(data => { if (data.success) window.location.reload(); else showError(data.message); })
    .catch(() => showError('Failed to run health check. Please try again.'))
    .finally(() => { btn.innerHTML = '<i class="fas fa-sync-alt"></i> Run Health Check'; btn.disabled = false; });
}
function showError(msg) {
    document.getElementById('healthCheckResults').innerHTML = `
        <div style="padding:1.5rem; background:#ffebee; border-radius:.75rem; border-left:4px solid #e53935; display:flex; align-items:center; gap:1rem;">
            <i class="fas fa-exclamation-triangle" style="font-size:2rem; color:#e53935;"></i>
            <div><h5 style="color:#344767; margin:0 0 .25rem;">Health Check Failed</h5><p style="margin:0; color:#8392ab;">${msg}</p></div>
        </div>`;
}
</script>
@endsection
