@extends('layouts.app')
@section('title', 'Blocked Rooms')
@section('page-title', 'Blocked Rooms')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#c0392b,#922b21);">
    <div>
        <h3><i class="fas fa-ban"></i> Blocked Rooms</h3>
        <p>View and manage all currently blocked rooms</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('rooms.blocking.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#c0392b;">
            <i class="fas fa-list"></i> All Rooms
        </a>
    </div>
</div>

@php
$expiringSoon = $blockedRooms->filter(fn($r) => $r->blocked_until && \Carbon\Carbon::parse($r->blocked_until)->diffInDays(now(),false) <= 3)->count();
@endphp

<div class="stat-grid stat-grid-3" style="margin-bottom:2rem;">
    <div class="stat-card" style="background:linear-gradient(135deg,#c0392b,#922b21);color:#fff;border:none;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div><div style="opacity:.85;font-size:.875rem;font-weight:600;">Total Blocked</div><div style="font-size:2rem;font-weight:700;">{{ $blockedRooms->total() }}</div></div>
            <div style="width:52px;height:52px;background:rgba(255,255,255,.2);border-radius:.75rem;display:flex;align-items:center;justify-content:center;font-size:1.4rem;"><i class="fas fa-ban"></i></div>
        </div>
    </div>
    <div class="stat-card" style="background:linear-gradient(135deg,#e8a020,#c87f10);color:#fff;border:none;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div><div style="opacity:.85;font-size:.875rem;font-weight:600;">Auto-Unblock</div><div style="font-size:2rem;font-weight:700;">{{ $blockedRooms->where('auto_unblock',true)->count() }}</div></div>
            <div style="width:52px;height:52px;background:rgba(255,255,255,.2);border-radius:.75rem;display:flex;align-items:center;justify-content:center;font-size:1.4rem;"><i class="fas fa-clock"></i></div>
        </div>
    </div>
    <div class="stat-card" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;border:none;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div><div style="opacity:.85;font-size:.875rem;font-weight:600;">Expiring Soon</div><div style="font-size:2rem;font-weight:700;">{{ $expiringSoon }}</div></div>
            <div style="width:52px;height:52px;background:rgba(255,255,255,.2);border-radius:.75rem;display:flex;align-items:center;justify-content:center;font-size:1.4rem;"><i class="fas fa-exclamation-triangle"></i></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="section-title" style="margin:0;"><i class="fas fa-list"></i> Currently Blocked Rooms</h6>
    </div>
    <div class="card-body p-0">
        @if($blockedRooms->count() > 0)
        <div style="overflow-x:auto;">
            <table class="table-modern" style="width:100%;">
                <thead><tr>
                    <th>Room</th><th>Reason</th><th>Block Period</th><th>Status</th><th>Actions</th>
                </tr></thead>
                <tbody>
                    @foreach($blockedRooms as $room)
                    @php $days = $room->blocked_until ? \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($room->blocked_until),false) : null; @endphp
                    <tr>
                        <td>
                            <strong style="color:#344767;">Room {{ $room->room_number }}</strong>
                            <div style="font-size:.75rem;color:#67748e;">{{ $room->room_type }} &mdash; &#8369;{{ number_format($room->rate_per_night,2) }}/night</div>
                        </td>
                        <td style="max-width:200px;font-weight:600;color:#344767;">{{ $room->block_reason }}</td>
                        <td style="font-size:.875rem;">
                            @if($room->blocked_from)<div><strong>From:</strong> {{ \Carbon\Carbon::parse($room->blocked_from)->format('M j, Y') }}</div>@endif
                            @if($room->blocked_until)
                                <div><strong>Until:</strong> {{ \Carbon\Carbon::parse($room->blocked_until)->format('M j, Y') }}</div>
                                <div style="color:{{ $days>0?'#e8a020':'#c0392b' }};font-weight:600;">
                                    {{ $days>0 ? $days.' days remaining' : ($days==0 ? 'Expires today' : 'Expired '.abs($days).' days ago') }}
                                </div>
                            @else
                                <div style="color:#e8a020;font-weight:600;">Indefinite block</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge-modern" style="background:#fee2e2;color:#991b1b;"><i class="fas fa-ban"></i> Blocked</span>
                            @if($room->auto_unblock && $room->blocked_until)
                                <span class="badge-modern" style="background:#dbeafe;color:#1e40af;font-size:.65rem;margin-left:.25rem;"><i class="fas fa-clock"></i> Auto</span>
                            @endif
                            @if($days !== null && $days <= 3 && $days >= 0)
                                <div style="margin-top:.35rem;"><span class="badge-modern" style="background:#fef3c7;color:#92400e;font-size:.65rem;"><i class="fas fa-exclamation-triangle"></i> Expiring Soon</span></div>
                            @elseif($days !== null && $days < 0)
                                <div style="margin-top:.35rem;"><span class="badge-modern" style="background:#fee2e2;color:#991b1b;font-size:.65rem;"><i class="fas fa-times-circle"></i> Expired</span></div>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:.5rem;">
                                <form action="{{ route('rooms.unblock', $room) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="quick-action-btn" style="background:#2d7a4f;color:#fff;padding:.4rem .9rem;font-size:.8rem;"
                                            onclick="return confirm('Unblock Room {{ $room->room_number }}?')">
                                        <i class="fas fa-check-circle"></i> Unblock
                                    </button>
                                </form>
                                <a href="{{ route('rooms.blocking.create', $room) }}" class="quick-action-btn" style="background:#1e40af;color:#fff;padding:.4rem .9rem;font-size:.8rem;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($blockedRooms->hasPages())
        <div style="padding:1.25rem;">{{ $blockedRooms->links() }}</div>
        @endif
        @else
        <div style="text-align:center;padding:4rem;color:#67748e;">
            <i class="fas fa-check-circle" style="font-size:4rem;color:#2d7a4f;opacity:.4;display:block;margin-bottom:1rem;"></i>
            <h5 style="color:#344767;">No Blocked Rooms</h5>
            <p style="margin-bottom:1.5rem;">All rooms are currently available.</p>
            <a href="{{ route('rooms.blocking.index') }}" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                <i class="fas fa-ban"></i> Block a Room
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
