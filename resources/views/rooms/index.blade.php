@extends('layouts.app')

@section('title', 'Rooms')
@section('page-title', 'Room Management')

@section('content')
<div class="dash-header" style="background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%);">
    <div>
        <h3><i class="fas fa-door-open"></i> Room Management</h3>
        <p>Manage all hotel rooms and their availability</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('rooms.create') }}" class="quick-action-btn" style="background:#fff; color:#2d7a4f;">
            <i class="fas fa-plus"></i> Add Room
        </a>
    </div>
</div>

@php $activeTab = request('tab', 'rooms'); @endphp

<div class="card">
    {{-- Tabs --}}
    <div style="display:flex; gap:.25rem; padding:0 1.5rem; border-bottom:2px solid #e9ecef;">
        <a href="{{ route('rooms.index', ['tab' => 'rooms']) }}"
           style="padding:.875rem 1.25rem; text-decoration:none; font-weight:600; font-size:.875rem; white-space:nowrap;
                  color:{{ $activeTab === 'rooms' ? '#2d7a4f' : '#67748e' }};
                  border-bottom:3px solid {{ $activeTab === 'rooms' ? '#2d7a4f' : 'transparent' }};
                  transition:all .2s;">
            <i class="fas fa-door-open"></i> All Rooms
        </a>
        <a href="{{ route('rooms.index', ['tab' => 'pricing']) }}"
           style="padding:.875rem 1.25rem; text-decoration:none; font-weight:600; font-size:.875rem; white-space:nowrap;
                  color:{{ $activeTab === 'pricing' ? '#2d7a4f' : '#67748e' }};
                  border-bottom:3px solid {{ $activeTab === 'pricing' ? '#2d7a4f' : 'transparent' }};
                  transition:all .2s;">
            <i class="fas fa-history"></i> Pricing History
        </a>
    </div>

    {{-- ── TAB: All Rooms ── --}}
    @if($activeTab === 'rooms')
    <div class="card-body" style="padding:0; overflow-x:auto;">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Room Number</th><th>Type</th><th>Rate/Night</th>
                    <th>Capacity</th><th>Floor</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td><strong style="color:#344767; font-size:1rem;">{{ $room->room_number }}</strong></td>
                    <td style="color:#67748e;">{{ $room->room_type }}</td>
                    <td><strong style="color:#344767;">&#8369;{{ number_format($room->rate_per_night,2) }}</strong></td>
                    <td style="color:#67748e;"><i class="fas fa-user" style="font-size:.75rem;"></i> {{ $room->capacity }} {{ $room->capacity > 1 ? 'guests' : 'guest' }}</td>
                    <td style="color:#67748e;">{{ $room->floor ?? '-' }}</td>
                    <td>
                        @if($room->status == 'available')
                            <span class="badge-modern badge-checked_in">Available</span>
                        @elseif($room->status == 'occupied')
                            <span class="badge-modern badge-cancelled">Occupied</span>
                        @elseif($room->status == 'maintenance')
                            <span class="badge-modern badge-partial">Maintenance</span>
                        @elseif($room->status == 'blocked')
                            <span class="badge-modern badge-checked_out"><i class="fas fa-ban"></i> Blocked</span>
                            @if($room->auto_unblock && $room->blocked_until)
                                <span class="badge-modern badge-confirmed" style="margin-left:.25rem;"><i class="fas fa-clock"></i> Auto</span>
                            @endif
                        @else
                            <span class="badge-modern badge-confirmed">Reserved</span>
                        @endif
                        @if($room->block_reason)
                            <div style="font-size:.75rem; color:#8392ab; margin-top:.25rem;">{{ $room->block_reason }}</div>
                        @endif
                        @if($room->status == 'blocked' && $room->blocked_from)
                            <div style="font-size:.7rem; color:#8392ab; margin-top:.2rem;">
                                <i class="fas fa-calendar"></i>
                                {{ \Carbon\Carbon::parse($room->blocked_from)->format('M d, Y') }}
                                @if($room->blocked_until)
                                    – {{ \Carbon\Carbon::parse($room->blocked_until)->format('M d, Y') }}
                                    @php $daysLeft = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($room->blocked_until), false); @endphp
                                    @if($daysLeft >= 0)
                                        <span style="color:#ffa726;">({{ $daysLeft }} {{ $daysLeft == 1 ? 'day' : 'days' }} left)</span>
                                    @endif
                                @else
                                    – <span style="color:#e53935;">Indefinite</span>
                                @endif
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex; gap:.35rem; flex-wrap:wrap;">
                            <a href="{{ route('rooms.show',$room) }}" class="btn btn-info btn-sm" title="View"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('rooms.edit',$room) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                            @if($room->status == 'blocked')
                                <form action="{{ route('rooms.unblock',$room) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" title="Unblock"><i class="fas fa-check-circle"></i></button>
                                </form>
                            @else
                                <a href="{{ route('rooms.blocking.create',$room) }}" class="btn btn-secondary btn-sm" title="Block"><i class="fas fa-ban"></i></a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:3rem; color:#8392ab;">
                        <i class="fas fa-door-open" style="font-size:3rem; opacity:.2; display:block; margin-bottom:1rem;"></i>
                        <p style="font-size:1rem; font-weight:600; margin:0;">No rooms found</p>
                        <p style="font-size:.875rem; margin:.5rem 0 0;">Add your first room to get started!</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div style="padding:1.25rem 1.5rem; border-top:1px solid #f0f2f5;">{{ $rooms->links() }}</div>
    </div>
    @endif

    {{-- ── TAB: Pricing History ── --}}
    @if($activeTab === 'pricing')
    <div class="card-body" style="padding:1.5rem;">

        {{-- Current rates summary --}}
        @if($latestRates->count())
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:1rem; margin-bottom:1.5rem;">
            @foreach($latestRates as $type => $entry)
            <div style="background:#f8fdf9; border:1.5px solid #c8e6c9; border-radius:12px; padding:1rem 1.1rem;">
                <div style="font-size:.7rem; font-weight:700; color:#8392ab; text-transform:uppercase; letter-spacing:.05em; margin-bottom:.3rem;">{{ $type }}</div>
                <div style="font-size:1.25rem; font-weight:800; color:#2d7a4f;">&#8369;{{ number_format($entry->new_rate, 2) }}</div>
                <div style="font-size:.7rem; color:#adb5bd; margin-top:.2rem;">current rate / night</div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Filter by room type --}}
        <form method="GET" action="{{ route('rooms.index') }}" style="display:flex; gap:.5rem; align-items:center; margin-bottom:1.25rem;">
            <input type="hidden" name="tab" value="pricing">
            <select name="ph_room_type" class="form-control" style="font-size:.85rem; padding:.4rem .75rem; max-width:200px;" onchange="this.form.submit()">
                <option value="">All Room Types</option>
                @foreach($roomTypes as $type)
                    <option value="{{ $type }}" {{ request('ph_room_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
            @if(request('ph_room_type'))
                <a href="{{ route('rooms.index', ['tab' => 'pricing']) }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i> Clear</a>
            @endif
        </form>

        <div style="overflow-x:auto;">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Room Type</th>
                    <th>Triggered By</th>
                    <th style="text-align:right;">Old Rate</th>
                    <th></th>
                    <th style="text-align:right;">New Rate</th>
                    <th style="text-align:right;">Change</th>
                    <th>Changed By</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($priceHistory as $entry)
                @php
                    $diff       = $entry->old_rate !== null ? (float)$entry->new_rate - (float)$entry->old_rate : null;
                    $isIncrease = $diff !== null && $diff > 0;
                    $isDecrease = $diff !== null && $diff < 0;
                    $isNew      = $entry->old_rate === null;
                    $changedByUser = $entry->changed_by ? \App\Models\User::find($entry->changed_by) : null;
                    $changedAt  = \Carbon\Carbon::parse($entry->changed_at);
                @endphp
                <tr>
                    <td>
                        <span style="background:#e8f5e9; color:#2d7a4f; font-weight:700; font-size:.8rem; padding:3px 10px; border-radius:20px;">
                            {{ $entry->room_type }}
                        </span>
                    </td>
                    <td style="color:#67748e; font-size:.85rem;">
                        @if($entry->room_number)
                            <i class="fas fa-door-open" style="color:#adb5bd;"></i> Room {{ $entry->room_number }}
                        @else
                            <span style="color:#adb5bd;">—</span>
                        @endif
                    </td>
                    <td style="text-align:right;">
                        @if($isNew)
                            <span style="color:#adb5bd; font-size:.8rem;">—</span>
                        @else
                            <span style="text-decoration:line-through; color:#adb5bd;">&#8369;{{ number_format($entry->old_rate, 2) }}</span>
                        @endif
                    </td>
                    <td style="text-align:center; color:#adb5bd; font-size:.75rem;">
                        @if(!$isNew)<i class="fas fa-arrow-right"></i>@endif
                    </td>
                    <td style="text-align:right;">
                        <strong style="color:#344767;">&#8369;{{ number_format($entry->new_rate, 2) }}</strong>
                    </td>
                    <td style="text-align:right;">
                        @if($isNew)
                            <span style="background:#e3f2fd; color:#1976d2; font-size:.75rem; font-weight:700; padding:2px 8px; border-radius:20px;"><i class="fas fa-plus-circle"></i> New</span>
                        @elseif($isIncrease)
                            <span style="background:#fce4ec; color:#c62828; font-size:.75rem; font-weight:700; padding:2px 8px; border-radius:20px;"><i class="fas fa-arrow-up"></i> +&#8369;{{ number_format($diff, 2) }}</span>
                        @elseif($isDecrease)
                            <span style="background:#e8f5e9; color:#2e7d32; font-size:.75rem; font-weight:700; padding:2px 8px; border-radius:20px;"><i class="fas fa-arrow-down"></i> &#8369;{{ number_format($diff, 2) }}</span>
                        @else
                            <span style="color:#adb5bd; font-size:.8rem;">No change</span>
                        @endif
                    </td>
                    <td style="font-size:.85rem; color:#344767;">
                        @if($changedByUser)
                            <div style="font-weight:600;">{{ $changedByUser->name }}</div>
                            <div style="font-size:.72rem; color:#adb5bd;">{{ ucfirst(str_replace('_', ' ', $changedByUser->role)) }}</div>
                        @else
                            <span style="color:#adb5bd;">System</span>
                        @endif
                    </td>
                    <td style="font-size:.82rem; color:#67748e; white-space:nowrap;">
                        <div>{{ $changedAt->format('M d, Y') }}</div>
                        <div style="color:#adb5bd;">{{ $changedAt->format('h:i A') }}</div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:3rem; color:#8392ab;">
                        <i class="fas fa-history" style="font-size:3rem; opacity:.2; display:block; margin-bottom:1rem;"></i>
                        <p style="font-size:1rem; font-weight:600; margin:0;">No price changes recorded yet</p>
                        <p style="font-size:.875rem; margin:.5rem 0 0;">Changes will appear here when room rates are updated.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        @if($priceHistory->hasPages())
        <div style="margin-top:1.25rem;">{{ $priceHistory->links() }}</div>
        @endif
    </div>
    @endif
</div>
@endsection
