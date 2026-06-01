@extends('layouts.app')
@section('title', 'Occupancy Report')
@section('page-title', 'Occupancy Report')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/reports.css') }}">
<style>
:root{--rpt-accent:#ffa726;--rpt-accent2:#fb8c00;--rpt-bg:#fffbf0;--rpt-border:#ffe0b2;}
.kpi-grid{grid-template-columns:repeat(4,1fr);}
.rpt-table thead th{background:linear-gradient(135deg,#ffa726,#fb8c00);}
.rpt-table tbody tr:hover{background:#fffbf0 !important;}
</style>
@endpush

@section('content')

@php
    $days        = count($dateRange);
    $highDays    = collect($dateRange)->filter(fn($d) => $d['occupancy_rate'] >= 80)->count();
    $medDays     = collect($dateRange)->filter(fn($d) => $d['occupancy_rate'] >= 50 && $d['occupancy_rate'] < 80)->count();
    $lowDays     = collect($dateRange)->filter(fn($d) => $d['occupancy_rate'] < 50)->count();
    $peakDay     = collect($dateRange)->sortByDesc('occupancy_rate')->first();
@endphp

<div class="print-header">
    <div class="print-header-left"><h1>Casa Rafael Hotel</h1><p>Booking &amp; Billing Management System</p></div>
    <div class="print-header-right">
        <strong>Occupancy Report</strong><br>
        Period: {{ $startDate->format('M d, Y') }} &mdash; {{ $endDate->format('M d, Y') }}<br>
        Generated: {{ now()->format('M d, Y h:i A') }}
    </div>
</div>

<div class="no-print" style="background:linear-gradient(135deg,#ffa726,#fb8c00);border-radius:1rem;padding:1.5rem 2rem;margin-bottom:1.25rem;color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <h4 style="margin:0;font-weight:800;"><i class="fas fa-bed"></i> Occupancy Report</h4>
        <p style="margin:.25rem 0 0;opacity:.85;font-size:.875rem;">{{ $startDate->format('F d, Y') }} &mdash; {{ $endDate->format('F d, Y') }}</p>
    </div>
    <div style="display:flex;gap:.75rem;">
        <a href="{{ route('reports.index') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
        <button onclick="window.print()" class="btn btn-light btn-sm"><i class="fas fa-print"></i> Print</button>
    </div>
</div>

<div class="filter-card no-print">
    <form method="GET" action="{{ route('reports.occupancy') }}">
        <div style="display:grid;grid-template-columns:1fr 1fr auto;gap:1rem;align-items:end;">
            <div><label class="filter-label">Start Date</label><input type="date" name="start_date" class="form-control" value="{{ $startDate->format('Y-m-d') }}"></div>
            <div><label class="filter-label">End Date</label><input type="date" name="end_date" class="form-control" value="{{ $endDate->format('Y-m-d') }}"></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
        </div>
    </form>
</div>

{{-- KPI cards --}}
<div class="kpi-grid" style="display:grid;gap:1rem;margin-bottom:1.25rem;">
    <div class="kpi-box">
        <div class="kpi-icon" style="background:linear-gradient(135deg,#344767,#1a2a45);"><i class="fas fa-door-open"></i></div>
        <div class="kpi-label">Total Rooms</div>
        <div class="kpi-val">{{ $totalRooms }}</div>
        <div style="font-size:.72rem;color:#8392ab;">Hotel capacity</div>
    </div>
    <div class="kpi-box">
        <div class="kpi-icon" style="background:linear-gradient(135deg,#ffa726,#fb8c00);"><i class="fas fa-chart-pie"></i></div>
        <div class="kpi-label">Avg Occupancy</div>
        <div class="kpi-val" style="color:{{ $avgOccupancy>=80?'#43a047':($avgOccupancy>=50?'#fb8c00':'#ea0606') }};">{{ number_format($avgOccupancy,1) }}%</div>
        <div style="font-size:.72rem;color:#8392ab;">Period average</div>
    </div>
    <div class="kpi-box">
        <div class="kpi-icon" style="background:linear-gradient(135deg,#43a047,#2d7a4f);"><i class="fas fa-star"></i></div>
        <div class="kpi-label">Peak Day</div>
        <div class="kpi-val" style="color:#43a047;font-size:1.1rem;">
            {{ $peakDay ? $peakDay['date']->format('M d') : '—' }}
        </div>
        <div style="font-size:.72rem;color:#8392ab;">
            {{ $peakDay ? number_format($peakDay['occupancy_rate'],1).'% occupied' : 'No data' }}
        </div>
    </div>
    <div class="kpi-box">
        <div class="kpi-icon" style="background:linear-gradient(135deg,#17c1e8,#007AFF);"><i class="fas fa-calendar-alt"></i></div>
        <div class="kpi-label">Days Analyzed</div>
        <div class="kpi-val">{{ $days }}</div>
        <div style="font-size:.72rem;color:#8392ab;">
            <span style="color:#43a047;">{{ $highDays }} high</span> &middot;
            <span style="color:#fb8c00;">{{ $medDays }} med</span> &middot;
            <span style="color:#ea0606;">{{ $lowDays }} low</span>
        </div>
    </div>
</div>

{{-- Chart --}}
<div class="rpt-card" style="margin-bottom:1.25rem;">
    <div class="section-hdr">
        <h6><i class="fas fa-chart-area" style="color:#ffa726;"></i> Daily Occupancy Trend</h6>
        <div style="display:flex;gap:1rem;font-size:.75rem;">
            <span><span style="color:#43a047;">&#9679;</span> High (80%+)</span>
            <span><span style="color:#fb8c00;">&#9679;</span> Medium (50–79%)</span>
            <span><span style="color:#ea0606;">&#9679;</span> Low (&lt;50%)</span>
        </div>
    </div>
    <div style="position:relative;height:220px;">
        <canvas id="chartOccupancy"></canvas>
    </div>
</div>

{{-- Occupancy distribution mini-cards --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.25rem;">
    @foreach([['High Occupancy','80%+','#43a047',$highDays],['Medium Occupancy','50–79%','#fb8c00',$medDays],['Low Occupancy','<50%','#ea0606',$lowDays]] as [$lbl,$range,$color,$count])
    @php $pct = $days > 0 ? round(($count/$days)*100) : 0; @endphp
    <div style="background:#fff;border:1.5px solid {{ $color }}30;border-radius:12px;padding:1rem 1.25rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem;">
            <span style="font-size:.75rem;font-weight:700;color:{{ $color }};text-transform:uppercase;">{{ $lbl }}</span>
            <span style="font-size:.7rem;color:#adb5bd;">{{ $range }}</span>
        </div>
        <div style="font-size:1.5rem;font-weight:800;color:{{ $color }};">{{ $count }} <span style="font-size:.8rem;font-weight:600;">days</span></div>
        <div style="background:#f0f2f5;border-radius:99px;height:6px;margin-top:.5rem;overflow:hidden;">
            <div style="width:{{ $pct }}%;height:100%;background:{{ $color }};border-radius:99px;"></div>
        </div>
        <div style="font-size:.7rem;color:#adb5bd;margin-top:.3rem;">{{ $pct }}% of period</div>
    </div>
    @endforeach
</div>

<div class="print-filter">
    <strong>Filter:</strong> {{ $startDate->format('M d, Y') }} &mdash; {{ $endDate->format('M d, Y') }}
    &middot; {{ $days }} days &middot; Avg: {{ number_format($avgOccupancy,1) }}%
</div>

{{-- Detail table --}}
<div class="rpt-card">
    <div class="section-hdr">
        <h6><i class="fas fa-list" style="color:#ffa726;"></i> Daily Occupancy Details ({{ $days }} days)</h6>
        <span style="font-size:.75rem;color:#8392ab;">Avg: {{ number_format($avgOccupancy,1) }}%</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="rpt-table">
            <thead>
                <tr>
                    <th>Date</th><th>Day</th>
                    <th style="text-align:center;">Occupied</th>
                    <th style="text-align:center;">Available</th>
                    <th style="text-align:center;">Rate</th>
                    <th>Visual</th>
                    <th style="text-align:center;">Level</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dateRange as $i => $data)
                @php
                    $rate  = $data['occupancy_rate'];
                    $color = $rate>=80?'#43a047':($rate>=50?'#fb8c00':'#ea0606');
                    $level = $rate>=80?'High':($rate>=50?'Medium':'Low');
                @endphp
                <tr style="background:{{ $i%2==0?'#fff':'#fafafa' }};">
                    <td style="font-weight:700;font-size:.85rem;">{{ $data['date']->format('M d, Y') }}</td>
                    <td style="color:#8392ab;font-size:.82rem;">{{ $data['date']->format('l') }}</td>
                    <td style="text-align:center;">
                        <span style="background:#E3F2FD;color:#1976D2;padding:.25rem .6rem;border-radius:.5rem;font-weight:700;font-size:.8rem;min-width:36px;display:inline-block;">{{ $data['occupied'] }}</span>
                    </td>
                    <td style="text-align:center;">
                        <span style="background:#E8F5E9;color:#2E7D32;padding:.25rem .6rem;border-radius:.5rem;font-weight:700;font-size:.8rem;min-width:36px;display:inline-block;">{{ $data['available'] }}</span>
                    </td>
                    <td style="text-align:center;">
                        <span style="background:{{ $color }}20;color:{{ $color }};border:1px solid {{ $color }}40;padding:.3rem .75rem;border-radius:99px;font-size:.78rem;font-weight:800;">{{ number_format($rate,1) }}%</span>
                    </td>
                    <td style="min-width:160px;">
                        <div class="occ-bar-bg">
                            <div class="occ-bar-fill" style="width:{{ $rate }}%;background:{{ $color }};">
                                @if($rate>15)<span style="color:#fff;font-size:.65rem;font-weight:700;">{{ number_format($rate,0) }}%</span>@endif
                            </div>
                        </div>
                    </td>
                    <td style="text-align:center;">
                        <span style="font-size:.7rem;font-weight:700;color:{{ $color }};">{{ $level }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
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
const occLabels = @json(collect($dateRange)->map(fn($d) => $d['date']->format('M d')));
const occRates  = @json(collect($dateRange)->pluck('occupancy_rate'));
const occColors = occRates.map(r => r >= 80 ? '#43a047' : r >= 50 ? '#fb8c00' : '#ea0606');
new Chart(document.getElementById('chartOccupancy'), {
    data: { labels: occLabels, datasets: [
        { type:'line', data:occRates, borderColor:'#ffa726', backgroundColor:'rgba(255,167,38,.1)', fill:true, tension:.4, pointRadius:2, yAxisID:'y' },
        { type:'bar',  data:occRates, backgroundColor:occColors.map(c=>c+'33'), borderColor:occColors, borderWidth:1.5, borderRadius:3, yAxisID:'y' }
    ]},
    options: { animation:false, responsive:true, maintainAspectRatio:false,
        plugins:{ legend:{ display:false } },
        scales:{ y:{ min:0, max:100, grid:{ color:'#f0f2f5' }, ticks:{ callback:v=>v+'%' } }, x:{ grid:{ display:false }, ticks:{ maxTicksLimit:15 } } } }
});
</script>
@endpush
