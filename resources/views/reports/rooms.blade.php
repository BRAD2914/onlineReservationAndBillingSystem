@extends('layouts.app')
@section('title', 'Room Type Performance')
@section('page-title', 'Room Type Performance')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/reports.css') }}">
<style>
:root{--rpt-accent:#17a2b8;--rpt-accent2:#0d7a8a;--rpt-bg:#f0fbfc;--rpt-border:#b2ebf2;}
.kpi-grid{grid-template-columns:repeat(4,1fr);}
.rpt-table thead th{background:linear-gradient(135deg,#17a2b8,#0d7a8a);}
.rpt-table tbody tr:hover{background:#f0fbfc !important;}
.rank-badge{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:800;color:#fff;flex-shrink:0;}
@media print {
    @page { size: landscape; margin: .6cm 1cm; }
    html, body { height: 100%; }
    /* Force everything onto one page */
    .rpt-card, .kpi-grid, .kpi-box, .rpt-table, .print-signature, .print-footer { page-break-inside: avoid; }
    /* Shrink table font so all rows fit */
    .rpt-table { font-size: 7pt; }
    .rpt-table thead th { font-size: 6.5pt; padding: .1cm .2cm; }
    .rpt-table tbody td { font-size: 7pt; padding: .1cm .2cm; }
    .rpt-table tfoot td { font-size: 7pt; padding: .1cm .2cm; }
    /* Compact KPI strip */
    .kpi-box { padding: .15cm .25cm; }
    .kpi-val { font-size: 11pt !important; }
    /* Compact cards */
    .rpt-card { padding: .2cm .3cm !important; margin-bottom: .2cm !important; }
    /* Revenue bar smaller */
    .rev-bar-bg { height: 7px; }
    /* Rank badge smaller */
    .rank-badge { width: 18px; height: 18px; font-size: 6pt; }
    /* Signature compact */
    .print-signature { margin-top: .3cm; padding-top: .2cm; }
    .sig-line { height: .5cm; }
}
</style>
@endpush

@section('content')

@php
    $totalRevenue  = $typeStats->sum('total_revenue');
    $totalBookings = $typeStats->sum('total_bookings');
    $totalTypes    = $typeStats->count();
    $maxRevenue    = $typeStats->max('total_revenue') ?: 1;
    $medals        = ['#FFD700','#C0C0C0','#CD7F32','#17a2b8','#8392ab'];
    $typeColors    = ['#17a2b8','#43a047','#ffa726','#e53935','#7c3aed','#0d7a8a'];
@endphp

<div class="print-header">
    <div class="print-header-left"><h1>Casa Rafael Hotel</h1><p>Booking &amp; Billing Management System</p></div>
    <div class="print-header-right"><strong>Top Performing Room Types</strong><br>Generated: {{ now()->format('M d, Y h:i A') }}</div>
</div>

{{-- Page header --}}
<div class="no-print" style="background:linear-gradient(135deg,#17a2b8,#0d7a8a);border-radius:1rem;padding:1.5rem 2rem;margin-bottom:1.25rem;color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <h4 style="margin:0;font-weight:800;"><i class="fas fa-trophy"></i> Top Performing Room Types</h4>
        <p style="margin:.25rem 0 0;opacity:.85;font-size:.875rem;">Revenue &amp; booking performance ranked by room type</p>
    </div>
    <div style="display:flex;gap:.75rem;">
        <a href="{{ route('reports.index') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
        <button onclick="window.print()" class="btn btn-light btn-sm"><i class="fas fa-print"></i> Print</button>
    </div>
</div>

{{-- KPI cards --}}
<div class="kpi-grid" style="display:grid;gap:1rem;margin-bottom:1.25rem;">
    @php $kpis=[
        ['Room Types',   $totalTypes,                              '#344767','#1a2a45','layer-group',    'Distinct types'],
        ['Total Revenue','&#8369;'.number_format($totalRevenue,0), '#17a2b8','#0d7a8a','chart-line',     'All types combined'],
        ['Total Bookings',$totalBookings,                          '#43a047','#2d7a4f','calendar-check',  'Across all types'],
        ['Top Type',     $typeStats->first()['room_type'] ?? '—',  '#ffa726','#fb8c00','trophy',          'Highest revenue'],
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

{{-- Chart + Podium --}}
<div class="two-col-rev">
    <div class="rpt-card">
        <div class="section-hdr"><h6><i class="fas fa-chart-bar" style="color:#17a2b8;"></i> Revenue by Room Type</h6></div>
        <canvas id="chartTypeRevenue" height="110"></canvas>
    </div>
    <div class="rpt-card">
        <div class="section-hdr"><h6><i class="fas fa-trophy" style="color:#17a2b8;"></i> Rankings</h6></div>
        <div style="display:flex;flex-direction:column;gap:.75rem;">
            @foreach($typeStats->take(5) as $idx => $ts)
            <div style="display:flex;align-items:center;gap:.75rem;">
                <span class="rank-badge" style="background:{{ $medals[$idx] ?? '#8392ab' }};">{{ $idx + 1 }}</span>
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:700;font-size:.82rem;color:#344767;">{{ $ts['room_type'] }}</div>
                    <div style="font-size:.7rem;color:#8392ab;">{{ $ts['room_count'] }} room{{ $ts['room_count'] != 1 ? 's' : '' }} &middot; {{ $ts['total_bookings'] }} bookings</div>
                </div>
                <div style="background:#f0f2f5;border-radius:99px;height:8px;width:80px;overflow:hidden;flex-shrink:0;">
                    <div style="width:{{ round(($ts['total_revenue']/$maxRevenue)*100) }}%;height:100%;background:{{ $medals[$idx] ?? '#17a2b8' }};border-radius:99px;"></div>
                </div>
                <span style="font-size:.78rem;font-weight:700;color:#344767;min-width:85px;text-align:right;">&#8369;{{ number_format($ts['total_revenue'],0) }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="print-filter">
    <strong>Report:</strong> Top Performing Room Types &nbsp;&middot;&nbsp;
    {{ $totalTypes }} types &nbsp;&middot;&nbsp; Total Revenue: &#8369;{{ number_format($totalRevenue, 2) }} &nbsp;&middot;&nbsp;
    Generated: {{ now()->format('M d, Y h:i A') }}
</div>

{{-- Main table --}}
<div class="rpt-card">
    <div class="section-hdr">
        <h6><i class="fas fa-list" style="color:#17a2b8;"></i> Room Type Performance ({{ $totalTypes }} types)</h6>
        <span style="font-size:.75rem;color:#8392ab;">Ranked by total revenue</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="rpt-table">
            <thead>
                <tr>
                    <th style="text-align:center;">Rank</th>
                    <th>Room Type</th>
                    <th style="text-align:center;">Rooms</th>
                    <th style="text-align:right;">Rate/Night</th>
                    <th style="text-align:center;">Bookings</th>
                    <th style="text-align:right;">Avg/Booking</th>
                    <th style="text-align:center;">Avg Nights</th>
                    <th style="text-align:right;">Total Revenue</th>
                    <th>Revenue Share</th>
                </tr>
            </thead>
            <tbody>
                @forelse($typeStats as $i => $ts)
                @php
                    $barPct  = $maxRevenue > 0 ? round(($ts['total_revenue'] / $maxRevenue) * 100) : 0;
                    $share   = $totalRevenue > 0 ? round(($ts['total_revenue'] / $totalRevenue) * 100, 1) : 0;
                    $color   = $typeColors[$i % count($typeColors)];
                @endphp
                <tr style="background:{{ $i % 2 == 0 ? '#fff' : '#fafafa' }};">
                    <td style="text-align:center;">
                        <span class="rank-badge" style="background:{{ $medals[$i] ?? '#8392ab' }};margin:auto;">{{ $i + 1 }}</span>
                    </td>
                    <td>
                        <span style="background:{{ $color }}20;color:{{ $color }};border:1px solid {{ $color }}40;padding:.25rem .75rem;border-radius:99px;font-weight:800;font-size:.82rem;">
                            {{ $ts['room_type'] }}
                        </span>
                    </td>
                    <td style="text-align:center;">
                        <span style="background:#E0F7FA;color:#006064;padding:.2rem .6rem;border-radius:.5rem;font-weight:700;font-size:.8rem;">
                            {{ $ts['room_count'] }}
                        </span>
                    </td>
                    <td style="text-align:right;font-weight:700;color:#344767;">&#8369;{{ number_format($ts['rate_per_night'], 2) }}</td>
                    <td style="text-align:center;">
                        <span style="background:#E3F2FD;color:#1976D2;padding:.2rem .6rem;border-radius:.5rem;font-weight:700;font-size:.8rem;">
                            {{ $ts['total_bookings'] }}
                        </span>
                    </td>
                    <td style="text-align:right;color:#67748e;font-size:.85rem;">&#8369;{{ number_format($ts['avg_revenue'], 2) }}</td>
                    <td style="text-align:center;color:#67748e;font-size:.85rem;">{{ $ts['avg_nights'] }} nights</td>
                    <td style="text-align:right;font-weight:800;color:#17a2b8;font-size:1rem;">&#8369;{{ number_format($ts['total_revenue'], 2) }}</td>
                    <td style="min-width:140px;">
                        <div style="display:flex;align-items:center;gap:.5rem;">
                            <div class="rev-bar-bg" style="flex:1;">
                                <div class="rev-bar-fill" style="width:{{ $barPct }}%;background:linear-gradient(90deg,{{ $color }},{{ $color }}cc);">
                                    @if($barPct > 15)<span style="color:#fff;font-size:.6rem;font-weight:700;">{{ $barPct }}%</span>@endif
                                </div>
                            </div>
                            <span style="font-size:.7rem;color:#8392ab;white-space:nowrap;">{{ $share }}%</span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;padding:3rem;color:#8392ab;">No room data available</td></tr>
                @endforelse
            </tbody>
            @if($typeStats->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="4" style="text-align:right;font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">Totals</td>
                    <td style="text-align:center;font-weight:700;">{{ $totalBookings }}</td>
                    <td></td>
                    <td></td>
                    <td style="text-align:right;color:#17a2b8;font-weight:800;">&#8369;{{ number_format($totalRevenue, 2) }}</td>
                    <td></td>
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
    <div class="sig-block">
        <div class="sig-line"></div>
        <div class="sig-name">{{ auth()->user()->name ?? 'Authorized Personnel' }}</div>
        <div class="sig-role">{{ ucfirst(str_replace('_', ' ', auth()->user()->role ?? '')) }} &mdash; Printed by</div>
        <div class="sig-date">Date: {{ now()->format('M d, Y') }}</div>
    </div>
    <div class="sig-block">
        <div class="sig-line"></div>
        <div class="sig-name">Verified / Noted by</div>
        <div class="sig-role">Supervisor / Manager</div>
        <div class="sig-date">Date: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
    </div>
    <div class="sig-block">
        <div class="sig-line"></div>
        <div class="sig-name">Received by</div>
        <div class="sig-role">Requesting Party</div>
        <div class="sig-date">Date: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/reports.js') }}"></script>
<script>
document.body.classList.add('print-allowed');
const typeLabels   = @json($typeStats->pluck('room_type')->values());
const typeRevenues = @json($typeStats->pluck('total_revenue')->values());
const colors       = ['#17a2b8','#43a047','#ffa726','#e53935','#7c3aed','#0d7a8a'];
RPT.bar('chartTypeRevenue', typeLabels, typeRevenues,
    typeRevenues.map((_, i) => RPT.alpha(colors[i % colors.length], .2)),
    typeRevenues.map((_, i) => colors[i % colors.length]),
    { pesoY: true, extra: { scales: { x: { grid: { display: false } } } } }
);
</script>
@endpush
