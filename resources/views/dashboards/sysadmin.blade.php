@extends('layouts.app')
@section('title', 'System Administrator Dashboard')
@section('page-title', 'System Administrator Dashboard')

@section('content')

{{-- Header --}}
<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);">
    <div>
        <h3><i class="fas fa-shield-alt"></i> System Administrator Dashboard</h3>
        <p>Welcome back, {{ auth()->user()->name }}! System overview for {{ now()->format('F d, Y') }}</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm"><i class="fas fa-users-cog"></i> Manage Users</a>
        <button onclick="window.location.reload()" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;border:2px solid rgba(255,255,255,.3);"><i class="fas fa-sync"></i> Refresh</button>
    </div>
</div>

{{-- User Stats --}}
<div class="stat-grid stat-grid-5" style="margin-bottom:2rem;">
    @php
    $userStats = [
        ['users','Total System Users',$totalUsers,'#2d7a4f','SYSTEM'],
        ['shield-alt','System Administrators',$systemAdmins,'#dc2626','ADMIN'],
        ['user-tie','Administrators',$admins,'#f59e0b','ADMIN'],
        ['concierge-bell','Front Desk Staff',$frontDeskStaff,'#2d7a4f','STAFF'],
        ['user-friends','Registered Guests',$totalGuests,'#8b5cf6','GUESTS'],
    ];
    @endphp
    @foreach($userStats as [$icon,$label,$val,$color,$tag])
    <div class="stat-card" style="border-left:4px solid {{ $color }};">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.875rem;">
            <div class="stat-icon" style="background:{{ $color }};color:#fff;margin-bottom:0;"><i class="fas fa-{{ $icon }}"></i></div>
            <span class="badge-modern" style="background:{{ $color }}20;color:{{ $color }};">{{ $tag }}</span>
        </div>
        <div class="stat-value lg" style="color:#1e293b;">{{ $val }}</div>
        <div class="stat-label">{{ $label }}</div>
    </div>
    @endforeach
</div>

{{-- Business Metrics --}}
<div class="stat-grid stat-grid-3" style="margin-bottom:2rem;">
    @php
    $metrics = [
        ['money-bill-wave','Total Revenue','&#8369;'.number_format($totalCollected,2),'Collected · All Time'],
        ['calendar-check','Total Bookings',$totalBookings,$checkedInBookings.' Active · '.$pendingBookings.' Pending'],
        ['bed','Occupancy Rate',number_format($occupancyRate,0).'%',$occupiedRooms.'/'.$totalRooms.' Rooms'],
    ];
    @endphp
    @foreach($metrics as [$icon,$label,$val,$sub])
    <div class="stat-card gradient" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);color:#fff;border:none;box-shadow:0 4px 20px rgba(45,122,79,.35);">
        <div style="display:flex;align-items:center;gap:1rem;margin-bottom:.875rem;">
            <div class="stat-icon" style="background:rgba(255,255,255,.2);margin-bottom:0;color:#fff;"><i class="fas fa-{{ $icon }}"></i></div>
            <div>
                <div class="stat-label" style="color:rgba(255,255,255,.85);">{{ $label }}</div>
                <div class="stat-value lg" style="color:#fff;">{!! $val !!}</div>
            </div>
        </div>
        <span style="background:rgba(255,255,255,.2);padding:.25rem .75rem;border-radius:.4rem;font-size:.72rem;font-weight:600;">{{ $sub }}</span>
    </div>
    @endforeach
</div>

