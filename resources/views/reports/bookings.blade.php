@extends('layouts.app')
@section('title', 'Bookings Report')
@section('page-title', 'Bookings Report')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/reports.css') }}">
<style>
:root{--rpt-accent:#2d7a4f;--rpt-accent2:#1a5c38;--rpt-bg:#f5fff9;--rpt-border:#c8e6c9;}
.kpi-grid{grid-template-columns:repeat(5,1fr);}
.rpt-table thead th{background:linear-gradient(135deg,#2d7a4f,#1a5c38);}
.rpt-table tbody tr:hover{background:#f0fff4 !important;}
</style>
@endpush

@section('content')

@php
    $total        = $stats['total'];
    $cancelRate   = $total > 0 ? round(($stats['cancelled'] / $total) * 100, 1) : 0;
    $completedRate= $total > 0 ? round(($stats['checked_out'] / $total) * 100, 1) : 0;
    $avgRate      = $bookings->avg('room_rate') ?? 0;
@endphp

<div class="print-header">
    <div class="print-header-left"><h1>Casa Rafael Hotel</h1><p>Booking &amp; Billing Management System</p></div>
    <div class="print-header-right">
        <strong>Bookings Report</strong><br>
        Period: {{ $startDate->format('M d, Y') }} &mdash; {{ $endDate->format('M d, Y') }}<br>
        Generated: {{ now()->format('M d, Y h:i A') }}
    </div>
</div>

<div class="no-print" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);border-radius:1rem;padding:1.5rem 2rem;margin-bottom:1.25rem;color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <h4 style="margin:0;font-weight:800;"><i class="fas fa-calendar-check"></i> Bookings Report</h4>
        <p style="margin:.25rem 0 0;opacity:.85;font-size:.875rem;">{{ $startDate->format('F d, Y') }} &mdash; {{ $endDate->format('F d, Y') }}</p>
    </div>
    <div style="display:flex;gap:.75rem;">
        <a href="{{ route('reports.index') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
        <button onclick="window.print()" class="btn btn-light btn-sm"><i class="fas fa-print"></i> Print</button>
    </div>
</div>

<div class="filter-card no-print">
    <form method="GET" action="{{ route('reports.bookings') }}">
        <div class="filter-grid">
            <div><label class="filter-label">Start Date</label><input type="date" name="start_date" class="form-control" value="{{ $startDate->format('Y-m-d') }}"></div>
            <div><label class="filter-label">End Date</label><input type="date" name="end_date" class="form-control" value="{{ $endDate->format('Y-m-d') }}"></div>
            <div><label class="filter-label">Shift</label>
                <select name="shift" class="form-control">
                    <option value="">All Shifts</option>
                    <option value="morning" {{ request('shift')=='morning'?'selected':'' }}>Morning (8AM–4PM)</option>
                    <option value="evening" {{ request('shift')=='evening'?'selected':'' }}>Evening (4PM–12MN)</option>
                    <option value="night" {{ request('shift')=='night'?'selected':'' }}>Night (12MN–8AM)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
        </div>
    </form>
</div>

{{-- KPI cards --}}
<div class="kpi-grid" style="display:grid;gap:1rem;margin-bottom:1.25rem;">
    @php $kpis=[
        ['Total',        $stats['total'],        '#344767','#1a2a45','calendar-alt',   'All bookings'],
        ['Confirmed',    $stats['confirmed'],     '#17c1e8','#007AFF','check-circle',   'Awaiting check-in'],
        ['Checked In',   $stats['checked_in'],    '#82d616','#2d7a4f','door-open',      'Currently staying'],
        ['Checked Out',  $stats['checked_out'],   '#ffa726','#fb8c00','door-closed',    'Completed stays'],
        ['Cancelled',    $stats['cancelled'],     '#ea0606','#c62828','times-circle',   'Cancelled bookings'],
    ]; @endphp
    @foreach($kpis as [$label,$val,$c1,$c2,$icon,$sub])
    <div class="kpi-box">
        <div class="kpi-icon" style="background:linear-gradient(135deg,{{ $c1 }},{{ $c2 }});"><i class="fas fa-{{ $icon }}"></i></div>
        <div class="kpi-label">{{ $label }}</div>
        <div class="kpi-val" style="color:{{ $c1 }};">{{ $val }}</div>
        <div style="font-size:.75rem;color:#8392ab;">{{ $sub }}</div>
    </div>
    @endforeach
</div>

{{-- Charts + insights --}}
<div class="two-col" style="margin-bottom:1.25rem;">
    <div class="rpt-card">
        <div class="section-hdr"><h6><i class="fas fa-chart-pie" style="color:#2d7a4f;"></i> Status Breakdown</h6></div>
        <div style="display:flex;align-items:center;gap:1.5rem;">
            <div style="flex:1;max-width:180px;"><canvas id="chartStatus" width="180" height="180"></canvas></div>
            <div style="flex:1;display:flex;flex-direction:column;gap:.6rem;">
                @php $sc=['confirmed'=>'#17c1e8','checked_in'=>'#82d616','checked_out'=>'#ffa726','cancelled'=>'#ea0606']; @endphp
                @foreach($sc as $s => $color)
                @php $pct = $total > 0 ? round(($stats[$s] / $total) * 100, 1) : 0; @endphp
                <div style="font-size:.8rem;">
                    <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.2rem;">
                        <div style="width:10px;height:10px;border-radius:50%;background:{{ $color }};flex-shrink:0;"></div>
                        <span>{{ ucfirst(str_replace('_',' ',$s)) }}</span>
                        <strong style="margin-left:auto;">{{ $stats[$s]??0 }}</strong>
                        <span style="color:#adb5bd;font-size:.72rem;">{{ $pct }}%</span>
                    </div>
                    <div style="background:#f0f2f5;border-radius:99px;height:5px;overflow:hidden;">
                        <div style="width:{{ $pct }}%;height:100%;background:{{ $color }};border-radius:99px;"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="rpt-card">
        <div class="section-hdr"><h6><i class="fas fa-chart-bar" style="color:#2d7a4f;"></i> Booking Counts</h6></div>
        <canvas id="chartBar" height="130"></canvas>
        <div style="display:flex;gap:1.5rem;margin-top:1rem;padding-top:.75rem;border-top:1px solid #f0f2f5;">
            <div style="text-align:center;flex:1;">
                <div style="font-size:1.1rem;font-weight:800;color:#2d7a4f;">{{ $completedRate }}%</div>
                <div style="font-size:.7rem;color:#8392ab;">Completion Rate</div>
            </div>
            <div style="text-align:center;flex:1;">
                <div style="font-size:1.1rem;font-weight:800;color:#ea0606;">{{ $cancelRate }}%</div>
                <div style="font-size:.7rem;color:#8392ab;">Cancellation Rate</div>
            </div>
            <div style="text-align:center;flex:1;">
                <div style="font-size:1.1rem;font-weight:800;color:#344767;">&#8369;{{ number_format($avgRate,0) }}</div>
                <div style="font-size:.7rem;color:#8392ab;">Avg Room Rate</div>
            </div>
        </div>
    </div>
</div>

<div class="print-filter">
    <strong>Filter:</strong> {{ $startDate->format('M d, Y') }} &mdash; {{ $endDate->format('M d, Y') }}
    @if(request('shift')) &middot; Shift: {{ ucfirst(request('shift')) }} @endif
    &middot; {{ $bookings->count() }} records
</div>

{{-- Detail table --}}
<div class="rpt-card">
    <div class="section-hdr">
        <h6><i class="fas fa-list" style="color:#2d7a4f;"></i> Booking Details ({{ $bookings->count() }} records)</h6>
        <span style="font-size:.75rem;color:#8392ab;">{{ $startDate->format('M d') }} &ndash; {{ $endDate->format('M d, Y') }}</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="rpt-table">
            <thead>
                <tr>
                    <th>ID</th><th>Guest Name</th><th>Room</th><th>Booked On</th>
                    <th>Check In</th><th>Check Out</th><th style="text-align:center;">Nights</th>
                    <th>Source</th><th>Status</th><th style="text-align:right;">Room Rate</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $i => $booking)
                @php
                    $sc=['confirmed'=>'#17c1e8','checked_in'=>'#82d616','checked_out'=>'#ffa726','cancelled'=>'#ea0606','pending'=>'#8392ab'];
                    $bc=$sc[$booking->status]??'#8392ab';
                    $nights = $booking->check_in->diffInDays($booking->check_out);
                    $srcColors=['walk_in'=>'#2d7a4f','ota'=>'#f59e0b','online'=>'#3b82f6'];
                @endphp
                <tr style="background:{{ $i%2==0?'#fff':'#fafafa' }};">
                    <td><strong style="color:#2d7a4f;">#{{ $booking->id }}</strong></td>
                    <td style="font-weight:600;font-size:.85rem;">{{ $booking->guest_name }}</td>
                    <td><span style="background:#E3F2FD;color:#1976D2;padding:.25rem .6rem;border-radius:.5rem;font-weight:700;font-size:.8rem;">{{ $booking->room_number }}</span></td>
                    <td>
                        <div style="font-weight:600;font-size:.8rem;">{{ $booking->created_at->format('M d, Y') }}</div>
                        <div style="color:#8392ab;font-size:.72rem;">{{ $booking->created_at->format('h:i A') }}</div>
                    </td>
                    <td style="color:#67748e;font-size:.82rem;">{{ $booking->check_in->format('M d, Y') }}</td>
                    <td style="color:#67748e;font-size:.82rem;">{{ $booking->check_out->format('M d, Y') }}</td>
                    <td style="text-align:center;">
                        <span style="background:#FFF3CD;color:#856404;padding:.2rem .6rem;border-radius:.5rem;font-weight:700;font-size:.8rem;">{{ $nights }}</span>
                    </td>
                    <td>
                        @if($booking->booking_source)
                        <span style="background:{{ ($srcColors[$booking->booking_source]??'#64748b') }}1a;color:{{ $srcColors[$booking->booking_source]??'#64748b' }};border:1px solid {{ ($srcColors[$booking->booking_source]??'#64748b') }}40;font-size:.68rem;font-weight:700;padding:2px 8px;border-radius:20px;">
                            {{ ucfirst(str_replace('_',' ',$booking->booking_source)) }}
                        </span>
                        @else <span style="color:#adb5bd;font-size:.75rem;">—</span> @endif
                    </td>
                    <td>
                        <span style="background:{{ $bc }}20;color:{{ $bc }};border:1px solid {{ $bc }}40;padding:.25rem .6rem;border-radius:99px;font-size:.68rem;font-weight:700;text-transform:uppercase;">
                            {{ str_replace('_',' ',$booking->status) }}
                        </span>
                    </td>
                    <td style="text-align:right;font-weight:700;">&#8369;{{ number_format($booking->room_rate,2) }}</td>
                </tr>
                @empty
                <tr><td colspan="10" style="text-align:center;padding:3rem;color:#8392ab;">No bookings found for the selected period</td></tr>
                @endforelse
            </tbody>
            @if($bookings->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="6" style="text-align:right;font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">Totals</td>
                    <td style="text-align:center;font-weight:700;">{{ $bookings->sum(fn($b) => $b->check_in->diffInDays($b->check_out)) }}</td>
                    <td colspan="2"></td>
                    <td style="text-align:right;font-weight:700;">&#8369;{{ number_format($bookings->sum('room_rate'),2) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

<div class="print-footer">
    <span>Casa Rafael Hotel &mdash; Confidential Report</span>
    <span>Printed: {{ now()->format('M d, Y h:i A') }}</span>
</div>
<div class="print-signature">
    <div class="sig-block"><div class="sig-line"></div><div class="sig-name">{{ auth()->user()->name ?? 'Authorized Personnel' }}</div><div class="sig-role">{{ ucfirst(str_replace('_',' ',auth()->user()->role??'')) }} &mdash; Printed by</div><div class="sig-date">Date: {{ now()->format('M d, Y') }}</div></div>
    <div class="sig-block"><div class="sig-line"></div><div class="sig-name">Verified / Noted by</div><div class="sig-role">Supervisor / Manager</div><div class="sig-date">Date: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></div>
    <div class="sig-block"><div class="sig-line"></div><div class="sig-name">Received by</div><div class="sig-role">Requesting Party</div><div class="sig-date">Date: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/reports.js') }}"></script>
<script>
document.body.classList.add('print-allowed');
const stats = @json($stats);
const ac = RPT.accent();
RPT.donut('chartStatus',
    ['Confirmed','Checked In','Checked Out','Cancelled'],
    [stats.confirmed, stats.checked_in, stats.checked_out, stats.cancelled],
    ['#17c1e8','#82d616','#ffa726','#ea0606'], '72%'
);
RPT.bar('chartBar',
    ['Confirmed','Checked In','Checked Out','Cancelled'],
    [stats.confirmed, stats.checked_in, stats.checked_out, stats.cancelled],
    ['#17c1e820','#82d61620','#ffa72620','#ea060620'],
    ['#17c1e8','#82d616','#ffa726','#ea0606']
);
</script>
@endpush
