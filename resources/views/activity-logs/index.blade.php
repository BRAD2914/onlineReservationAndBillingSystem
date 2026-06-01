@extends('layouts.app')

@section('title', 'Activity Logs')
@section('page-title', 'Activity Logs')

@section('content')
<div class="dash-header" style="background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%);">
    <div>
        <h3><i class="fas fa-history"></i> Activity Logs</h3>
        <p>Track all user activities and system events</p>
    </div>
    <div class="dash-header-actions">
        <button onclick="exportTable('logsTable','activity-logs')" class="quick-action-btn" style="background:#fff; color:#2d7a4f;">
            <i class="fas fa-file-excel"></i> Export
        </button>
        <button onclick="window.location.reload()" class="quick-action-btn" style="background:rgba(255,255,255,.2); color:#fff; border:2px solid #fff;">
            <i class="fas fa-sync"></i> Refresh
        </button>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5;">
        <h6 class="section-title mb-0"><i class="fas fa-filter"></i> Filters &amp; Search</h6>
    </div>
    <div class="card-body" style="padding:1.5rem;">
        <form method="GET" action="{{ route('activity-logs.index') }}">
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:1rem; margin-bottom:1rem;">
                <div>
                    <label class="form-label fw-semibold" style="font-size:.875rem; color:#344767;"><i class="fas fa-user"></i> User</label>
                    <select name="user_id" class="form-control">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ ucfirst($user->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label fw-semibold" style="font-size:.875rem; color:#344767;"><i class="fas fa-bolt"></i> Action</label>
                    <select name="action" class="form-control">
                        <option value="">All Actions</option>
                        @foreach(['created','updated','deleted','viewed','login','logout'] as $act)
                            <option value="{{ $act }}" {{ request('action') == $act ? 'selected' : '' }}>{{ ucfirst($act) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label fw-semibold" style="font-size:.875rem; color:#344767;"><i class="fas fa-calendar"></i> Date From</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div>
                    <label class="form-label fw-semibold" style="font-size:.875rem; color:#344767;"><i class="fas fa-calendar"></i> Date To</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
            </div>
            <div style="display:flex; gap:.5rem; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Apply Filters</button>
                @if(request()->hasAny(['user_id','action','date_from','date_to']))
                    <a href="{{ route('activity-logs.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i> Clear All</a>
                @endif
            </div>
        </form>

        @if(request()->hasAny(['user_id','action','date_from','date_to']))
        <div style="margin-top:1rem; padding:.875rem 1.25rem; background:#e3f2fd; border-radius:.75rem; border-left:4px solid #1976D2; font-size:.875rem; color:#344767;">
            <i class="fas fa-info-circle" style="color:#1976D2;"></i>
            <strong>Active Filters:</strong>
            @if(request('user_id')) User: <strong>{{ $users->find(request('user_id'))->name ?? 'Unknown' }}</strong> @endif
            @if(request('action')) @if(request('user_id')) | @endif Action: <strong>{{ ucfirst(request('action')) }}</strong> @endif
            @if(request('date_from') || request('date_to'))
                @if(request('user_id') || request('action')) | @endif Date:
                @if(request('date_from')) <strong>{{ \Carbon\Carbon::parse(request('date_from'))->format('M d, Y') }}</strong> @endif
                @if(request('date_from') && request('date_to')) to @endif
                @if(request('date_to')) <strong>{{ \Carbon\Carbon::parse(request('date_to'))->format('M d, Y') }}</strong> @endif
            @endif
        </div>
        @endif
    </div>
</div>

<!-- Logs Table -->
<div class="card">
    <div class="card-grad-header" style="background:linear-gradient(195deg,#344767,#2c3e50);">
        <h6><i class="fas fa-list"></i> Activity History</h6>
        <span class="badge-modern" style="background:rgba(255,255,255,.2); color:#fff;">{{ $logs->total() }} Total Records</span>
    </div>
    <div class="card-body" style="padding:1.5rem; overflow-x:auto;">
        <table class="table-modern" id="logsTable">
            <thead>
                <tr>
                    <th>Time</th><th>User</th><th>Role</th><th>Action</th>
                    <th>Description</th><th>IP Address</th><th style="text-align:center;">Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="white-space:nowrap;">
                        <strong style="color:#344767; font-size:.875rem;">{{ $log->created_at->format('M d, Y') }}</strong><br>
                        <small style="color:#8392ab;">{{ $log->created_at->format('h:i A') }}</small>
                    </td>
                    <td><strong style="color:#344767;">{{ $log->user ? $log->user->name : 'Guest User' }}</strong></td>
                    <td>
                        @php
                            $role = $log->user->role ?? 'guest';
                            $roleColors = ['system_admin'=>'#7b1fa2','admin'=>'#2d7a4f','front_desk'=>'#1976d2'];
                            $rc = $roleColors[$role] ?? '#67748e';
                        @endphp
                        <span class="badge-modern" style="background:{{ $rc }}; color:#fff;">{{ ucfirst(str_replace('_',' ',$role)) }}</span>
                    </td>
                    <td>
                        @php
                            $actionColors = ['created'=>'#2d7a4f','updated'=>'#1976d2','deleted'=>'#e53935','login'=>'#43a047','logout'=>'#8392ab'];
                            $ac = $actionColors[$log->action] ?? '#67748e';
                        @endphp
                        <span class="badge-modern" style="background:{{ $ac }}; color:#fff;">{{ ucfirst($log->action) }}</span>
                    </td>
                    <td style="color:#344767;">{{ $log->description }}</td>
                    <td><small style="color:#8392ab; font-family:monospace;">{{ $log->ip_address }}</small></td>
                    <td style="text-align:center;">
                        <a href="{{ route('activity-logs.show', $log) }}" class="btn btn-primary btn-sm" title="View Details">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:3rem; color:#8392ab;">
                        <i class="fas fa-inbox" style="font-size:3rem; opacity:.2; display:block; margin-bottom:1rem;"></i>
                        <h6 style="color:#344767; margin-bottom:.5rem;">No activity logs found</h6>
                        <p style="margin:0; font-size:.875rem;">Try adjusting your filters or check back later</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($logs->hasPages())
        <div style="margin-top:1.5rem; padding-top:1.25rem; border-top:1px solid #f0f2f5; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
            <div style="color:#8392ab; font-size:.875rem;">
                Showing <strong style="color:#344767;">{{ $logs->firstItem() }}</strong> to
                <strong style="color:#344767;">{{ $logs->lastItem() }}</strong> of
                <strong style="color:#344767;">{{ $logs->total() }}</strong> logs
            </div>
            <div style="display:flex; gap:.4rem; align-items:center; flex-wrap:wrap;">
                @if($logs->onFirstPage())
                    <button disabled class="btn btn-secondary btn-sm" style="opacity:.4;"><i class="fas fa-chevron-left"></i> Prev</button>
                @else
                    <a href="{{ $logs->previousPageUrl() }}" class="btn btn-secondary btn-sm"><i class="fas fa-chevron-left"></i> Prev</a>
                @endif

                @foreach(range(1, $logs->lastPage()) as $page)
                    @if($page == $logs->currentPage())
                        <button class="btn btn-primary btn-sm" style="min-width:36px;">{{ $page }}</button>
                    @elseif($page == 1 || $page == $logs->lastPage() || abs($page - $logs->currentPage()) <= 2)
                        <a href="{{ $logs->url($page) }}" class="btn btn-sm" style="background:#f8f9fa; color:#344767; border:1px solid #e9ecef; min-width:36px;">{{ $page }}</a>
                    @elseif(abs($page - $logs->currentPage()) == 3)
                        <span style="padding:.4rem; color:#8392ab;">…</span>
                    @endif
                @endforeach

                @if($logs->hasMorePages())
                    <a href="{{ $logs->nextPageUrl() }}" class="btn btn-secondary btn-sm">Next <i class="fas fa-chevron-right"></i></a>
                @else
                    <button disabled class="btn btn-secondary btn-sm" style="opacity:.4;">Next <i class="fas fa-chevron-right"></i></button>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
