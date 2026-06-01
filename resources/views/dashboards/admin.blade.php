@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h3>
        <p>Welcome back, {{ auth()->user()->name }}! {{ now()->format('F d, Y') }}</p>
    </div>
    <div class="dash-header-actions">
        <button onclick="window.location.reload()" class="btn btn-light btn-sm"><i class="fas fa-sync-alt"></i> Refresh</button>
    </div>
</div>

{{-- 60/40 Split Layout --}}
<div style="display:grid;grid-template-columns:3fr 2fr;gap:1.5rem;align-items:start;">

    {{-- ══════════════════════════════════════════
         LEFT — 60% — Primary Focus
    ══════════════════════════════════════════ --}}
    <div>

        {{-- Revenue hero card --}}
        <div style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);border-radius:1rem;padding:1.75rem;margin-bottom:1.5rem;color:#fff;box-shadow:0 8px 32px rgba(45,122,79,.35);">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;">
                <div>
                    <div style="font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;opacity:.8;margin-bottom:.35rem;">Total Collected</div>
                    <div style="font-size:2.75rem;font-weight:800;line-height:1;letter-spacing:-.02em;">₱{{ number_format($totalCollected,2) }}</div>
                    <div style="font-size:.8rem;opacity:.75;margin-top:.4rem;">Paid + Partial payments</div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:.75rem;opacity:.75;margin-bottom:.25rem;">Pending</div>
                    <div style="font-size:1.5rem;font-weight:700;">₱{{ number_format($pendingRevenue,2) }}</div>
                    <div style="font-size:.75rem;opacity:.75;margin-top:.5rem;">Collection Rate</div>
                    @php $total = $totalCollected + $pendingRevenue; @endphp
                    <div style="font-size:1.5rem;font-weight:700;">{{ $total > 0 ? number_format(($totalCollected/$total)*100,0) : 0 }}%</div>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;">
                @php
                $heroSub = [
                    ['calendar-alt', request('custom_month')&&request('custom_year') ? date('M Y',mktime(0,0,0,request('custom_month'),1,request('custom_year'))) : 'This Month', '₱'.number_format($monthlyRevenue,2), $monthlyBookings.' bookings', 'openCustomMonthRange()'],
                    ['calendar-day', request('day_from')&&request('day_to') ? date('M d',strtotime(request('day_from'))).'–'.date('M d',strtotime(request('day_to'))) : "Today", '₱'.number_format($todayRevenue,2), $todayCheckIns.' check-ins', 'openCustomDateRange()'],
                    ['file-invoice-dollar', 'Avg Bill', '₱'.($totalBookings>0?number_format(($totalCollected+$pendingRevenue)/$totalBookings,0):'0'), $paidBills.' paid / '.$unpaidBills.' unpaid', null],
                ];
                @endphp
                @foreach($heroSub as [$ic,$lb,$vl,$sub,$fn])
                <div style="background:rgba(255,255,255,.12);border-radius:.75rem;padding:1rem;cursor:{{ $fn?'pointer':'default' }};" {{ $fn ? "onclick=\"{$fn}\"" : '' }}>
                    <div style="font-size:.7rem;opacity:.8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem;"><i class="fas fa-{{ $ic }}"></i> {{ $lb }}</div>
                    <div style="font-size:1.25rem;font-weight:700;">{{ $vl }}</div>
                    <div style="font-size:.72rem;opacity:.7;margin-top:.2rem;">{{ $sub }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Booking status bar --}}
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
                <h6 class="section-title" style="margin:0;"><i class="fas fa-chart-bar"></i> Booking Status</h6>
                <span style="font-size:.8rem;color:#64748b;">{{ $totalBookings }} total</span>
            </div>
            <div class="card-body" style="padding:1.25rem 1.5rem;">
                @php
                $bkStats = [
                    ['Pending',    $pendingBookings,    '#f59e0b'],
                    ['Confirmed',  $confirmedBookings,  '#3b82f6'],
                    ['Checked In', $checkedInBookings,  '#2d7a4f'],
                    ['Cancelled',  $cancelledBookings,  '#94a3b8'],
                ];
                $barTotal = max($totalBookings, 1);
                @endphp
                {{-- Visual bar --}}
                <div style="display:flex;height:10px;border-radius:999px;overflow:hidden;margin-bottom:1.25rem;gap:2px;">
                    @foreach($bkStats as [$lb,$vl,$cl])
                    @if($vl > 0)
                    <div style="flex:{{ $vl }};background:{{ $cl }};border-radius:999px;" title="{{ $lb }}: {{ $vl }}"></div>
                    @endif
                    @endforeach
                </div>
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:.75rem;text-align:center;">
                    @foreach($bkStats as [$lb,$vl,$cl])
                    <div>
                        <div style="font-size:1.6rem;font-weight:800;color:{{ $cl }};">{{ $vl }}</div>
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;">{{ $lb }}</div>
                        <div style="font-size:.7rem;color:#94a3b8;">{{ $barTotal > 0 ? round($vl/$barTotal*100) : 0 }}%</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Recent Bookings table --}}
        <div class="card">
            <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem;">
                <h6 class="section-title" style="margin:0;"><i class="fas fa-list"></i> Recent Bookings</h6>
                <button type="button" onclick="toggleEl('filterSection')" class="quick-action-btn" style="background:#2d7a4f;color:#fff;padding:.4rem .85rem;font-size:.8rem;">
                    <i class="fas fa-filter"></i> Filters
                </button>
            </div>
            <div id="filterSection" style="display:none;" class="filter-bar">
                <form method="GET" action="{{ route('dashboard') }}">
                    <div class="row g-3">
                        <div class="col-md-3"><label class="form-label fw-semibold">From</label><input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}"></div>
                        <div class="col-md-3"><label class="form-label fw-semibold">To</label><input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}"></div>
                        <div class="col-md-3"><label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-control">
                                <option value="">All</option>
                                @foreach(['pending','confirmed','checked_in','checked_out','cancelled'] as $s)
                                <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary flex-fill"><i class="fas fa-search"></i> Apply</button>
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary"><i class="fas fa-redo"></i></a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <div style="overflow-x:auto;">
                    <table class="table table-modern mb-0">
                        <thead><tr><th>ID</th><th>Guest</th><th>Room</th><th>Check In</th><th>Check Out</th><th>Status</th><th>Bill</th><th>Payment</th></tr></thead>
                        <tbody>
                        @forelse($bookings->take(10) as $booking)
                        @php
                            $sc=['pending'=>'#f59e0b','confirmed'=>'#3b82f6','checked_in'=>'#2d7a4f','checked_out'=>'#78909c','cancelled'=>'#dc3545'];
                            $pc=['paid'=>'#2d7a4f','partial'=>'#f59e0b','unpaid'=>'#dc3545'];
                        @endphp
                        <tr>
                            <td><strong style="color:#2d7a4f;">#{{ $booking->id }}</strong></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:.5rem;">
                                    <div style="width:32px;height:32px;background:#2d7a4f;border-radius:.4rem;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.8rem;flex-shrink:0;">{{ strtoupper(substr($booking->guest_name,0,1)) }}</div>
                                    <span style="font-weight:600;font-size:.875rem;">{{ $booking->guest_name }}</span>
                                </div>
                            </td>
                            <td><span class="badge-modern" style="background:#dbeafe;color:#1e40af;">{{ $booking->room_number }}</span></td>
                            <td style="font-size:.8rem;">{{ $booking->check_in->format('M d, Y') }}</td>
                            <td style="font-size:.8rem;">{{ $booking->check_out->format('M d, Y') }}</td>
                            <td><span class="badge-modern" style="background:{{ $sc[$booking->status]??'#8392ab' }};color:#fff;font-size:.7rem;">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span></td>
                            <td>
                                @if($booking->bill)
                                    <strong style="font-size:.85rem;">₱{{ number_format($booking->bill->total_amount,2) }}</strong>
                                @else <span style="color:#94a3b8;font-size:.8rem;">—</span> @endif
                            </td>
                            <td>
                                @if($booking->bill)
                                    <span class="badge-modern" style="background:{{ $pc[$booking->bill->payment_status]??'#8392ab' }};color:#fff;font-size:.7rem;">{{ ucfirst($booking->bill->payment_status) }}</span>
                                @else <span style="color:#94a3b8;">—</span> @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" style="text-align:center;padding:2.5rem;color:#94a3b8;"><i class="fas fa-inbox" style="font-size:2.5rem;opacity:.2;display:block;margin-bottom:.75rem;"></i>No bookings found</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>{{-- end 60% --}}

    {{-- ══════════════════════════════════════════
         RIGHT — 40% — Supporting Info
    ══════════════════════════════════════════ --}}
    <div style="display:flex;flex-direction:column;gap:1.5rem;">

        {{-- Occupancy ring --}}
        <div class="card">
            <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-bed"></i> Occupancy — Today</h6></div>
            <div class="card-body" style="padding:1.5rem;text-align:center;">
                <div style="position:relative;width:160px;height:160px;margin:0 auto 1.25rem;">
                    <svg viewBox="0 0 200 200">
                        <circle cx="100" cy="100" r="80" fill="none" stroke="#e2e8f0" stroke-width="16"/>
                        <circle cx="100" cy="100" r="80" fill="none" stroke="#2d7a4f" stroke-width="16"
                                stroke-dasharray="{{ round($occupancyRate * 5.024) }} 502.4"
                                stroke-linecap="round"
                                transform="rotate(-90 100 100)"/>
                    </svg>
                    <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;">
                        <div style="color:#2d7a4f;font-size:2rem;font-weight:800;line-height:1;">{{ number_format($occupancyRate,0) }}%</div>
                        <div style="color:#64748b;font-size:.75rem;font-weight:600;">Occupied</div>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.5rem;text-align:center;">
                    @foreach([['Occupied',$occupiedRooms,'#2d7a4f'],['Available',$totalRooms-$occupiedRooms,'#3b82f6'],['Total',$totalRooms,'#94a3b8']] as [$lb,$vl,$cl])
                    <div style="background:#f8fafc;border-radius:.6rem;padding:.75rem .5rem;">
                        <div style="font-size:1.35rem;font-weight:800;color:{{ $cl }};">{{ $vl }}</div>
                        <div style="font-size:.72rem;color:#64748b;font-weight:600;">{{ $lb }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Today's activity --}}
        <div class="card">
            <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-calendar-day"></i> Today's Activity</h6></div>
            <div class="card-body" style="padding:1.25rem;display:flex;flex-direction:column;gap:.75rem;">
                @foreach([
                    ['sign-in-alt',  'Check-ins',  $todayCheckIns,                        '#3b82f6','#dbeafe'],
                    ['sign-out-alt', 'Check-outs', $todayCheckOuts,                       '#f59e0b','#fef3c7'],
                    ['peso-sign',    'Revenue',    '₱'.number_format($todayRevenue,2),    '#2d7a4f','#d1fae5'],
                ] as [$ic,$lb,$vl,$cl,$bg])
                <div style="display:flex;align-items:center;gap:1rem;background:{{ $bg }};border-radius:.75rem;padding:.875rem 1rem;">
                    <div style="width:38px;height:38px;background:{{ $cl }};border-radius:.5rem;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;">
                        <i class="fas fa-{{ $ic }}"></i>
                    </div>
                    <div style="flex:1;">
                        <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.04em;">{{ $lb }}</div>
                        <div style="font-size:1.3rem;font-weight:800;color:#1e293b;line-height:1.2;">{{ $vl }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Bills snapshot --}}
        <div class="card">
            <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-file-invoice-dollar"></i> Bills Snapshot</h6></div>
            <div class="card-body" style="padding:1.25rem;">
                @php
                $billTotal = $paidBills + $unpaidBills;
                $paidPct   = $billTotal > 0 ? round($paidBills/$billTotal*100) : 0;
                @endphp
                <div style="display:flex;justify-content:space-between;margin-bottom:.5rem;">
                    <span style="font-size:.8rem;color:#64748b;font-weight:600;">Paid</span>
                    <span style="font-size:.8rem;font-weight:700;color:#2d7a4f;">{{ $paidPct }}%</span>
                </div>
                <div style="height:8px;background:#e2e8f0;border-radius:999px;overflow:hidden;margin-bottom:1rem;">
                    <div style="height:100%;width:{{ $paidPct }}%;background:linear-gradient(90deg,#2d7a4f,#43a047);border-radius:999px;transition:width .6s;"></div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
                    <div style="background:#d1fae5;border-radius:.6rem;padding:.875rem;text-align:center;">
                        <div style="font-size:1.5rem;font-weight:800;color:#065f46;">{{ $paidBills }}</div>
                        <div style="font-size:.75rem;color:#047857;font-weight:600;">Paid</div>
                    </div>
                    <div style="background:#fee2e2;border-radius:.6rem;padding:.875rem;text-align:center;">
                        <div style="font-size:1.5rem;font-weight:800;color:#991b1b;">{{ $unpaidBills }}</div>
                        <div style="font-size:.75rem;color:#dc2626;font-weight:600;">Unpaid / Partial</div>
                    </div>
                </div>
            </div>
        </div>

    </div>{{-- end 40% --}}

