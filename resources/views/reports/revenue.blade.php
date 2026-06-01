@extends('layouts.app')
@section('title', 'Revenue Report')
@section('page-title', 'Revenue Report')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/reports.css') }}">
<style>
:root{--rpt-accent:#43a047;--rpt-accent2:#2d7a4f;--rpt-bg:#f5fff7;--rpt-border:#d4edda;}
.kpi-grid{grid-template-columns:repeat(5,1fr);}
.rpt-table thead th{background:linear-gradient(135deg,#43a047,#2d7a4f);}
.rpt-table tbody tr:hover{background:#f0fdf4 !important;}
</style>
@endpush

@section('content')

@php
    $collectionRate = $stats['total_revenue'] > 0
        ? round(($stats['paid'] / $stats['total_revenue']) * 100, 1) : 0;
    $avgBillValue = $stats['bills_count'] > 0
        ? $stats['total_revenue'] / $stats['bills_count'] : 0;
@endphp

<div class="print-header">
    <div class="print-header-left"><h1>Casa Rafael Hotel</h1><p>Booking &amp; Billing Management System</p></div>
    <div class="print-header-right">
        <strong>Revenue Report</strong><br>
        Period: {{ $startDate->format('M d, Y') }} &mdash; {{ $endDate->format('M d, Y') }}<br>
        Generated: {{ now()->format('M d, Y h:i A') }}
    </div>
</div>

<div class="no-print" style="background:linear-gradient(135deg,#43a047,#2d7a4f);border-radius:1rem;padding:1.5rem 2rem;margin-bottom:1.25rem;color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <h4 style="margin:0;font-weight:800;"><i class="fas fa-peso-sign"></i> Revenue Report</h4>
        <p style="margin:.25rem 0 0;opacity:.85;font-size:.875rem;">{{ $startDate->format('F d, Y') }} &mdash; {{ $endDate->format('F d, Y') }}</p>
    </div>
    <div style="display:flex;gap:.75rem;">
        <a href="{{ route('reports.index') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
        <button onclick="window.print()" class="btn btn-light btn-sm"><i class="fas fa-print"></i> Print</button>
    </div>
</div>

<div class="filter-card no-print">
    <form method="GET" action="{{ route('reports.revenue') }}">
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
        ['Total Revenue', '&#8369;'.number_format($stats['total_revenue'],0), '#43a047','#2d7a4f','chart-line',         'Period total'],
        ['Paid',          '&#8369;'.number_format($stats['paid'],0),          '#17c1e8','#007AFF','check-circle',        'Fully settled'],
        ['Partial',       '&#8369;'.number_format($stats['partial'],0),       '#ffa726','#fb8c00','exclamation-circle',  'Partially paid'],
        ['Unpaid',        '&#8369;'.number_format($stats['unpaid'],0),        '#ea0606','#c62828','times-circle',        'Outstanding'],
        ['Total Bills',   $stats['bills_count'],                              '#344767','#1a2a45','file-invoice',        'Invoices issued'],
    ]; @endphp
    @foreach($kpis as [$label,$val,$c1,$c2,$icon,$sub])
    <div class="kpi-box">
        <div class="kpi-icon" style="background:linear-gradient(135deg,{{ $c1 }},{{ $c2 }});"><i class="fas fa-{{ $icon }}"></i></div>
        <div class="kpi-label">{{ $label }}</div>
        <div class="kpi-val" style="font-size:1.4rem;color:{{ $c1 }};">{!! $val !!}</div>
        <div style="font-size:.72rem;color:#8392ab;">{{ $sub }}</div>
    </div>
    @endforeach
</div>

{{-- Amenity vs Service Revenue --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.25rem;">
    <div class="rpt-card" style="background:linear-gradient(135deg,#1a5c38,#0d3d22);color:#fff;border:none;padding:1.25rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(255,255,255,.7);margin-bottom:.3rem;">Amenity Revenue</div>
                <div style="font-size:1.5rem;font-weight:800;color:#fff;">&#8369;{{ number_format($stats['amenity_revenue'], 2) }}</div>
                <div style="font-size:.75rem;color:rgba(255,255,255,.65);margin-top:.3rem;">Approved &amp; completed amenity requests</div>
            </div>
            <div style="width:44px;height:44px;background:rgba(255,255,255,.15);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-star" style="font-size:1.2rem;color:#fff;"></i>
            </div>
        </div>
    </div>
    <div class="rpt-card" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;border:none;padding:1.25rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(255,255,255,.7);margin-bottom:.3rem;">Service Revenue</div>
                <div style="font-size:1.5rem;font-weight:800;color:#fff;">&#8369;{{ number_format($stats['service_revenue'], 2) }}</div>
                <div style="font-size:.75rem;color:rgba(255,255,255,.65);margin-top:.3rem;">Approved &amp; completed service requests</div>
            </div>
            <div style="width:44px;height:44px;background:rgba(255,255,255,.15);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-concierge-bell" style="font-size:1.2rem;color:#fff;"></i>
            </div>
        </div>
    </div>
</div>

{{-- Charts + insights --}}
<div class="two-col-rev" style="margin-bottom:1.25rem;">
    <div class="rpt-card">
        <div class="section-hdr"><h6><i class="fas fa-chart-bar" style="color:#43a047;"></i> Revenue Breakdown</h6></div>
        <canvas id="chartRevBar" height="110"></canvas>
        <div style="display:flex;gap:1.5rem;margin-top:1rem;padding-top:.75rem;border-top:1px solid #f0f2f5;">
            <div style="text-align:center;flex:1;">
                <div style="font-size:1.1rem;font-weight:800;color:#43a047;">{{ $collectionRate }}%</div>
                <div style="font-size:.7rem;color:#8392ab;">Collection Rate</div>
            </div>
            <div style="text-align:center;flex:1;">
                <div style="font-size:1.1rem;font-weight:800;color:#344767;">&#8369;{{ number_format($avgBillValue,0) }}</div>
                <div style="font-size:.7rem;color:#8392ab;">Avg Bill Value</div>
            </div>
            <div style="text-align:center;flex:1;">
                <div style="font-size:1.1rem;font-weight:800;color:#ea0606;">&#8369;{{ number_format($stats['unpaid'],0) }}</div>
                <div style="font-size:.7rem;color:#8392ab;">Outstanding</div>
            </div>
        </div>
    </div>
    <div class="rpt-card">
        <div class="section-hdr"><h6><i class="fas fa-chart-pie" style="color:#43a047;"></i> Payment Status Mix</h6></div>
        <div style="display:flex;flex-direction:column;align-items:center;gap:1rem;">
            <canvas id="chartDonut" width="160" height="160" style="max-width:160px;"></canvas>
            @php $t = $stats['total_revenue'] > 0 ? $stats['total_revenue'] : 1; @endphp
            <div style="display:flex;flex-direction:column;gap:.6rem;width:100%;">
                @foreach([['Paid','#17c1e8',$stats['paid']],['Partial','#ffa726',$stats['partial']],['Unpaid','#ea0606',$stats['unpaid']]] as [$lbl,$color,$amt])
                @php $pct = round(($amt/$t)*100,1); @endphp
                <div style="font-size:.8rem;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:.2rem;">
                        <span><span style="color:{{ $color }};">&#9679;</span> {{ $lbl }}</span>
                        <strong>{{ $pct }}%</strong>
                    </div>
                    <div style="background:#f0f2f5;border-radius:99px;height:5px;overflow:hidden;">
                        <div style="width:{{ $pct }}%;height:100%;background:{{ $color }};border-radius:99px;"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="print-filter">
    <strong>Filter:</strong> {{ $startDate->format('M d, Y') }} &mdash; {{ $endDate->format('M d, Y') }}
    @if(request('shift')) &middot; Shift: {{ ucfirst(request('shift')) }} @endif
    &middot; {{ $bills->count() }} records
</div>

{{-- Detail table --}}
<div class="rpt-card">
    <div class="section-hdr">
        <h6><i class="fas fa-list" style="color:#43a047;"></i> Revenue Details ({{ $bills->count() }} records)</h6>
        <span style="font-size:.75rem;color:#8392ab;">Generated {{ now()->format('M d, Y h:i A') }}</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="rpt-table">
            <thead>
                <tr>
                    <th>Bill #</th><th>Booking #</th><th>Guest</th><th>Room</th>
                    <th style="text-align:right;">Total</th><th style="text-align:right;">Paid</th>
                    <th>Payment Date</th><th style="text-align:right;">Balance</th>
                    <th>Status</th><th>Bill Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bills as $i => $bill)
                @php
                    $pc=['paid'=>'#17c1e8','partial'=>'#ffa726','unpaid'=>'#ea0606'];
                    $c=$pc[$bill->payment_status]??'#8392ab';
                    $balance = $bill->total_amount - $bill->paid_amount;
                @endphp
                <tr style="background:{{ $i%2==0?'#fff':'#fafafa' }};">
                    <td><strong style="color:#43a047;">#{{ $bill->id }}</strong></td>
                    <td><span style="background:#E3F2FD;color:#1976D2;padding:.2rem .5rem;border-radius:.4rem;font-weight:700;font-size:.78rem;">#{{ $bill->booking_id }}</span></td>
                    <td style="font-weight:600;font-size:.85rem;">{{ $bill->booking->guest_name }}</td>
                    <td><span style="background:#F3E5F5;color:#7B1FA2;padding:.2rem .5rem;border-radius:.4rem;font-weight:700;font-size:.78rem;">{{ $bill->booking->room_number }}</span></td>
                    <td style="text-align:right;font-weight:700;">&#8369;{{ number_format($bill->total_amount,2) }}</td>
                    <td style="text-align:right;font-weight:700;color:#43a047;">&#8369;{{ number_format($bill->paid_amount,2) }}</td>
                    <td style="font-size:.8rem;">
                        @if($bill->payment_status==='paid')
                            @php $pd=$bill->verified_at??$bill->updated_at; @endphp
                            <span style="color:#2d7a4f;font-weight:600;">{{ $pd->format('M d, Y') }}</span><br>
                            <small style="color:#8392ab;">{{ $pd->format('h:i A') }}</small>
                        @elseif($bill->paid_amount>0)
                            <span style="color:#fb8c00;font-weight:600;">Partial</span>
                        @else
                            <span style="color:#c0c7d0;">—</span>
                        @endif
                    </td>
                    <td style="text-align:right;font-weight:700;color:{{ $balance>0?'#ea0606':'#8392ab' }};">
                        &#8369;{{ number_format($balance,2) }}
                    </td>
                    <td><span style="background:{{ $c }}20;color:{{ $c }};border:1px solid {{ $c }}40;padding:.25rem .6rem;border-radius:99px;font-size:.68rem;font-weight:700;text-transform:uppercase;">{{ $bill->payment_status }}</span></td>
                    <td style="color:#8392ab;font-size:.8rem;">{{ $bill->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="10" style="text-align:center;padding:3rem;color:#8392ab;">No revenue data found for the selected period</td></tr>
                @endforelse
            </tbody>
            @if($bills->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="4" style="text-align:right;font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">Totals</td>
                    <td style="text-align:right;font-weight:700;">&#8369;{{ number_format($bills->sum('total_amount'),2) }}</td>
                    <td style="text-align:right;font-weight:700;color:#43a047;">&#8369;{{ number_format($bills->sum('paid_amount'),2) }}</td>
                    <td></td>
                    <td style="text-align:right;font-weight:700;color:#ea0606;">&#8369;{{ number_format($bills->sum('total_amount')-$bills->sum('paid_amount'),2) }}</td>
                    <td colspan="2"></td>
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
RPT.bar('chartRevBar',
    ['Total Revenue','Paid','Partial','Unpaid'],
    [stats.total_revenue, stats.paid, stats.partial, stats.unpaid],
    ['#43a04720','#17c1e820','#ffa72620','#ea060620'],
    ['#43a047','#17c1e8','#ffa726','#ea0606'],
    { pesoY: true }
);
RPT.donut('chartDonut',
    ['Paid','Partial','Unpaid'],
    [stats.paid, stats.partial, stats.unpaid],
    ['#17c1e8','#ffa726','#ea0606']
);
</script>
@endpush
