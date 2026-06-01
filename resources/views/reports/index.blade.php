@extends('layouts.app')
@section('title', 'Reports Dashboard')
@section('page-title', 'Reports Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/reports.css') }}">
<style>
:root{--rpt-accent:#2d7a4f;--rpt-accent2:#1a5c38;--rpt-bg:#f5fff7;--rpt-border:#d4edda;}
.nav-card{display:flex;align-items:center;gap:1rem;padding:1.25rem 1.5rem;border-radius:1rem;color:#fff;text-decoration:none;transition:transform .15s,box-shadow .15s;}
.nav-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.15);}
.nav-card-icon{width:48px;height:48px;background:rgba(255,255,255,.2);border-radius:.75rem;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;}
.nav-card-label{font-size:.7rem;opacity:.8;text-transform:uppercase;letter-spacing:.05em;}
.nav-card-title{font-size:1rem;font-weight:800;}

@media print {
    @page { size: landscape; margin: .8cm 1.2cm; }

    /* Show charts on this page (override the global reports.css hide rule) */
    .two-col, .two-col-rev, .rpt-row-2-1, .rpt-row-3 {
        display: grid !important;
        gap: .4cm;
        margin-bottom: .4cm;
    }
    .rpt-row-2-1 { grid-template-columns: 2fr 1fr; }
    .rpt-row-3   { grid-template-columns: repeat(3, 1fr); }
    canvas       { display: block !important; max-width: 100% !important; }
    .gauge-wrap  { display: flex !important; flex-direction: column; align-items: center; }
    .gauge-pct   { font-size: 16pt; font-weight: 800; color: var(--rpt-accent); }
    .gauge-label { font-size: 7pt; color: #888; }
    .donut-legend-item { font-size: 7pt; }
    .top-room-item { padding: .08cm 0; }
    .top-room-rank { width: 16px; height: 16px; font-size: 6pt; }
    .top-room-amt  { font-size: 7pt; }
    .top-room-bar-bg { height: 7px; }

    /* Hide nav cards and sparklines */
    .rpt-row-4.no-print, .sparkline-wrap, .kpi-trend { display: none !important; }

    /* Compact KPI strip */
    .rpt-row-4:not(.no-print) {
        display: flex !important;
        border: 1.5px solid var(--rpt-accent);
        border-radius: 6px;
        overflow: hidden;
        margin-bottom: .4cm;
        gap: 0 !important;
    }
    .rpt-row-4:not(.no-print) .rpt-card {
        flex: 1;
        padding: .2cm .3cm !important;
        border-radius: 0 !important;
        border: none !important;
        border-right: 1px solid var(--rpt-border) !important;
    }
    .rpt-row-4:not(.no-print) .rpt-card:last-child { border-right: none !important; }
    .kpi-icon { display: none !important; }
    .kpi-value { font-size: 12pt !important; font-weight: 800; color: var(--rpt-accent) !important; }
    .kpi-sub   { font-size: 6pt; color: #888; }

    /* Compact cards */
    .rpt-card { padding: .25cm .35cm !important; margin-bottom: .3cm !important; border-radius: 6px !important; }
    .section-hdr h6 { font-size: 8pt !important; }
    .section-hdr a  { display: none !important; }
}
</style>
@endpush

@section('content')

<div class="print-header">
    <div class="print-header-left"><h1>Casa Rafael Hotel</h1><p>Booking &amp; Billing Management System</p></div>
    <div class="print-header-right"><strong>Reports Dashboard</strong><br>Generated: {{ now()->format('M d, Y h:i A') }}</div>
</div>

{{-- Header --}}
<div class="no-print" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);border-radius:1rem;padding:1.5rem 2rem;margin-bottom:1.5rem;color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <h4 style="margin:0;font-weight:800;"><i class="fas fa-chart-line"></i> Reports Dashboard</h4>
        <p style="margin:.25rem 0 0;opacity:.85;font-size:.9rem;">Live overview of hotel performance &amp; analytics</p>
    </div>
    <div style="display:flex;align-items:center;gap:1rem;">
        <span style="font-size:.8rem;opacity:.8;"><i class="fas fa-clock"></i> {{ now()->format('M d, Y h:i A') }}</span>
        <button onclick="window.print()" class="btn btn-light btn-sm"><i class="fas fa-print"></i> Print</button>
    </div>
</div>

{{-- KPI Row --}}
<div class="rpt-grid rpt-row-4" style="margin-bottom:1.25rem;">
    <div class="rpt-card kpi-card">
        <div class="kpi-icon" style="background:linear-gradient(135deg,#17c1e8,#007AFF);"><i class="fas fa-peso-sign"></i></div>
        <div class="kpi-label">Total Revenue</div>
        <div class="kpi-value">&#8369;{{ number_format($totalRevenue,0) }}</div>
        <div class="kpi-sub">All time</div>
        <div class="kpi-trend up"><i class="fas fa-check-circle"></i> Paid: &#8369;{{ number_format($totalPaid,0) }}</div>
        <div class="sparkline-wrap"><canvas id="sparkRevenue"></canvas></div>
    </div>
    <div class="rpt-card kpi-card">
        <div class="kpi-icon" style="background:linear-gradient(135deg,#82d616,#2d7a4f);"><i class="fas fa-calendar-check"></i></div>
        <div class="kpi-label">Total Bookings</div>
        <div class="kpi-value">{{ number_format($totalBookings) }}</div>
        <div class="kpi-sub">All time</div>
        <div class="kpi-trend up"><i class="fas fa-calendar"></i> This month: {{ \App\Models\Booking::whereMonth('created_at',now()->month)->count() }}</div>
        <div class="sparkline-wrap"><canvas id="sparkBookings"></canvas></div>
    </div>
    <div class="rpt-card kpi-card">
        <div class="kpi-icon" style="background:linear-gradient(135deg,#ffa726,#fb8c00);"><i class="fas fa-bed"></i></div>
        <div class="kpi-label">Occupancy Rate</div>
        <div class="kpi-value">{{ $occupancyRate }}%</div>
        <div class="kpi-sub">{{ $occupiedRooms }} of {{ $totalRooms }} rooms today</div>
        <div class="kpi-trend {{ $occupancyRate>=50?'up':'down' }}">
            <i class="fas fa-circle"></i>
            {{ $occupancyRate>=80?'High':($occupancyRate>=50?'Medium':'Low') }} occupancy
        </div>
        <div class="sparkline-wrap"><canvas id="sparkOccupancy"></canvas></div>
    </div>
    <div class="rpt-card kpi-card">
        <div class="kpi-icon" style="background:linear-gradient(135deg,#ea0606,#c62828);"><i class="fas fa-file-invoice-dollar"></i></div>
        <div class="kpi-label">Outstanding Balance</div>
        <div class="kpi-value">&#8369;{{ number_format($totalUnpaid,0) }}</div>
        <div class="kpi-sub">Unpaid bills</div>
        <div class="kpi-trend down"><i class="fas fa-exclamation-circle"></i> Needs collection</div>
        <div class="sparkline-wrap"><canvas id="sparkUnpaid"></canvas></div>
    </div>
</div>

{{-- Amenity vs Service Revenue --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem;">
    <div class="rpt-card" style="background:linear-gradient(135deg,#1a5c38,#0d3d22);color:#fff;border:none;box-shadow:0 4px 20px rgba(26,92,56,.3);padding:1.5rem;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(255,255,255,.7);margin-bottom:.4rem;">Amenity Revenue</div>
                <div style="font-size:1.75rem;font-weight:800;color:#fff;line-height:1;">&#8369;{{ number_format($amenityRevenue, 2) }}</div>
                <div style="margin-top:.5rem;font-size:.78rem;color:rgba(255,255,255,.65);">All-time from approved &amp; completed amenity requests</div>
            </div>
            <div style="width:48px;height:48px;background:rgba(255,255,255,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-star" style="font-size:1.3rem;color:#fff;"></i>
            </div>
        </div>
    </div>
    <div class="rpt-card" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;border:none;box-shadow:0 4px 20px rgba(45,122,79,.3);padding:1.5rem;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(255,255,255,.7);margin-bottom:.4rem;">Service Revenue</div>
                <div style="font-size:1.75rem;font-weight:800;color:#fff;line-height:1;">&#8369;{{ number_format($serviceRevenue, 2) }}</div>
                <div style="margin-top:.5rem;font-size:.78rem;color:rgba(255,255,255,.65);">All-time from approved &amp; completed service requests</div>
            </div>
            <div style="width:48px;height:48px;background:rgba(255,255,255,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-concierge-bell" style="font-size:1.3rem;color:#fff;"></i>
            </div>
        </div>
    </div>
</div>

{{-- Charts Row 1: Revenue trend + Booking status --}}
<div class="rpt-grid rpt-row-2-1" style="margin-bottom:1.25rem;">
    <div class="rpt-card">
        <div class="section-hdr">
            <h6><i class="fas fa-chart-area" style="color:#17c1e8;"></i> Monthly Revenue &amp; Bookings — {{ now()->year }}</h6>
            <a href="{{ route('reports.revenue') }}" style="font-size:.8rem;color:#2d7a4f;">Full report →</a>
        </div>
        <canvas id="chartRevenue" height="100"></canvas>
    </div>
    <div class="rpt-card">
        <div class="section-hdr">
            <h6><i class="fas fa-chart-pie" style="color:#ffa726;"></i> Booking Status</h6>
            <a href="{{ route('reports.bookings') }}" style="font-size:.8rem;color:#2d7a4f;">Details →</a>
        </div>
        <div style="display:flex;align-items:center;gap:1.5rem;">
            <div style="flex:1;max-width:160px;"><canvas id="chartDonut"></canvas></div>
            <div class="donut-legend">
                @php $sc=['confirmed'=>'#17c1e8','checked_in'=>'#82d616','checked_out'=>'#344767','cancelled'=>'#ea0606','pending'=>'#ffa726']; @endphp
                @foreach($bookingStatuses as $status => $count)
                <div class="donut-legend-item">
                    <div class="donut-dot" style="background:{{ $sc[$status]??'#8392ab' }};"></div>
                    <span style="font-size:.8rem;">{{ ucfirst(str_replace('_',' ',$status)) }}</span>
                    <strong style="margin-left:auto;font-size:.8rem;">{{ $count }}</strong>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Charts Row 2: Room type revenue + Gauge + Top rooms --}}
<div class="rpt-grid rpt-row-3" style="margin-bottom:1.25rem;">
    <div class="rpt-card">
        <div class="section-hdr">
            <h6><i class="fas fa-trophy" style="color:#17a2b8;"></i> Revenue by Room Type</h6>
            <a href="{{ route('reports.rooms') }}" style="font-size:.8rem;color:#2d7a4f;">Full report →</a>
        </div>
        <canvas id="chartRoomType" height="160"></canvas>
    </div>
    <div class="rpt-card" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1rem;">
        <div class="section-hdr" style="width:100%;">
            <h6><i class="fas fa-tachometer-alt" style="color:#ffa726;"></i> Current Occupancy</h6>
            <a href="{{ route('reports.occupancy') }}" style="font-size:.8rem;color:#2d7a4f;">Details →</a>
        </div>
        <div class="gauge-wrap">
            <canvas id="chartGauge" width="180" height="100"></canvas>
            <div class="gauge-pct">{{ $occupancyRate }}%</div>
            <div class="gauge-label">Rooms Occupied</div>
        </div>
        <div style="display:flex;gap:1.5rem;">
            @foreach([['Occupied',$occupiedRooms,'#1976D2'],['Available',$totalRooms-$occupiedRooms,'#2e7d32'],['Total',$totalRooms,'#344767']] as [$lbl,$val,$c])
            <div style="text-align:center;">
                <div style="font-size:1.25rem;font-weight:800;color:{{ $c }};">{{ $val }}</div>
                <div style="font-size:.7rem;color:#8392ab;text-transform:uppercase;letter-spacing:.5px;">{{ $lbl }}</div>
            </div>
            @endforeach
        </div>
    </div>
    <div class="rpt-card">
        <div class="section-hdr">
            <h6><i class="fas fa-medal" style="color:#ffa726;"></i> Top Rooms by Revenue</h6>
            <a href="{{ route('reports.rooms') }}" style="font-size:.8rem;color:#2d7a4f;">All rooms →</a>
        </div>
        @php $maxRev=$topRooms->max('total')?:1; $medals=['#FFD700','#C0C0C0','#CD7F32','#17a2b8','#8392ab']; @endphp
        @foreach($topRooms as $i => $room)
        <div class="top-room-item">
            <div class="top-room-rank" style="background:{{ $medals[$i]??'#8392ab' }};">{{ $i+1 }}</div>
            <div style="flex:1;">
                <div style="font-size:.8rem;font-weight:600;color:#344767;margin-bottom:.25rem;">Room {{ $room->room_number }}</div>
                <div class="top-room-bar-bg"><div class="top-room-bar-fill" style="width:{{ round(($room->total/$maxRev)*100) }}%;background:{{ $medals[$i]??'#17a2b8' }};"></div></div>
            </div>
            <div class="top-room-amt">&#8369;{{ number_format($room->total,0) }}</div>
        </div>
        @endforeach
    </div>
</div>

{{-- Quick nav --}}
<div class="rpt-grid rpt-row-4 no-print" style="margin-bottom:1.25rem;">
    <a href="{{ route('reports.bookings') }}" class="nav-card" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
        <div class="nav-card-icon"><i class="fas fa-calendar-check"></i></div>
        <div><div class="nav-card-label">Report</div><div class="nav-card-title">Bookings</div></div>
    </a>
    <a href="{{ route('reports.revenue') }}" class="nav-card" style="background:linear-gradient(135deg,#43a047,#2d7a4f);">
        <div class="nav-card-icon"><i class="fas fa-peso-sign"></i></div>
        <div><div class="nav-card-label">Report</div><div class="nav-card-title">Revenue</div></div>
    </a>
    <a href="{{ route('reports.occupancy') }}" class="nav-card" style="background:linear-gradient(135deg,#ffa726,#fb8c00);">
        <div class="nav-card-icon"><i class="fas fa-bed"></i></div>
        <div><div class="nav-card-label">Report</div><div class="nav-card-title">Occupancy</div></div>
    </a>
    <a href="{{ route('reports.rooms') }}" class="nav-card" style="background:linear-gradient(135deg,#17a2b8,#0d7a8a);">
        <div class="nav-card-icon"><i class="fas fa-trophy"></i></div>
        <div><div class="nav-card-label">Report</div><div class="nav-card-title">Room Performance</div></div>
    </a>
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
const labels       = @json($labels);
const revenueData  = @json($revenueData);
const bookingsData = @json($bookingsData);
const statuses     = @json($bookingStatuses);
const roomTypeRev  = @json($roomTypeRevenue);
const occRate      = {{ $occupancyRate }};
const ac = RPT.accent();
const scColors = {confirmed:'#17c1e8',checked_in:'#82d616',checked_out:'#344767',cancelled:'#ea0606',pending:'#ffa726'};
const typeColors = ['#17a2b8','#43a047','#ffa726','#e53935','#7c3aed'];

new Chart(document.getElementById('chartRevenue'), {
    data: { labels, datasets: [
        { type:'line', label:'Revenue (₱)', data:revenueData, borderColor:ac, backgroundColor:RPT.alpha(ac,.12), fill:true, tension:.4, pointRadius:3, yAxisID:'y' },
        { type:'bar',  label:'Bookings',    data:bookingsData, backgroundColor:RPT.alpha(ac,.35), borderRadius:4, yAxisID:'y1' }
    ]},
    options: { animation:false, responsive:true, interaction:{ mode:'index', intersect:false },
        plugins:{ legend:{ position:'top', labels:{ boxWidth:12, font:{ size:11 } } } },
        scales:{ y:{ position:'left', grid:{ color:'#f0f2f5' }, ticks:{ callback:RPT.pesoTick } }, y1:{ position:'right', grid:{ drawOnChartArea:false } } } }
});
RPT.donut('chartDonut',
    Object.keys(statuses).map(s => s.replace(/_/g,' ')),
    Object.values(statuses),
    Object.keys(statuses).map(s => scColors[s] || '#8392ab')
);
RPT.bar('chartRoomType',
    Object.keys(roomTypeRev),
    Object.values(roomTypeRev),
    Object.keys(roomTypeRev).map((_, i) => RPT.alpha(typeColors[i % typeColors.length], .2)),
    Object.keys(roomTypeRev).map((_, i) => typeColors[i % typeColors.length]),
    { pesoY: true }
);
RPT.gauge('chartGauge', occRate);
RPT.sparkline('sparkRevenue',  revenueData.slice(-7));
RPT.sparkline('sparkBookings', bookingsData.slice(-7));
RPT.sparkline('sparkOccupancy', revenueData.slice(-7).map(() => Math.random()*40+40));
RPT.sparkline('sparkUnpaid',    revenueData.slice(-7).map(v => v*.3));
</script>
@endpush