</div>{{-- end 60/40 grid --}}

{{-- Modals --}}
<div id="dateRangeModal" class="modal-overlay">
    <div class="modal-box">
        <h3>Select Date Range</h3>
        <form id="dateRangeForm" method="GET">
            <div class="mb-3"><label class="form-label fw-semibold">From Date</label><input type="date" id="customFromDate" name="from_date" class="form-control" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">To Date</label><input type="date" id="customToDate" name="to_date" class="form-control" required></div>
            <div class="d-flex gap-2"><button type="submit" class="btn btn-primary flex-fill">Apply</button><button type="button" onclick="closeModal('dateRangeModal')" class="btn btn-secondary flex-fill">Cancel</button></div>
        </form>
    </div>
</div>

<div id="monthRangeModal" class="modal-overlay">
    <div class="modal-box">
        <h3>Select Month &amp; Year</h3>
        <form id="monthRangeForm" method="GET">
            <div class="mb-3"><label class="form-label fw-semibold">Month</label>
                <select id="customMonth" name="custom_month" class="form-control" required>
                    @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $i=>$m)
                    <option value="{{ $i+1 }}">{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3"><label class="form-label fw-semibold">Year</label><select id="customYear" name="custom_year" class="form-control" required></select></div>
            <div class="d-flex gap-2"><button type="submit" class="btn btn-primary flex-fill">Apply</button><button type="button" onclick="closeModal('monthRangeModal')" class="btn btn-secondary flex-fill">Cancel</button></div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
populateYearSelect('customYear');
document.getElementById('customMonth').value = new Date().getMonth() + 1;

function openCustomDateRange() {
    @if(request('day_from')) document.getElementById('customFromDate').value = '{{ request("day_from") }}'; @endif
    @if(request('day_to'))   document.getElementById('customToDate').value   = '{{ request("day_to") }}';   @endif
    openModal('dateRangeModal');
}
function openCustomMonthRange() {
    @if(request('custom_month')) document.getElementById('customMonth').value = '{{ request("custom_month") }}'; @endif
    @if(request('custom_year'))  document.getElementById('customYear').value  = '{{ request("custom_year") }}';  @endif
    openModal('monthRangeModal');
}
function clearMonthFilter() {
    const p = new URLSearchParams(window.location.search);
    let url = '{{ route("dashboard") }}';
    if (p.get('day_from') && p.get('day_to')) url += '?day_from=' + p.get('day_from') + '&day_to=' + p.get('day_to');
    window.location.href = url;
}
document.getElementById('dateRangeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const p = new URLSearchParams(window.location.search);
    let url = '?day_from=' + document.getElementById('customFromDate').value + '&day_to=' + document.getElementById('customToDate').value;
    if (p.get('custom_month')) url += '&custom_month=' + p.get('custom_month');
    if (p.get('custom_year'))  url += '&custom_year='  + p.get('custom_year');
    window.location.href = url;
});
document.getElementById('monthRangeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const p = new URLSearchParams(window.location.search);
    let url = '?custom_month=' + document.getElementById('customMonth').value + '&custom_year=' + document.getElementById('customYear').value;
    if (p.get('day_from')) url += '&day_from=' + p.get('day_from');
    if (p.get('day_to'))   url += '&day_to='   + p.get('day_to');
    window.location.href = url;
});
document.addEventListener('DOMContentLoaded', function() {
    if ({{ request()->hasAny(['date_from','date_to','status']) ? 'true' : 'false' }}) {
        document.getElementById('filterSection').style.display = 'block';
    }
});
</script>
@endpush
