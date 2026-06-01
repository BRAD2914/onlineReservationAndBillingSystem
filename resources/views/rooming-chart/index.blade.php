@extends('layouts.app')

@section('title', 'Rooming Chart')
@section('page-title', 'Rooming Chart')

@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-th"></i> Rooming Chart</h3>
        <p>Visual overview of room occupancy and bookings</p>
    </div>
</div>

{{-- Quick Stats --}}
@php
    $stats = [
        ['Total Rooms',    $totalRooms,       'door-open',  '#2d7a4f'],
        ['Occupied',       $occupiedToday,    'bed',        '#1e5a37'],
        ['Available',      $availableToday,   'check-circle','#43a047'],
        ['Occupancy Rate', $occupancyRate.'%','chart-pie',  '#66bb6a'],
    ];
@endphp
<div class="stat-grid stat-grid-4" style="margin-bottom:2rem;">
    @foreach($stats as [$label,$val,$icon,$color])
    <div class="stat-card gradient" style="background:linear-gradient(135deg,{{ $color }},{{ $color }}dd);color:#fff;border:none;box-shadow:0 4px 20px {{ $color }}55;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div class="stat-label" style="color:rgba(255,255,255,.9);">{{ $label }}</div>
                <div class="stat-value lg" style="color:#fff;">{{ $val }}</div>
                <div style="font-size:.7rem;color:rgba(255,255,255,.75);margin-top:.2rem;">As of today</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2);margin-bottom:0;color:#fff;"><i class="fas fa-{{ $icon }}"></i></div>
        </div>
    </div>
    @endforeach
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-filter"></i> Filters &amp; Navigation</h6></div>
    <div class="card-body">
        <form method="GET" action="{{ route('rooming-chart.index') }}" id="filterForm">
            <div class="form-row-4" style="margin-bottom:1rem;">
                <div class="form-group" style="margin:0;">
                    <label class="form-label-sm"><i class="fas fa-calendar"></i> Start Date</label>
                    <input type="date" name="start_date" id="startDate" class="form-control" value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div class="form-group" style="margin:0;">
                    <label class="form-label-sm"><i class="fas fa-calendar-week"></i> Duration</label>
                    <select name="days" id="daysSelect" class="form-control">
                        @foreach([7,14,21,30] as $d)
                        <option value="{{ $d }}" {{ $days==$d?'selected':'' }}>{{ $d }} days</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin:0;">
                    <label class="form-label-sm"><i class="fas fa-door-open"></i> Room Type</label>
                    <select name="room_type" id="roomTypeFilter" class="form-control">
                        <option value="">All Types</option>
                        @foreach($rooms->pluck('room_type')->unique() as $type)
                        <option value="{{ $type }}" {{ request('room_type')==$type?'selected':'' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin:0;">
                    <label class="form-label-sm"><i class="fas fa-search"></i> Search</label>
                    <input type="text" name="search" id="searchInput" class="form-control" placeholder="Guest, Room, or ID..." value="{{ request('search') }}">
                </div>
            </div>
            
            <div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1rem;">
                @foreach([['today','Today','calendar-day','#2d7a4f'],['prev','Previous','chevron-left','#5a6c57'],['next','Next','chevron-right','#5a6c57'],['week','This Week','calendar-week','#43a047'],['month','This Month','calendar-alt','#66bb6a']] as [$action,$label,$icon,$color])
                <button type="button" onclick="navigateDate('{{ $action }}')" class="quick-action-btn" style="background:{{ $color }};color:#fff;">
                    <i class="fas fa-{{ $icon }}"></i> {{ $label }}
                </button>
                @endforeach
            </div>
            
            <div style="display:flex;gap:.5rem;">
                <button type="submit" class="quick-action-btn" style="flex:1;background:linear-gradient(135deg,#2d7a4f,#1e5a37);color:#fff;">
                    <i class="fas fa-sync"></i> Update Chart
                </button>
                @if(request('search') || request('room_type'))
                <a href="{{ route('rooming-chart.index', ['start_date'=>request('start_date'),'days'=>request('days')]) }}" class="quick-action-btn" style="background:#5a6c57;color:#fff;">
                    <i class="fas fa-times"></i> Clear
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Unassigned Confirmed Bookings --}}
<div style="margin-bottom:1.5rem;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.875rem;flex-wrap:wrap;gap:.5rem;">
        <div style="display:flex;align-items:center;gap:.75rem;">
            <div style="width:38px;height:38px;background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-map-marker-alt" style="color:#fff;font-size:1rem;"></i>
            </div>
            <div>
                <div style="font-weight:800;color:#344767;font-size:.95rem;">Unassigned Confirmed Bookings</div>
                <div style="font-size:.75rem;color:#8392ab;">Payment verified — assign a room to plot on the chart</div>
            </div>
        </div>
        @if($unassignedBookings->count() > 0)
        <span style="background:#fff8e1;color:#856404;border:1.5px solid #ffe082;font-size:.75rem;font-weight:700;padding:4px 14px;border-radius:20px;">
            <i class="fas fa-exclamation-circle"></i> {{ $unassignedBookings->count() }} pending assignment
        </span>
        @endif
    </div>

    @if($unassignedBookings->isEmpty())
    <div style="background:#f0fdf4;border:1.5px solid #c8e6d4;border-radius:12px;padding:1.5rem;text-align:center;">
        <i class="fas fa-check-circle" style="font-size:1.75rem;color:#2d7a4f;display:block;margin-bottom:.5rem;"></i>
        <div style="font-size:.875rem;font-weight:700;color:#2d7a4f;">All confirmed bookings have been assigned.</div>
        <div style="font-size:.75rem;color:#8392ab;margin-top:.25rem;">New bookings will appear here once payment is verified.</div>
    </div>
    @else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1rem;">
        @foreach($unassignedBookings as $ub)
        @php
            $nights = $ub->check_in->diffInDays($ub->check_out);
            $daysUntil = now()->diffInDays($ub->check_in, false);
            $urgency = $daysUntil <= 1 ? 'urgent' : ($daysUntil <= 3 ? 'soon' : 'normal');
            $urgencyColor = $urgency === 'urgent' ? '#dc2626' : ($urgency === 'soon' ? '#d97706' : '#2d7a4f');
            $urgencyBg    = $urgency === 'urgent' ? '#fee2e2' : ($urgency === 'soon' ? '#fef3c7' : '#f0fdf4');
            $urgencyLabel = $urgency === 'urgent' ? 'Today / Overdue' : ($urgency === 'soon' ? 'In '.$daysUntil.' days' : 'In '.$daysUntil.' days');
        @endphp
        <div style="background:#fff;border:1.5px solid {{ $urgency === 'urgent' ? '#fca5a5' : ($urgency === 'soon' ? '#fde68a' : '#e2e8f0') }};border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.06);">
            {{-- Card top accent --}}
            <div style="height:4px;background:linear-gradient(90deg,{{ $urgencyColor }},{{ $urgencyColor }}88);"></div>

            <div style="padding:1rem;">
                {{-- Header row --}}
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.875rem;">
                    <div style="display:flex;align-items:center;gap:.6rem;">
                        <div style="width:36px;height:36px;background:{{ $urgencyBg }};border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:800;color:{{ $urgencyColor }};font-size:.85rem;">
                            {{ strtoupper(substr($ub->guest_name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:700;color:#344767;font-size:.875rem;line-height:1.2;">{{ $ub->guest_name }}</div>
                            <div style="font-size:.7rem;color:#adb5bd;">Booking #{{ str_pad($ub->id, 6, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </div>
                    <span style="background:{{ $urgencyBg }};color:{{ $urgencyColor }};border:1px solid {{ $urgencyColor }}40;font-size:.65rem;font-weight:700;padding:3px 9px;border-radius:20px;white-space:nowrap;">
                        <i class="fas fa-clock"></i> {{ $urgencyLabel }}
                    </span>
                </div>

                {{-- Details --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem;margin-bottom:.875rem;">
                    <div style="background:#f8f9fa;border-radius:8px;padding:.5rem .75rem;">
                        <div style="font-size:.65rem;color:#adb5bd;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.2rem;">Room Type</div>
                        <div style="font-size:.8rem;font-weight:700;color:#344767;">{{ $ub->room_type ?? 'Standard' }}</div>
                    </div>
                    <div style="background:#f8f9fa;border-radius:8px;padding:.5rem .75rem;">
                        <div style="font-size:.65rem;color:#adb5bd;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.2rem;">Duration</div>
                        <div style="font-size:.8rem;font-weight:700;color:#344767;">{{ $nights }} night{{ $nights != 1 ? 's' : '' }}</div>
                    </div>
                    <div style="background:#f8f9fa;border-radius:8px;padding:.5rem .75rem;">
                        <div style="font-size:.65rem;color:#adb5bd;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.2rem;">Check-in</div>
                        <div style="font-size:.8rem;font-weight:700;color:#344767;">{{ $ub->check_in->format('M d, Y') }}</div>
                    </div>
                    <div style="background:#f8f9fa;border-radius:8px;padding:.5rem .75rem;">
                        <div style="font-size:.65rem;color:#adb5bd;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.2rem;">Check-out</div>
                        <div style="font-size:.8rem;font-weight:700;color:#344767;">{{ $ub->check_out->format('M d, Y') }}</div>
                    </div>
                </div>

                {{-- Bill status --}}
                @if($ub->bill)
                @php
                    $balance = max(0, (float)$ub->bill->total_amount - (float)$ub->bill->paid_amount);
                @endphp
                <div style="display:flex;align-items:center;justify-content:space-between;background:#f8f9fa;border-radius:8px;padding:.5rem .75rem;margin-bottom:.875rem;">
                    <div style="font-size:.75rem;color:#67748e;">
                        <i class="fas fa-file-invoice-dollar"></i>
                        &#8369;{{ number_format($ub->bill->total_amount, 2) }}
                        @if($balance > 0)
                        <span style="color:#dc2626;font-size:.7rem;"> · &#8369;{{ number_format($balance, 2) }} due</span>
                        @endif
                    </div>
                    <span style="font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:20px;
                        background:{{ $ub->bill->payment_status === 'paid' ? '#dcfce7' : ($ub->bill->payment_status === 'partial' ? '#fef3c7' : '#fee2e2') }};
                        color:{{ $ub->bill->payment_status === 'paid' ? '#166534' : ($ub->bill->payment_status === 'partial' ? '#92400e' : '#991b1b') }};">
                        {{ ucfirst($ub->bill->payment_status) }}
                    </span>
                </div>
                @endif

                {{-- Assign room --}}
                @if(!$isAdmin)
                <div style="display:flex;gap:.5rem;align-items:center;">
                    <select class="form-control" id="roomPick_{{ $ub->id }}" style="font-size:.8rem;padding:.4rem .6rem;flex:1;border-radius:8px;">
                        <option value="">— Pick a room —</option>
                        @php
                            $matchingRooms = $allRooms->filter(fn($r) => strcasecmp($r->room_type, $ub->room_type ?? '') === 0);
                            $otherRooms    = $allRooms->filter(fn($r) => strcasecmp($r->room_type, $ub->room_type ?? '') !== 0);
                        @endphp
                        @if($matchingRooms->isNotEmpty())
                        <optgroup label="{{ $ub->room_type }} (matching)">
                            @foreach($matchingRooms as $r)
                            <option value="{{ $r->room_number }}">Room {{ $r->room_number }}</option>
                            @endforeach
                        </optgroup>
                        @endif
                        @if($otherRooms->isNotEmpty())
                        <optgroup label="Other rooms">
                            @foreach($otherRooms as $r)
                            <option value="{{ $r->room_number }}">Room {{ $r->room_number }} ({{ $r->room_type }})</option>
                            @endforeach
                        </optgroup>
                        @endif
                    </select>
                    <button type="button" onclick="assignRoom({{ $ub->id }})"
                        style="padding:.45rem 1rem;background:linear-gradient(135deg,#2d7a4f,#1e5a37);color:#fff;border:none;border-radius:8px;font-size:.8rem;font-weight:700;cursor:pointer;white-space:nowrap;flex-shrink:0;">
                        <i class="fas fa-map-marker-alt"></i> Assign
                    </button>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- Rooming Chart --}}
<div class="card" id="chartView">
    <div class="card-header">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
            <h6 class="section-title" style="margin:0;"><i class="fas fa-calendar-alt"></i> Room Occupancy Chart</h6>
            <span style="color:#67748e;font-size:.875rem;font-weight:600;">
                {{ $startDate->format('M d') }} - {{ $startDate->copy()->addDays($days - 1)->format('M d, Y') }}
            </span>
        </div>
    </div>
    <div class="card-body p-0" style="overflow-x:auto;">
        <table class="rooming-table">
            <thead>
                <tr>
                    <th class="room-col"><i class="fas fa-door-open"></i> Rooms</th>
                    @foreach($dateRange as $date)
                    @php $isToday=$date->isToday(); $isWeekend=$date->isWeekend(); @endphp
                    <th class="date-col {{ $isToday?'today':($isWeekend?'weekend':'') }}">
                        <div class="date-day">{{ $date->format('D') }}</div>
                        <div class="date-num">{{ $date->format('M d') }}</div>
                        @if($isToday)<div class="today-badge">TODAY</div>@endif
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($rooms as $room)
                <tr>
                    <td class="room-col">
                        <div class="room-info">
                            <div class="room-badge">{{ substr($room->room_number,-2) }}</div>
                            <div>
                                <strong>{{ $room->room_number }}</strong>
                                <div class="room-type">{{ $room->room_type }}</div>
                            </div>
                        </div>
                    </td>
                    @foreach($dateRange as $date)
                    @php
                        $isFH = stripos($room->room_type,'function hall')!==false;
                        $booking = $bookings->first(function($b) use ($room, $date, $isFH) {
                            if ($b->room_number !== $room->room_number) return false;
                            if ($b->status === 'checked_out') {
                                // Show checked-out bookings spanning their full stay period
                                return $isFH
                                    ? $date->isSameDay($b->check_in)
                                    : $date->between($b->check_in, $b->check_out);
                            }
                            return $isFH
                                ? $date->isSameDay($b->check_in)
                                : $date->between($b->check_in, $b->check_out->subDay());
                        });
                        $isCI = $booking && $date->isSameDay($booking->check_in);
                        $isCO = $booking && $date->isSameDay($booking->check_out);
                        $isToday = $date->isToday();
                    @endphp
                    <td class="booking-cell {{ $isToday?'today':'' }}">
                        @if($booking)
                        <div class="booking-block status-{{ $booking->status }} {{ $isCI?'check-in':($isCO?'check-out':'') }}"
                             onclick="showBookingDetails({{ $booking->id }})"
                             data-booking-id="{{ $booking->id }}">
                            <div class="booking-header">
                                @if($isFH)
                                <div class="booking-badge"><i class="fas fa-calendar-day"></i> EVENT</div>
                                @elseif($booking->status === 'checked_out')
                                <div class="booking-badge"><i class="fas fa-check-double"></i> CHECKED OUT</div>
                                @elseif($isCI)
                                <div class="booking-badge"><i class="fas fa-sign-in-alt"></i> CHECK-IN</div>
                                @elseif($isCO)
                                <div class="booking-badge"><i class="fas fa-sign-out-alt"></i> CHECK-OUT</div>
                                @else
                                <div class="booking-badge"><i class="fas fa-bed"></i> OCCUPIED</div>
                                @endif
                                <div class="booking-id">#{{ $booking->id }}</div>
                            </div>
                            <div class="booking-guest">
                                <i class="fas fa-user"></i>
                                <strong>{{ Str::limit($booking->guest_name,18) }}</strong>
                            </div>
                            @if($booking->room_rate)
                            <div class="booking-rate">
                                <i class="fas fa-money-bill-wave"></i>
                                &#8369;{{ number_format($booking->room_rate,0) }}/night
                            </div>
                            @endif
                            <div class="booking-footer">
                                @if($booking->serviceRequests->count()>0)
                                <div class="service-count"><i class="fas fa-concierge-bell"></i> {{ $booking->serviceRequests->count() }}</div>
                                @else<div></div>@endif
                                <div class="click-hint"><i class="fas fa-info-circle"></i> Click</div>
                            </div>
                        </div>
                        @else
                        @if(!$isAdmin)
                        <div class="empty-cell available-cell"
                             onclick="openQuickBook('{{ $room->room_number }}','{{ addslashes($room->room_type) }}',{{ (float)($room->rate_per_night ?? 0) }},'{{ $date->format('Y-m-d') }}')"
                             title="Click to book Room {{ $room->room_number }} on {{ $date->format('M d') }}">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        @else
                        <div class="empty-cell"><i class="fas fa-door-open"></i></div>
                        @endif
                        @endif
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Legend --}}
<div class="card mt-4">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-info-circle"></i> Legend</h6></div>
    <div class="card-body">
        <div class="legend-grid">
            @foreach([['pending','#e8a020'],['confirmed','#2d7a4f'],['checked_in','#1e5a37'],['checked_out','#5a6c57'],['cancelled','#c0392b'],['available','#f8f9fa']] as [$status,$color])
            <div class="legend-item">
                <div class="legend-color" style="background:{{ $color }};{{ $status=='available'?'border:1px solid #dee2e6;':'' }}"></div>
                <span>{{ ucfirst(str_replace('_',' ',$status)) }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Booking Modal --}}
<div id="bookingModal" class="modal-overlay">
    <div class="modal-box" style="max-width:600px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
            <h3><i class="fas fa-info-circle"></i> Booking Details</h3>
            <button onclick="closeBookingModal()" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button>
        </div>
        <div id="modalContent"></div>
    </div>
</div>

{{-- Confirm Modal --}}
<div id="confirmModal" class="modal-overlay">
    <div class="modal-box" style="max-width:400px;padding:0;overflow:hidden;">
        <div id="confirmHeader" style="padding:1.5rem;text-align:center;color:#fff;">
            <i id="confirmIcon" style="font-size:3rem;margin-bottom:.5rem;display:block;"></i>
            <h4 id="confirmTitle" style="margin:0;font-weight:700;font-size:1.25rem;"></h4>
        </div>
        <div style="padding:1.5rem;text-align:center;">
            <p id="confirmMessage" style="margin:0;color:#344767;font-size:1rem;line-height:1.6;"></p>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;border-top:1px solid #e9ecef;">
            <button id="confirmCancelBtn" onclick="closeConfirmModal(false)" class="btn" style="border-radius:0;border-right:1px solid #e9ecef;">Cancel</button>
            <button id="confirmOkBtn" onclick="closeConfirmModal(true)" class="btn btn-primary" style="border-radius:0;">Confirm</button>
        </div>
    </div>
</div>

<style>
.form-row-4 { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1rem; }
.form-label-sm { font-weight:600; color:#344767; margin-bottom:.5rem; display:block; font-size:.875rem; }

.rooming-table { width:100%; border-collapse:separate; border-spacing:0; min-width:1200px; }
.rooming-table thead th { background:#f8f9fa; padding:.75rem .5rem; border-bottom:2px solid #dee2e6; font-weight:700; color:#344767; text-align:center; min-width:110px; font-size:.75rem; }
.rooming-table .room-col { position:sticky; left:0; background:#f8f9fa; z-index:10; min-width:150px; padding:1rem; border-right:2px solid #dee2e6; }
.rooming-table tbody .room-col { background:#fff; }
.rooming-table .date-col { text-align:center; }
.rooming-table .date-col.today { background:#fff3cd; border-left:3px solid #ffc107; border-right:3px solid #ffc107; }
.rooming-table .date-col.weekend { background:#f1f3f5; }
.date-day { color:#67748e; font-weight:600; }
.date-num { font-weight:700; color:#344767; font-size:.9rem; }
.today-badge { font-size:.65rem; color:#856404; font-weight:700; margin-top:.25rem; }

.room-info { display:flex; align-items:center; gap:.75rem; }
.room-badge { width:40px; height:40px; background:#2d7a4f; border-radius:.5rem; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; flex-shrink:0; }
.room-info strong { color:#344767; font-size:.95rem; }
.room-type { font-size:.75rem; color:#67748e; }

.booking-cell { padding:0; border-right:1px solid #f0f2f5; position:relative; height:85px; }
.booking-cell.today { background:#fffbf0; }
.booking-block { padding:.6rem .5rem; height:100%; display:flex; flex-direction:column; justify-content:space-between; font-size:.7rem; cursor:pointer; transition:all .3s; position:relative; color:#fff; }
.booking-block:hover { transform:scale(1.08); z-index:100; box-shadow:0 12px 24px rgba(0,0,0,.3); }
.booking-block.status-pending { background:#e8a020; }
.booking-block.status-confirmed { background:#2d7a4f; }
.booking-block.status-checked_in { background:#1e5a37; }
.booking-block.status-checked_out {
    background: repeating-linear-gradient(
        45deg,
        #5a6c57,
        #5a6c57 8px,
        #4a5c47 8px,
        #4a5c47 16px
    );
    opacity: .75;
}
.booking-block.status-cancelled { background:#c0392b; }
.booking-block.check-in { border-left:5px solid #fff; box-shadow:-3px 0 10px rgba(0,0,0,.15); }
.booking-block.check-out { border-right:5px solid #fff; box-shadow:3px 0 10px rgba(0,0,0,.15); }

.booking-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:.3rem; }
.booking-badge { background:rgba(255,255,255,.25); padding:.2rem .5rem; border-radius:.3rem; font-size:.65rem; font-weight:700; display:flex; align-items:center; gap:.3rem; }
.booking-id { background:rgba(255,255,255,.3); padding:.15rem .4rem; border-radius:.25rem; font-size:.65rem; font-weight:700; }
.booking-guest { display:flex; align-items:center; gap:.3rem; margin-bottom:.2rem; }
.booking-guest strong { font-size:.85rem; line-height:1.2; font-weight:700; text-shadow:0 1px 2px rgba(0,0,0,.2); }
.booking-rate { font-size:.7rem; opacity:.9; display:flex; align-items:center; gap:.25rem; }
.booking-footer { display:flex; justify-content:space-between; align-items:center; margin-top:.3rem; }
.service-count { background:rgba(255,255,255,.3); padding:.25rem .5rem; border-radius:.3rem; font-size:.7rem; font-weight:600; display:flex; align-items:center; gap:.25rem; }
.click-hint { font-size:.65rem; opacity:.85; background:rgba(0,0,0,.15); padding:.2rem .4rem; border-radius:.25rem; }

.empty-cell { background:#f8f9fa; height:100%; display:flex; align-items:center; justify-content:center; color:#dee2e6; transition:all .2s; }
.empty-cell:hover { background:#e3e6ea; }
.empty-cell:hover i { color:#adb5bd; }
.empty-cell i { font-size:1.5rem; transition:all .2s; }
.available-cell { cursor:pointer; }
.available-cell:hover { background:#e8f5ee !important; }
.available-cell:hover i { color:#2d7a4f !important; font-size:1.8rem; }

.legend-grid { display:flex; gap:2rem; flex-wrap:wrap; }
.legend-item { display:flex; align-items:center; gap:.5rem; }
.legend-color { width:32px; height:20px; border-radius:.25rem; }
.legend-item span { font-size:.875rem; color:#344767; font-weight:600; }
.detail-label { color:#67748e; font-size:.75rem; text-transform:uppercase; font-weight:700; margin-bottom:.3rem; }
.detail-value { color:#344767; font-size:.9rem; font-weight:600; }
</style>

<script>
// ── Helpers ────────────────────────────────────────────────────────
function navigateDate(action) {
    const startDate = document.getElementById('startDate');
    const days      = parseInt(document.getElementById('daysSelect').value);
    const current   = new Date(startDate.value + 'T00:00:00');

    if (action === 'today') {
        startDate.value = new Date().toISOString().split('T')[0];
    } else if (action === 'prev') {
        current.setDate(current.getDate() - days);
        startDate.value = current.toISOString().split('T')[0];
    } else if (action === 'next') {
        current.setDate(current.getDate() + days);
        startDate.value = current.toISOString().split('T')[0];
    } else if (action === 'week') {
        const now = new Date();
        now.setDate(now.getDate() - now.getDay() + 1);
        startDate.value = now.toISOString().split('T')[0];
        document.getElementById('daysSelect').value = '7';
    } else if (action === 'month') {
        const now = new Date();
        startDate.value = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().split('T')[0];
        document.getElementById('daysSelect').value = '30';
    }
    document.getElementById('filterForm').submit();
}

function fmtDate(iso) {
    if (!iso) return '—';
    // Handle both 'Y-m-d' and 'Y-m-d H:i:s' formats
    const datePart = String(iso).split(' ')[0].split('T')[0];
    return new Date(datePart + 'T00:00:00').toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function fmtPeso(val) {
    return '&#8369;' + parseFloat(val || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// ── Config from PHP ────────────────────────────────────────────────
const IS_ADMIN        = {{ $isAdmin ? 'true' : 'false' }};
const IS_SYSTEM_ADMIN = {{ auth()->guard('web')->user()?->isSystemAdmin() ? 'true' : 'false' }};
const CSRF_TOKEN      = '{{ csrf_token() }}';
// Unassigned confirmed bookings — used when clicking empty cells
const UNASSIGNED = {!! $unassignedBookings->map(fn($b) => [
    'id'        => $b->id,
    'guest'     => $b->guest_name,
    'room_type' => $b->room_type,
    'check_in'  => $b->check_in->format('Y-m-d'),
    'check_out' => $b->check_out->format('Y-m-d'),
])->values()->toJson() !!};

// ── Booking Modal ──────────────────────────────────────────────────
function showBookingDetails(bookingId) {
    const modal   = document.getElementById('bookingModal');
    const content = document.getElementById('modalContent');

    content.innerHTML = '<div style="text-align:center;padding:2rem;color:#67748e;"><i class="fas fa-spinner fa-spin fa-2x"></i><p style="margin-top:1rem;">Loading...</p></div>';
    modal.classList.add('active');

    fetch('/rooming-chart/' + bookingId + '/details', {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(r) {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
    })
    .then(function(b) {
        var statusColors = { pending:'#e8a020', confirmed:'#2d7a4f', checked_in:'#1e5a37', checked_out:'#5a6c57', cancelled:'#c0392b' };
        var payColors    = { paid:'#43a047', partial:'#ffa726', unpaid:'#dc3545' };
        var sc = statusColors[b.status] || '#78909c';
        var pc = b.bill ? (payColors[b.bill.payment_status] || '#78909c') : null;

        // Action buttons — only for non-admin
        var actionBtns = '';
        if (!IS_ADMIN) {
            if (b.status === 'pending') {
                actionBtns += '<button onclick="quickAction(' + b.id + ',\'confirm-booking\')" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);color:#fff;"><i class="fas fa-check"></i> Confirm</button>';
                actionBtns += '<button onclick="quickAction(' + b.id + ',\'cancel-booking\')" class="quick-action-btn" style="background:linear-gradient(135deg,#c0392b,#922b21);color:#fff;"><i class="fas fa-times"></i> Cancel</button>';
            }
            if (b.status === 'confirmed') {
                actionBtns += '<button onclick="quickAction(' + b.id + ',\'check-in\')" class="quick-action-btn" style="background:linear-gradient(135deg,#1e5a37,#144d2e);color:#fff;"><i class="fas fa-sign-in-alt"></i> Check In</button>';
                actionBtns += '<button onclick="quickAction(' + b.id + ',\'cancel-booking\')" class="quick-action-btn" style="background:linear-gradient(135deg,#c0392b,#922b21);color:#fff;"><i class="fas fa-times"></i> Cancel</button>';
            }
            if (b.status === 'checked_in') {
                actionBtns += '<button onclick="quickAction(' + b.id + ',\'check-out\')" class="quick-action-btn" style="background:linear-gradient(135deg,#e8a020,#c47d0e);color:#fff;"><i class="fas fa-sign-out-alt"></i> Check Out</button>';
            }
        }

        // Service requests
        var serviceHtml = '';
        var srs = b.service_requests || [];
        if (srs.length > 0) {
            var srRows = srs.map(function(sr) {
                var srColor = sr.status === 'completed' ? '#43a047' : sr.status === 'in_progress' ? '#1e88e5' : '#ffa726';
                return '<div style="display:flex;justify-content:space-between;align-items:center;padding:.5rem 0;border-bottom:1px solid #f0f2f5;">'
                    + '<span style="font-size:.8rem;color:#344767;">' + (sr.service_name || sr.description || 'Service') + '</span>'
                    + '<span class="badge-modern" style="background:' + srColor + ';color:#fff;font-size:.65rem;">' + sr.status + '</span>'
                    + '</div>';
            }).join('');
            serviceHtml = '<div style="margin-bottom:1.25rem;">'
                + '<div class="detail-label" style="margin-bottom:.5rem;"><i class="fas fa-concierge-bell"></i> Service Requests (' + srs.length + ')</div>'
                + srRows + '</div>';
        }

        var billHtml = '';
        if (b.bill) {
            var balance = Math.max(0, parseFloat(b.bill.total_amount) - parseFloat(b.bill.paid_amount || 0));
            var payBg = b.bill.payment_status === 'paid' ? '#f0fdf4' : b.bill.payment_status === 'partial' ? '#fffbf0' : '#fff5f5';
            var payBorder = b.bill.payment_status === 'paid' ? '#c8e6d4' : b.bill.payment_status === 'partial' ? '#ffe082' : '#ffcdd2';
            billHtml = '<div style="background:' + payBg + ';border:1.5px solid ' + payBorder + ';border-radius:.75rem;padding:1rem;margin-bottom:1.25rem;">'
                + '<div style="font-size:.68rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:.75rem;">Bill Summary</div>'
                + '<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:.75rem;text-align:center;">'
                + '<div><div style="font-size:.68rem;color:#94a3b8;text-transform:uppercase;margin-bottom:.2rem;">Total</div><div style="font-weight:800;color:#1e293b;font-size:.95rem;">₱' + parseFloat(b.bill.total_amount).toLocaleString('en-PH',{minimumFractionDigits:2}) + '</div></div>'
                + '<div><div style="font-size:.68rem;color:#94a3b8;text-transform:uppercase;margin-bottom:.2rem;">Paid</div><div style="font-weight:800;color:#2d7a4f;font-size:.95rem;">₱' + parseFloat(b.bill.paid_amount||0).toLocaleString('en-PH',{minimumFractionDigits:2}) + '</div></div>'
                + '<div><div style="font-size:.68rem;color:#94a3b8;text-transform:uppercase;margin-bottom:.2rem;">Status</div><span style="background:' + pc + ';color:#fff;padding:3px 10px;border-radius:20px;font-size:.65rem;font-weight:700;text-transform:uppercase;">' + b.bill.payment_status + '</span></div>'
                + '</div>'
                + (balance > 0 ? '<div style="margin-top:.75rem;padding-top:.75rem;border-top:1px solid ' + payBorder + ';display:flex;justify-content:space-between;font-size:.8rem;"><span style="color:#64748b;">Balance Due</span><strong style="color:#dc2626;">₱' + balance.toLocaleString('en-PH',{minimumFractionDigits:2}) + '</strong></div>' : '')
                + '</div>';
        }

        // Notes
        var notesHtml = b.notes
            ? '<div style="margin-bottom:1.25rem;"><div class="detail-label">Notes</div><p style="color:#344767;font-size:.875rem;margin:.35rem 0 0;">' + b.notes + '</p></div>'
            : '';

        // Footer links
        var footerLinks = '';
        if (IS_ADMIN || IS_SYSTEM_ADMIN) {
            footerLinks += '<a href="/bookings/' + b.id + '/edit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);color:#fff;"><i class="fas fa-edit"></i> Edit Booking</a>';
        }
        if (b.bill) {
            footerLinks += '<a href="/bills/' + b.bill.id + '" class="quick-action-btn" style="background:linear-gradient(195deg,#49a3f1,#1A73E8);color:#fff;"><i class="fas fa-file-invoice"></i> View Bill</a>';
        }
        // Extend stay — available for active bookings
        if (!IS_ADMIN && ['pending','confirmed','checked_in'].includes(b.status)) {
            footerLinks += '<button type="button" onclick="showExtendStay(' + b.id + ')" class="quick-action-btn" style="background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;"><i class="fas fa-plus"></i> Extend Stay</button>';
        }

        content.innerHTML =
            // Header strip
            '<div style="background:linear-gradient(135deg,' + sc + ',' + sc + 'cc);border-radius:.75rem;padding:1.25rem;margin-bottom:1.25rem;color:#fff;">'
            + '<div style="display:flex;justify-content:space-between;align-items:flex-start;">'
            + '<div>'
            + '<div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;opacity:.8;margin-bottom:.3rem;">Booking #' + String(b.id).padStart(6,'0') + '</div>'
            + '<div style="font-size:1.2rem;font-weight:800;">' + b.guest_name + '</div>'
            + (b.guest ? '<div style="font-size:.78rem;opacity:.8;margin-top:.2rem;">' + (b.guest.email || '') + '</div>' : '')
            + '</div>'
            + '<span style="background:rgba(255,255,255,.25);padding:.3rem .9rem;border-radius:20px;font-size:.72rem;font-weight:700;text-transform:uppercase;">' + b.status.replace(/_/g,' ') + '</span>'
            + '</div>'
            + '</div>'
            // Details grid
            + '<div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:1.25rem;">'
            + '<div style="background:#f8fafc;border-radius:.5rem;padding:.75rem;"><div style="font-size:.68rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:.2rem;">Room</div><div style="font-weight:700;color:#1e293b;">' + (b.room_number || '—') + ' <span style="font-size:.75rem;color:#64748b;font-weight:400;">' + (b.room_type || '') + '</span></div></div>'
            + '<div style="background:#f8fafc;border-radius:.5rem;padding:.75rem;"><div style="font-size:.68rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:.2rem;">Rate / Night</div><div style="font-weight:700;color:#1e293b;">' + fmtPeso(b.room_rate) + '</div></div>'
            + '<div style="background:#f8fafc;border-radius:.5rem;padding:.75rem;"><div style="font-size:.68rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:.2rem;">Check-in</div><div style="font-weight:700;color:#1e293b;">' + fmtDate(b.check_in) + '</div></div>'
            + '<div style="background:#f8fafc;border-radius:.5rem;padding:.75rem;"><div style="font-size:.68rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:.2rem;">Check-out</div><div style="font-weight:700;color:#1e293b;">' + fmtDate(b.check_out) + '</div></div>'
            + '</div>'
            + billHtml
            + serviceHtml
            + notesHtml
            + (actionBtns ? '<div style="display:flex;gap:.5rem;flex-wrap:wrap;padding:.875rem;background:#f0fdf4;border-radius:.75rem;margin-bottom:1rem;border:1px solid #c8e6d4;">' + actionBtns + '</div>' : '')
            + (footerLinks ? '<div style="display:flex;gap:.75rem;flex-wrap:wrap;padding-top:1rem;border-top:1px solid #f1f5f9;">' + footerLinks + '</div>' : '');
    })
    .catch(function(err) {
        content.innerHTML = '<p style="color:#dc3545;text-align:center;padding:2rem;"><i class="fas fa-exclamation-triangle"></i> Error loading booking details (' + err.message + ').</p>';
    });
}

function closeBookingModal() {
    document.getElementById('bookingModal').classList.remove('active');
}

// Close modal on overlay click
document.getElementById('bookingModal').addEventListener('click', function(e) {
    if (e.target === this) closeBookingModal();
});

// ── Extend Stay ────────────────────────────────────────────────────
function showExtendStay(bookingId) {
    var existing = document.getElementById('extendStayPanel');
    if (existing) existing.remove();

    var panel = document.createElement('div');
    panel.id = 'extendStayPanel';
    panel.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:10001;display:flex;align-items:center;justify-content:center;';
    panel.innerHTML =
        '<div style="background:#fff;border-radius:14px;padding:28px;max-width:360px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,.25);">'
        + '<div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;">'
        + '<div style="width:38px;height:38px;background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:9px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;flex-shrink:0;"><i class="fas fa-plus"></i></div>'
        + '<div><h5 style="margin:0;font-size:15px;font-weight:700;color:#344767;">Extend Stay</h5><p style="margin:0;font-size:12px;color:#8392ab;">Add extra nights to this booking</p></div>'
        + '</div>'
        + '<div style="margin-bottom:16px;">'
        + '<label style="font-size:11px;font-weight:700;color:#8392ab;text-transform:uppercase;letter-spacing:.6px;display:block;margin-bottom:8px;">Extra Nights</label>'
        + '<div style="display:flex;align-items:center;gap:10px;">'
        + '<button type="button" onclick="changeExtendNights(-1)" style="width:36px;height:36px;border-radius:50%;border:2px solid #e9ecef;background:#fff;font-size:18px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#344767;">−</button>'
        + '<span id="extendNightsVal" style="font-size:22px;font-weight:800;color:#344767;min-width:40px;text-align:center;">1</span>'
        + '<button type="button" onclick="changeExtendNights(1)" style="width:36px;height:36px;border-radius:50%;border:2px solid #2d7a4f;background:#2d7a4f;font-size:18px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#fff;">+</button>'
        + '</div>'
        + '</div>'
        + '<div id="extendError" style="display:none;background:#fff0f0;color:#c0392b;border-radius:7px;padding:8px 12px;font-size:12px;margin-bottom:12px;"></div>'
        + '<div style="display:flex;gap:8px;justify-content:flex-end;">'
        + '<button type="button" onclick="document.getElementById(\'extendStayPanel\').remove()" style="padding:9px 18px;border:2px solid #e9ecef;background:#fff;border-radius:8px;font-size:13px;font-weight:600;color:#67748e;cursor:pointer;">Cancel</button>'
        + '<button type="button" id="extendConfirmBtn" onclick="confirmExtendStay(' + bookingId + ')" style="padding:9px 18px;background:linear-gradient(135deg,#f59e0b,#d97706);border:none;border-radius:8px;font-size:13px;font-weight:700;color:#fff;cursor:pointer;"><i class="fas fa-check"></i> Confirm Extension</button>'
        + '</div>'
        + '</div>';

    document.body.appendChild(panel);
    panel.addEventListener('click', function(e){ if(e.target===this) this.remove(); });
}

var _extendNights = 1;
function changeExtendNights(delta) {
    _extendNights = Math.max(1, _extendNights + delta);
    var el = document.getElementById('extendNightsVal');
    if (el) el.textContent = _extendNights;
}

function confirmExtendStay(bookingId) {
    var btn = document.getElementById('extendConfirmBtn');
    var errEl = document.getElementById('extendError');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Extending...';
    errEl.style.display = 'none';

    fetch('/rooming-chart/' + bookingId + '/extend', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
        body: JSON.stringify({ extra_nights: _extendNights })
    })
    .then(function(r){ return r.json(); })
    .then(function(data){
        if (data.success) {
            document.getElementById('extendStayPanel').remove();
            closeBookingModal();
            window.location.reload();
        } else {
            errEl.textContent = data.message || 'Failed to extend stay.';
            errEl.style.display = 'block';
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check"></i> Confirm Extension';
        }
    })
    .catch(function(){
        errEl.textContent = 'Network error. Please try again.';
        errEl.style.display = 'block';
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check"></i> Confirm Extension';
    });
}

// ── Assign Room ────────────────────────────────────────────────────
function assignRoom(bookingId) {
    var sel = document.getElementById('roomPick_' + bookingId);
    if (!sel || !sel.value) {
        alert('Please select a room first.');
        return;
    }
    var roomNumber = sel.value;
    var btn = sel.nextElementSibling;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    fetch('/rooming-chart/' + bookingId + '/assign-room', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
        body: JSON.stringify({ room_number: roomNumber })
    })
    .then(function(r){ return r.json(); })
    .then(function(data){
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.message || 'Failed to assign room.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-map-marker-alt"></i> Assign';
        }
    })
    .catch(function(){
        alert('Network error. Please try again.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-map-marker-alt"></i> Assign';
    });
}
function quickAction(bookingId, action) {
    var labels = {
        'check-in':        { title: 'Check In Guest',    msg: 'Confirm check-in for this booking?',           type: 'success', icon: 'fa-sign-in-alt' },
        'check-out':       { title: 'Check Out Guest',   msg: 'Confirm check-out for this booking?',          type: 'warning', icon: 'fa-sign-out-alt' },
        'confirm-booking': { title: 'Confirm Booking',   msg: 'Confirm this booking?',                        type: 'info',    icon: 'fa-check-circle' },
        'cancel-booking':  { title: 'Cancel Booking',    msg: 'Are you sure you want to cancel this booking?',type: 'danger',  icon: 'fa-times-circle' },
    };
    var cfg = labels[action];
    if (!cfg) return;

    showConfirm(cfg.title, cfg.msg, cfg.type).then(function(confirmed) {
        if (!confirmed) return;

        var url = action === 'confirm-booking' ? '/rooming-chart/' + bookingId + '/confirm'
                : action === 'cancel-booking'  ? '/rooming-chart/' + bookingId + '/cancel'
                : '/rooming-chart/' + bookingId + '/' + action;

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN':   CSRF_TOKEN,
                'Accept':         'application/json',
                'Content-Type':   'application/json'
            }
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                closeBookingModal();
                window.location.reload();
            } else {
                alert(data.message || 'Action failed. Please try again.');
            }
        })
        .catch(function() { alert('Network error. Please try again.'); });
    });
}

// ── Confirm Modal ──────────────────────────────────────────────────
function showConfirm(title, message, type) {
    type = type || 'warning';
    return new Promise(function(resolve) {
        var colors = { success:'#43a047', warning:'#ffa726', danger:'#dc3545', info:'#1e88e5' };
        var icons  = { success:'fa-check-circle', warning:'fa-exclamation-triangle', danger:'fa-times-circle', info:'fa-info-circle' };

        document.getElementById('confirmHeader').style.background = colors[type] || colors.warning;
        document.getElementById('confirmIcon').className          = 'fas ' + (icons[type] || icons.warning);
        document.getElementById('confirmTitle').textContent       = title;
        document.getElementById('confirmMessage').textContent     = message;
        document.getElementById('confirmOkBtn').style.color       = colors[type] || colors.warning;

        document.getElementById('confirmModal').classList.add('active');
        window._confirmResolve = resolve;
    });
}

function closeConfirmModal(result) {
    document.getElementById('confirmModal').classList.remove('active');
    if (typeof window._confirmResolve === 'function') {
        window._confirmResolve(result);
        window._confirmResolve = null;
    }
}
</script>
{{-- Quick Booking Modal --}}
@if(!$isAdmin)
<div id="quickBookModal" class="modal-overlay">
    <div class="modal-box" style="max-width:520px;padding:0;overflow:hidden;">
        <div style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);padding:1.25rem 1.5rem;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <h4 style="color:#fff;margin:0;font-size:1rem;font-weight:700;"><i class="fas fa-plus-circle"></i> New Booking</h4>
                <p id="qbSubtitle" style="color:rgba(255,255,255,.75);margin:2px 0 0;font-size:.8rem;"></p>
            </div>
            <button onclick="closeQuickBook()" style="background:rgba(255,255,255,.15);border:none;color:#fff;width:28px;height:28px;border-radius:7px;cursor:pointer;font-size:.85rem;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('bookings.store') }}" id="quickBookForm" style="padding:1.5rem;">
            @csrf
            <input type="hidden" name="room_number" id="qbRoom">
            <input type="hidden" name="room_rate"   id="qbRate">

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
                <div>
                    <label style="font-size:.75rem;font-weight:700;color:#67748e;text-transform:uppercase;display:block;margin-bottom:.4rem;">Check-in Date</label>
                    <input type="date" name="check_in" id="qbCheckIn" class="form-control" required>
                </div>
                <div>
                    <label style="font-size:.75rem;font-weight:700;color:#67748e;text-transform:uppercase;display:block;margin-bottom:.4rem;">Check-out Date</label>
                    <input type="date" name="check_out" id="qbCheckOut" class="form-control" required>
                </div>
            </div>

            <div style="margin-bottom:1rem;">
                <label style="font-size:.75rem;font-weight:700;color:#67748e;text-transform:uppercase;display:block;margin-bottom:.4rem;">Guest Name <span style="color:#e53e3e;">*</span></label>
                <input type="text" name="guest_name" id="qbGuestName" class="form-control" placeholder="Full name" required>
            </div>

            <div style="margin-bottom:1rem;">
                <label style="font-size:.75rem;font-weight:700;color:#67748e;text-transform:uppercase;display:block;margin-bottom:.4rem;">Link to Guest Account <span style="font-weight:400;color:#aaa;">(optional)</span></label>
                <select name="guest_id" id="qbGuestId" class="form-control" onchange="qbFillGuest(this)">
                    <option value="">— Select existing guest —</option>
                    @foreach(\App\Models\Guest::orderBy('first_name')->get() as $g)
                    <option value="{{ $g->id }}" data-name="{{ $g->first_name }} {{ $g->last_name }}">
                        {{ $g->first_name }} {{ $g->last_name }} — {{ $g->email }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:1rem;">
                <label style="font-size:.75rem;font-weight:700;color:#67748e;text-transform:uppercase;display:block;margin-bottom:.4rem;">Notes <span style="font-weight:400;color:#aaa;">(optional)</span></label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Special requests, notes..."></textarea>
            </div>

            {{-- Cost preview --}}
            <div id="qbCostPreview" style="background:#f0f9f4;border:1.5px solid #c8e6d4;border-radius:8px;padding:.875rem 1rem;margin-bottom:1.25rem;font-size:.85rem;display:none;">
                <div style="display:flex;justify-content:space-between;color:#555;margin-bottom:.3rem;">
                    <span id="qbNightsLabel">Nights</span>
                    <span id="qbRateLabel"></span>
                </div>
                <div style="display:flex;justify-content:space-between;font-weight:700;color:#1a5c38;font-size:1rem;">
                    <span>Estimated Total</span>
                    <span id="qbTotal"></span>
                </div>
            </div>

            <div style="display:flex;gap:.75rem;">
                <button type="submit" class="quick-action-btn" style="flex:1;background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;justify-content:center;">
                    <i class="fas fa-calendar-plus"></i> Create Booking
                </button>
                <button type="button" onclick="closeQuickBook()" class="quick-action-btn" style="background:#f0f2f5;color:#555;">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
function openQuickBook(room, type, rate, checkInDate) {
    // Check if any unassigned confirmed bookings match this room type and date
    var matches = UNASSIGNED.filter(function(b){
        return b.room_type && type &&
               b.room_type.toLowerCase() === type.toLowerCase() &&
               b.check_in <= checkInDate && b.check_out > checkInDate;
    });

    if (matches.length > 0) {
        // Show assign-or-new choice panel
        showAssignOrNew(room, type, rate, checkInDate, matches);
        return;
    }

    // No unassigned match — open normal quick-book modal
    openQuickBookModal(room, type, rate, checkInDate);
}

function showAssignOrNew(room, type, rate, checkInDate, matches) {
    var existing = document.getElementById('assignOrNewPanel');
    if (existing) existing.remove();

    var rows = matches.map(function(b){
        return '<div style="display:flex;align-items:center;justify-content:space-between;padding:8px 12px;background:#f0f9f4;border:1.5px solid #c8e6d4;border-radius:8px;margin-bottom:6px;">'
            + '<div><div style="font-size:13px;font-weight:700;color:#344767;">'+b.guest+'</div>'
            + '<div style="font-size:11px;color:#8392ab;">Booking #'+b.id+' &middot; '+b.check_in+' &rarr; '+b.check_out+'</div></div>'
            + '<button type="button" onclick="quickAssignRoom('+b.id+',\''+room+'\')" '
            + 'style="padding:5px 14px;background:linear-gradient(135deg,#2d7a4f,#1e5a37);color:#fff;border:none;border-radius:7px;font-size:12px;font-weight:700;cursor:pointer;">'
            + '<i class="fas fa-map-marker-alt"></i> Assign Here</button>'
            + '</div>';
    }).join('');

    var panel = document.createElement('div');
    panel.id = 'assignOrNewPanel';
    panel.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:10001;display:flex;align-items:center;justify-content:center;';
    panel.innerHTML =
        '<div style="background:#fff;border-radius:14px;padding:24px;max-width:420px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,.25);">'
        + '<div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">'
        + '<div style="width:36px;height:36px;background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:15px;flex-shrink:0;"><i class="fas fa-inbox"></i></div>'
        + '<div><h5 style="margin:0;font-size:14px;font-weight:700;color:#344767;">Assign Confirmed Booking</h5>'
        + '<p style="margin:0;font-size:11px;color:#8392ab;">Room '+room+' &middot; '+type+'</p></div>'
        + '</div>'
        + '<p style="font-size:12px;color:#67748e;margin-bottom:12px;">These confirmed bookings match this room type and date. Assign one to Room '+room+', or create a new booking.</p>'
        + rows
        + '<div style="display:flex;gap:8px;margin-top:14px;padding-top:14px;border-top:1px solid #f0f2f5;">'
        + '<button type="button" onclick="document.getElementById(\'assignOrNewPanel\').remove()" style="flex:1;padding:9px;border:2px solid #e9ecef;background:#fff;border-radius:8px;font-size:12px;font-weight:600;color:#67748e;cursor:pointer;">Cancel</button>'
        + '<button type="button" onclick="document.getElementById(\'assignOrNewPanel\').remove();openQuickBookModal(\''+room+'\',\''+type+'\','+rate+',\''+checkInDate+'\')" style="flex:1;padding:9px;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;border:none;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;"><i class="fas fa-plus"></i> New Booking</button>'
        + '</div>'
        + '</div>';

    document.body.appendChild(panel);
    panel.addEventListener('click', function(e){ if(e.target===this) this.remove(); });
}

function quickAssignRoom(bookingId, roomNumber) {
    var panel = document.getElementById('assignOrNewPanel');
    if (panel) panel.remove();

    fetch('/rooming-chart/' + bookingId + '/assign-room', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
        body: JSON.stringify({ room_number: roomNumber })
    })
    .then(function(r){ return r.json(); })
    .then(function(data){
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.message || 'Failed to assign room.');
        }
    })
    .catch(function(){ alert('Network error. Please try again.'); });
}

function openQuickBookModal(room, type, rate, checkInDate) {
    // Show modal first
    document.getElementById('quickBookModal').classList.add('active');

    var isFH = type.toLowerCase().indexOf('function') !== -1;

    // Populate after browser renders the modal
    setTimeout(function() {
        document.getElementById('qbRoom').value      = room;
        document.getElementById('qbRate').value      = rate;
        document.getElementById('qbGuestName').value = '';
        document.getElementById('qbGuestId').value   = '';
        document.getElementById('qbCostPreview').style.display = 'none';

        // Set check-in from the clicked column date
        var ci = document.getElementById('qbCheckIn');
        ci.value = checkInDate;
        ci.min   = checkInDate;

        var co = document.getElementById('qbCheckOut');

        if (isFH) {
            // Function Hall: single day only — lock check-out to same date
            co.value    = checkInDate;
            co.min      = checkInDate;
            co.max      = checkInDate;
            co.readOnly = true;
            co.style.opacity     = '0.5';
            co.style.cursor      = 'not-allowed';
            co.closest('div').querySelector('label').textContent = 'Event Date (same day)';
        } else {
            // Regular room: default check-out = next day
            var d = new Date(checkInDate + 'T00:00:00');
            d.setDate(d.getDate() + 1);
            var nextDay = d.toISOString().split('T')[0];
            co.value    = nextDay;
            co.min      = nextDay;
            co.max      = '';
            co.readOnly = false;
            co.style.opacity  = '';
            co.style.cursor   = '';
            co.closest('div').querySelector('label').textContent = 'Check-out Date';
        }

        document.getElementById('qbSubtitle').textContent =
            'Room ' + room + ' · ' + type + ' · ₱' + parseFloat(rate || 0).toLocaleString('en-PH', {minimumFractionDigits:2}) + (isFH ? '/event' : '/night');

        updateQbCost();

        // Focus guest name for quick entry
        document.getElementById('qbGuestName').focus();
    }, 50);
}

function closeQuickBook() {
    document.getElementById('quickBookModal').classList.remove('active');
}

function qbFillGuest(sel) {
    var opt = sel.options[sel.selectedIndex];
    if (opt && opt.value) {
        document.getElementById('qbGuestName').value = opt.getAttribute('data-name') || '';
    }
}

function updateQbCost() {
    var ci   = document.getElementById('qbCheckIn').value;
    var co   = document.getElementById('qbCheckOut').value;
    var rate = parseFloat(document.getElementById('qbRate').value) || 0;
    if (!ci || !co || !rate) return;
    var nights = Math.max(1, Math.round((new Date(co) - new Date(ci)) / 86400000));
    var isSameDay = ci === co;
    var total = (isSameDay ? 1 : nights) * rate;
    var label = isSameDay
        ? '1 event day × ₱' + rate.toLocaleString('en-PH', {minimumFractionDigits:2})
        : nights + ' night' + (nights !== 1 ? 's' : '') + ' × ₱' + rate.toLocaleString('en-PH', {minimumFractionDigits:2});
    document.getElementById('qbNightsLabel').textContent = label;
    document.getElementById('qbTotal').textContent = '₱' + total.toLocaleString('en-PH', {minimumFractionDigits:2});
    document.getElementById('qbCostPreview').style.display = 'block';
}

document.getElementById('qbCheckIn') && document.getElementById('qbCheckIn').addEventListener('change', function() {
    var co = document.getElementById('qbCheckOut');
    if (co.readOnly) {
        // Function Hall — keep check-out locked to same date
        co.value = this.value;
        co.min   = this.value;
        co.max   = this.value;
    } else {
        var d = new Date(this.value + 'T00:00:00');
        d.setDate(d.getDate() + 1);
        var min = d.toISOString().split('T')[0];
        co.min = min;
        if (co.value < min) co.value = min;
    }
    updateQbCost();
});
document.getElementById('qbCheckOut') && document.getElementById('qbCheckOut').addEventListener('change', updateQbCost);

document.getElementById('quickBookModal') && document.getElementById('quickBookModal').addEventListener('click', function(e) {
    if (e.target === this) closeQuickBook();
});
</script>

@endsection