{{-- Management Links & Recent Users --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:2rem;">
    <div class="card" style="overflow:hidden;">
        <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);">
            <h6><i class="fas fa-cogs"></i> System Management</h6>
        </div>
        <div class="card-body" style="padding:1.25rem;">
            @php
            $mgmtLinks = [
                [route('admin.users.index'),'users-cog','User Management','Manage system users and roles','#2d7a4f','#d1fae5'],
                [route('admin.payment-settings.index'),'credit-card','Payment Settings','Configure payment methods','#f59e0b','#fef3c7'],
                [route('rooms.index'),'door-open','Room Management','Manage rooms and availability','#2d7a4f','#d1fae5'],
                [route('services.index'),'concierge-bell','Amenities & Services','Manage services and amenities','#8b5cf6','#f3e8ff'],
            ];
            @endphp
            @foreach($mgmtLinks as [$href,$icon,$title,$desc,$color,$hoverBg])
            <a href="{{ $href }}" class="activity-item" style="text-decoration:none;border:2px solid transparent;transition:all .2s;"
               onmouseover="this.style.background='{{ $hoverBg }}';this.style.borderColor='{{ $color }}'"
               onmouseout="this.style.background='';this.style.borderColor='transparent'">
                <div class="activity-icon" style="background:{{ $color }};"><i class="fas fa-{{ $icon }}"></i></div>
                <div style="flex:1;">
                    <div style="font-weight:700;color:#1e293b;margin-bottom:.2rem;">{{ $title }}</div>
                    <div style="font-size:.8rem;color:#64748b;">{{ $desc }}</div>
                </div>
                <i class="fas fa-chevron-right" style="color:#cbd5e0;"></i>
            </a>
            @endforeach
        </div>
    </div>

    <div class="card" style="overflow:hidden;">
        <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);">
            <h6><i class="fas fa-history"></i> Recent User Activity</h6>
        </div>
        <div class="card-body" style="padding:1.25rem;">
            @forelse($recentUsers->take(5) as $user)
            @php $rc=$user->role==='system_admin'?'#dc2626':($user->role==='admin'?'#f59e0b':'#2d7a4f'); @endphp
            <div class="activity-item" style="border:none;border-bottom:1px solid #f1f5f9;border-radius:0;padding:.875rem 0;">
                <div style="width:38px;height:38px;background:{{ $rc }};border-radius:.5rem;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;margin-right:.875rem;flex-shrink:0;">{{ strtoupper(substr($user->name,0,1)) }}</div>
                <div style="flex:1;">
                    <div style="font-weight:600;color:#1e293b;font-size:.875rem;">{{ $user->name }}</div>
                    <span class="badge-modern" style="background:{{ $rc }}20;color:{{ $rc }};font-size:.65rem;">{{ ucfirst(str_replace('_',' ',$user->role)) }}</span>
                </div>
                <div style="font-size:.72rem;color:#64748b;">{{ $user->created_at->diffForHumans() }}</div>
            </div>
            @empty
            <div style="text-align:center;padding:2rem;color:#94a3b8;"><i class="fas fa-user-slash" style="font-size:2.5rem;opacity:.25;display:block;margin-bottom:.5rem;"></i>No recent activity</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Users Table --}}
<div class="card" style="overflow:hidden;">
    <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);">
        <h6><i class="fas fa-users"></i> System Users Overview</h6>
        <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm"><i class="fas fa-plus"></i> Add New User</a>
    </div>
    <div class="card-body p-0">
        <div style="overflow-x:auto;">
            <table class="table table-modern mb-0">
                <thead><tr><th>User</th><th>Email</th><th>Role</th><th>Phone</th><th>Created</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse($users->take(10) as $user)
                @php $rc=$user->role==='system_admin'?'#dc2626':($user->role==='admin'?'#f59e0b':'#2d7a4f'); @endphp
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <div style="width:36px;height:36px;background:{{ $rc }};border-radius:.5rem;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;flex-shrink:0;">{{ strtoupper(substr($user->name,0,1)) }}</div>
                            <div>
                                <div style="font-weight:600;color:#1e293b;">{{ $user->name }}</div>
                                @if($user->id===auth()->id())<span style="font-size:.7rem;color:#1e40af;font-weight:600;"><i class="fas fa-user-check"></i> You</span>@endif
                            </div>
                        </div>
                    </td>
                    <td style="color:#64748b;font-size:.85rem;"><i class="fas fa-envelope"></i> {{ $user->email }}</td>
                    <td>
                        <span class="badge-modern" style="background:{{ $rc }}20;color:{{ $rc }};">
                            @if($user->role==='system_admin')<i class="fas fa-shield-alt"></i>
                            @elseif($user->role==='admin')<i class="fas fa-user-tie"></i>
                            @else<i class="fas fa-concierge-bell"></i>@endif
                            {{ ucfirst(str_replace('_',' ',$user->role)) }}
                        </span>
                    </td>
                    <td style="color:#64748b;font-size:.85rem;">{{ $user->phone ?? '—' }}</td>
                    <td><div style="font-weight:600;">{{ $user->created_at->format('M d, Y') }}</div><div style="font-size:.72rem;color:#8392ab;">{{ $user->created_at->diffForHumans() }}</div></td>
                    <td><a href="{{ route('admin.users.edit', $user) }}" class="btn btn-info btn-sm" title="Edit"><i class="fas fa-edit"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:3rem;color:#94a3b8;"><i class="fas fa-users-slash" style="font-size:3rem;opacity:.25;display:block;margin-bottom:1rem;"></i>No users found</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
