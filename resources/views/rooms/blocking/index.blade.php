@extends('layouts.app')
@section('title', 'Room Blocking Management')
@section('page-title', 'Room Blocking')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-ban"></i> Room Blocking Management</h3>
        <p>Block and unblock rooms for maintenance or other purposes</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('rooms.blocked') }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-list"></i> View Blocked Rooms
        </a>
    </div>
</div>

<div class="stat-grid stat-grid-4" style="margin-bottom:2rem;">
    @php
    $statCards = [
        ['Available','available','#2d7a4f','check-circle'],
        ['Blocked','blocked','#c0392b','ban'],
        ['Maintenance','maintenance','#e8a020','tools'],
        ['Occupied','occupied','#1e40af','user'],
    ];
    @endphp
    @foreach($statCards as [$label,$status,$color,$icon])
    <div class="stat-card" style="background:{{ $color }};color:#fff;border:none;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div style="color:rgba(255,255,255,.85);font-size:.875rem;font-weight:600;margin-bottom:.35rem;">{{ $label }}</div>
                <div style="font-size:2rem;font-weight:700;color:#fff;">{{ $rooms->where('status',$status)->count() }}</div>
            </div>
            <div style="width:52px;height:52px;background:rgba(255,255,255,.2);border-radius:.75rem;display:flex;align-items:center;justify-content:center;font-size:1.4rem;">
                <i class="fas fa-{{ $icon }}"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
        <h6 class="section-title" style="margin:0;"><i class="fas fa-list"></i> All Rooms</h6>
    </div>
    <div class="card-body p-0">
        <div style="overflow-x:auto;">
            <table class="table-modern" style="width:100%;">
                <thead><tr>
                    <th>Room</th><th>Type</th><th>Rate/Night</th><th>Status</th><th>Block Details</th><th>Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($rooms as $room)
                    <tr>
                        <td><strong style="color:#2d7a4f;">{{ $room->room_number }}</strong></td>
                        <td style="color:#67748e;">{{ $room->room_type }}</td>
                        <td><strong>&#8369;{{ number_format($room->rate_per_night,2) }}</strong></td>
                        <td>
                            @if($room->status=='available')
                                <span class="badge-modern" style="background:#d1fae5;color:#065f46;"><i class="fas fa-check-circle"></i> Available</span>
                            @elseif($room->status=='blocked')
                                <span class="badge-modern" style="background:#fee2e2;color:#991b1b;"><i class="fas fa-ban"></i> Blocked</span>
                                @if($room->auto_unblock && $room->blocked_until)
                                    <span class="badge-modern" style="background:#dbeafe;color:#1e40af;font-size:.65rem;margin-left:.25rem;"><i class="fas fa-clock"></i> Auto</span>
                                @endif
                            @elseif($room->status=='occupied')
                                <span class="badge-modern" style="background:#fef3c7;color:#92400e;"><i class="fas fa-user"></i> Occupied</span>
                            @elseif($room->status=='maintenance')
                                <span class="badge-modern" style="background:#fef3c7;color:#92400e;"><i class="fas fa-tools"></i> Maintenance</span>
                            @endif
                        </td>
                        <td style="font-size:.85rem;">
                            @if($room->status=='blocked')
                                <div><strong>Reason:</strong> {{ $room->block_reason }}</div>
                                @if($room->blocked_from)<div><strong>From:</strong> {{ \Carbon\Carbon::parse($room->blocked_from)->format('M j, Y') }}</div>@endif
                                @if($room->blocked_until)
                                    @php $days = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($room->blocked_until),false); @endphp
                                    <div><strong>Until:</strong> {{ \Carbon\Carbon::parse($room->blocked_until)->format('M j, Y') }}</div>
                                    <div style="color:{{ $days>0?'#e8a020':'#c0392b' }};">
                                        <strong>{{ $days>0 ? $days.' days remaining' : ($days==0 ? 'Expires today' : abs($days).' days ago') }}</strong>
                                    </div>
                                @else
                                    <div style="color:#e8a020;"><strong>Indefinite</strong></div>
                                @endif
                            @else
                                <span style="color:#67748e;">—</span>
                            @endif
                        </td>
                        <td>
                            @if($room->status=='blocked')
                                <form action="{{ route('rooms.unblock', $room) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="quick-action-btn" style="background:#2d7a4f;color:#fff;padding:.4rem .9rem;font-size:.8rem;"
                                            onclick="return confirm('Unblock Room {{ $room->room_number }}?')">
                                        <i class="fas fa-check-circle"></i> Unblock
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('rooms.blocking.create', $room) }}" class="quick-action-btn" style="background:#c0392b;color:#fff;padding:.4rem .9rem;font-size:.8rem;">
                                    <i class="fas fa-ban"></i> Block
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;padding:3rem;color:#67748e;">
                        <i class="fas fa-door-open" style="font-size:3rem;opacity:.2;display:block;margin-bottom:1rem;"></i>
                        <p style="margin:0;font-weight:600;">No rooms found</p>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rooms->hasPages())
        <div style="padding:1.25rem;">{{ $rooms->links() }}</div>
        @endif
    </div>
</div>
@endsection
