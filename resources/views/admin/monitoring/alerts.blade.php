@extends('layouts.app')

@section('title', 'System Alerts')
@section('page-title', 'System Alerts')

@section('content')
<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-bell"></i> System Alerts</h3>
        <p>Monitor and manage system alerts</p>
    </div>
    <div>
        <a href="{{ route('monitoring.index') }}" class="quick-action-btn"
           style="background:rgba(255,255,255,.2);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back to Monitoring
        </a>
    </div>
</div>

{{-- Alert Summary Cards --}}
<div class="stat-grid stat-grid-4 mb-4">
    <div class="stat-card" style="border-left:4px solid #dc3545;">
        <div class="stat-label">Critical</div>
        <div class="stat-value" style="color:#dc3545;">{{ $alertCounts['critical'] ?? 0 }}</div>
    </div>
    <div class="stat-card" style="border-left:4px solid #ffc107;">
        <div class="stat-label">High</div>
        <div class="stat-value" style="color:#e8a020;">{{ $alertCounts['high'] ?? 0 }}</div>
    </div>
    <div class="stat-card" style="border-left:4px solid #17a2b8;">
        <div class="stat-label">Medium</div>
        <div class="stat-value" style="color:#17a2b8;">{{ $alertCounts['medium'] ?? 0 }}</div>
    </div>
    <div class="stat-card" style="border-left:4px solid #6c757d;">
        <div class="stat-label">Low</div>
        <div class="stat-value" style="color:#6c757d;">{{ $alertCounts['low'] ?? 0 }}</div>
    </div>
</div>

{{-- Alerts Table --}}
<div class="card" style="border-radius:1rem;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.08);">
    <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
        <h6><i class="fas fa-list"></i> Active Alerts</h6>
    </div>
    <div class="card-body p-0">
        @if($alerts->count() > 0)
        <div class="table-responsive">
            <table class="table-modern w-100">
                <thead>
                    <tr>
                        <th>Severity</th>
                        <th>Type</th>
                        <th>Title</th>
                        <th>Message</th>
                        <th>First Occurred</th>
                        <th>Count</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alerts as $alert)
                    <tr class="alert-row-{{ $alert->severity }}">
                        <td>
                            @php
                                $sevColor = match($alert->severity) {
                                    'critical' => '#dc3545', 'high' => '#e8a020',
                                    'medium'   => '#17a2b8', default => '#6c757d'
                                };
                            @endphp
                            <span class="badge-modern" style="background:{{ $sevColor }}20;color:{{ $sevColor }};">
                                {{ ucfirst($alert->severity) }}
                            </span>
                        </td>
                        <td><span class="badge-modern" style="background:#f1f5f9;color:#475569;">{{ ucfirst($alert->type) }}</span></td>
                        <td style="font-weight:600;">{{ $alert->title }}</td>
                        <td>
                            <div style="max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"
                                 title="{{ $alert->message }}">{{ $alert->message }}</div>
                        </td>
                        <td><small>{{ $alert->first_occurred_at->format('M j, Y H:i') }}</small></td>
                        <td><span class="badge-modern" style="background:#f1f5f9;color:#475569;">{{ $alert->occurrence_count }}</span></td>
                        <td>
                            @php
                                $stColor = match($alert->status) {
                                    'active' => '#dc3545', 'acknowledged' => '#e8a020', default => '#2d7a4f'
                                };
                            @endphp
                            <span class="badge-modern" style="background:{{ $stColor }}20;color:{{ $stColor }};">
                                {{ ucfirst($alert->status) }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:.5rem;">
                                @if($alert->status === 'active')
                                <form method="POST" action="{{ route('monitoring.alerts.acknowledge', $alert) }}">
                                    @csrf
                                    <button type="submit" class="quick-action-btn"
                                        style="background:#e8a020;color:#fff;padding:.35rem .75rem;font-size:.75rem;"
                                        title="Acknowledge">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                @endif
                                @if($alert->status !== 'resolved')
                                <form method="POST" action="{{ route('monitoring.alerts.resolve', $alert) }}">
                                    @csrf
                                    <button type="submit" class="quick-action-btn"
                                        style="background:#2d7a4f;color:#fff;padding:.35rem .75rem;font-size:.75rem;"
                                        title="Resolve">
                                        <i class="fas fa-check-double"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3 d-flex justify-content-center">
            {{ $alerts->links() }}
        </div>
        @else
        <div style="text-align:center;padding:4rem 2rem;">
            <div style="font-size:3rem;color:#2d7a4f;margin-bottom:1rem;"><i class="fas fa-check-circle"></i></div>
            <h5 style="color:#344767;">No Active Alerts</h5>
            <p style="color:#67748e;">Your system is running smoothly with no alerts to display.</p>
        </div>
        @endif
    </div>
</div>

<style>
.alert-row-critical { background:rgba(220,53,69,.06); }
.alert-row-high     { background:rgba(255,193,7,.06); }
.alert-row-medium   { background:rgba(23,162,184,.06); }
.alert-row-low      { background:rgba(108,117,125,.06); }
</style>
@endsection
