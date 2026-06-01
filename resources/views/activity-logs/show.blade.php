@extends('layouts.app')

@section('title', 'Activity Log Details')
@section('page-title', 'Activity Log Details')

@section('content')
@php
    $prevLog = \App\Models\ActivityLog::where('id', '<', $activityLog->id)->orderBy('id', 'desc')->first();
    $nextLog = \App\Models\ActivityLog::where('id', '>', $activityLog->id)->orderBy('id', 'asc')->first();
@endphp

<div class="dash-header" style="background: linear-gradient(135deg, #344767 0%, #1a2035 100%);">
    <div>
        <h3><i class="fas fa-clipboard-list"></i> Activity Log #{{ $activityLog->id }}</h3>
        <p>Complete information about this activity</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('activity-logs.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back to Logs
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header"><h6><i class="fas fa-info-circle"></i> Activity Information</h6></div>
    <div class="card-body">

        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">User</div>
                <div class="detail-value">
                    @if($activityLog->user) {{ $activityLog->user->name }}
                    @else <span style="color:#67748e;">Guest User</span>
                    @endif
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Role</div>
                <div class="detail-value">
                    @if($activityLog->user)
                        @if($activityLog->user->role == 'admin')
                            <span class="badge-modern badge-confirmed">Admin</span>
                        @elseif($activityLog->user->role == 'front_desk')
                            <span class="badge-modern badge-pending">Front Desk</span>
                        @else
                            <span class="badge-modern badge-checked_out">Staff</span>
                        @endif
                    @else
                        <span class="badge-modern badge-checked_in">Guest</span>
                    @endif
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Action</div>
                <div class="detail-value">
                    @if($activityLog->action == 'created')
                        <span class="badge-modern badge-checked_in">Created</span>
                    @elseif($activityLog->action == 'updated')
                        <span class="badge-modern badge-confirmed">Updated</span>
                    @elseif($activityLog->action == 'deleted')
                        <span class="badge-modern badge-cancelled">Deleted</span>
                    @else
                        <span class="badge-modern badge-checked_out">{{ ucfirst($activityLog->action) }}</span>
                    @endif
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Date &amp; Time</div>
                <div class="detail-value">{{ $activityLog->created_at->format('M d, Y h:i A') }}</div>
            </div>
        </div>

        <div class="detail-item" style="margin-top:1.5rem;">
            <div class="detail-label">Description</div>
            <div class="detail-value" style="line-height:1.6;">{{ $activityLog->description }}</div>
        </div>

        @if($activityLog->model_type)
        <div class="detail-grid" style="margin-top:1.5rem;">
            <div class="detail-item">
                <div class="detail-label">Model Type</div>
                <div class="detail-value">{{ class_basename($activityLog->model_type) }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Model ID</div>
                <div class="detail-value">#{{ $activityLog->model_id }}</div>
            </div>
        </div>
        @endif

        <div class="detail-grid" style="margin-top:1.5rem;">
            <div class="detail-item">
                <div class="detail-label">IP Address</div>
                <div class="detail-value">{{ $activityLog->ip_address }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">User Agent</div>
                <div class="detail-value" style="font-size:.8rem;word-break:break-all;">{{ $activityLog->user_agent }}</div>
            </div>
        </div>

        @if($activityLog->properties)
        <div style="margin-top:1.5rem;">
            <div class="detail-label">Additional Properties</div>
            <pre style="background:#f8f9fa;padding:1rem;border-radius:.5rem;margin:.5rem 0 0;font-size:.75rem;overflow-x:auto;">{{ json_encode($activityLog->properties, JSON_PRETTY_PRINT) }}</pre>
        </div>
        @endif

        <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid #f0f2f5;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem;">
            <a href="{{ route('activity-logs.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
                <i class="fas fa-arrow-left"></i> Back to Logs
            </a>
            <div style="display:flex;gap:.5rem;">
                @if($prevLog)
                    <a href="{{ route('activity-logs.show', $prevLog) }}" class="quick-action-btn" style="background:linear-gradient(195deg,#49a3f1,#1A73E8);color:#fff;">
                        <i class="fas fa-chevron-left"></i> Previous
                    </a>
                @else
                    <button class="quick-action-btn" style="background:#e9ecef;color:#6c757d;cursor:not-allowed;" disabled>
                        <i class="fas fa-chevron-left"></i> Previous
                    </button>
                @endif
                @if($nextLog)
                    <a href="{{ route('activity-logs.show', $nextLog) }}" class="quick-action-btn" style="background:linear-gradient(195deg,#49a3f1,#1A73E8);color:#fff;">
                        Next <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <button class="quick-action-btn" style="background:#e9ecef;color:#6c757d;cursor:not-allowed;" disabled>
                        Next <i class="fas fa-chevron-right"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.detail-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:1.5rem; }
.detail-label { color:#67748e; font-size:.75rem; text-transform:uppercase; font-weight:700; margin-bottom:.35rem; }
.detail-value { color:#344767; font-size:.9rem; font-weight:600; }
</style>
@endsection
