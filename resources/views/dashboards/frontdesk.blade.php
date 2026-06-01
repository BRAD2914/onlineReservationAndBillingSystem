@extends('layouts.app')
@section('title', 'Front Desk Dashboard')
@section('page-title', 'Front Desk Dashboard')

{{-- Allow printing on this page --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.body.classList.add('print-allowed');

    // ── Shift-end print reminder ──────────────────────────────────
    const SHIFT_ENDS = { morning: 16, evening: 24, night: 8 };
    const WARN_MINUTES = 10;
    let reminderShown = false;

    function checkShiftEnd() {
        const now   = new Date();
        const h     = now.getHours();
        const m     = now.getMinutes();
        const totalMin = h * 60 + m;

        // Determine current shift end in minutes from midnight
        let endMin;
        if (h >= 8 && h < 16)       endMin = 16 * 60;   // morning ends 16:00
        else if (h >= 16)            endMin = 24 * 60;   // evening ends 24:00 (midnight)
        else                         endMin = 8 * 60;    // night ends 08:00

        const minutesLeft = endMin - totalMin;

        if (!reminderShown && minutesLeft > 0 && minutesLeft <= WARN_MINUTES) {
            reminderShown = true;
            showShiftEndReminder(minutesLeft);
        }

        // Reset flag once a new shift starts (minutesLeft resets to ~480)
        if (minutesLeft > WARN_MINUTES) reminderShown = false;
    }

    function showShiftEndReminder(minutesLeft) {
        // Remove any existing reminder
        const existing = document.getElementById('shiftEndReminder');
        if (existing) existing.remove();

        const banner = document.createElement('div');
        banner.id = 'shiftEndReminder';
        banner.style.cssText = `
            position:fixed;bottom:24px;right:24px;z-index:9999;
            background:linear-gradient(135deg,#f59e0b,#d97706);
            color:#fff;border-radius:12px;padding:16px 20px;
            box-shadow:0 8px 32px rgba(245,158,11,.4);
            max-width:320px;animation:slideInRight .3s ease;
        `;
        banner.innerHTML = `
            <div style="display:flex;align-items:flex-start;gap:12px;">
                <div style="width:40px;height:40px;background:rgba(255,255,255,.2);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.2rem;">⏰</div>
                <div style="flex:1;">
                    <div style="font-weight:800;font-size:.95rem;margin-bottom:4px;">Shift Ending in ${minutesLeft} min${minutesLeft !== 1 ? 's' : ''}!</div>
                    <div style="font-size:.8rem;opacity:.9;margin-bottom:12px;line-height:1.4;">Please print your shift report before the shift ends.</div>
                    <div style="display:flex;gap:8px;">
                        <button onclick="printDashboard()" style="background:#fff;color:#d97706;border:none;border-radius:7px;padding:7px 14px;font-size:.8rem;font-weight:700;cursor:pointer;flex:1;">
                            🖨️ Print Now
                        </button>
                        <button onclick="document.getElementById('shiftEndReminder').remove()" style="background:rgba(255,255,255,.2);color:#fff;border:none;border-radius:7px;padding:7px 10px;font-size:.8rem;cursor:pointer;">
                            Dismiss
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(banner);

        // Auto-dismiss after 2 minutes
        setTimeout(() => { if (banner.parentNode) banner.remove(); }, 120000);

        // Also play a subtle browser notification if permitted
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification('Shift Ending Soon', {
                body: `Your shift ends in ${minutesLeft} minute${minutesLeft !== 1 ? 's' : ''}. Please print your shift report.`,
                icon: '/favicon.ico',
            });
        }
    }

    // Check immediately and then every 60 seconds
    checkShiftEnd();
    setInterval(checkShiftEnd, 60000);

    // Request notification permission on load (non-blocking)
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }
});

window.addEventListener('beforeprint', function () {
    document.body.classList.add('print-allowed');
    const area = document.getElementById('printArea');
    if (area) area.style.display = 'block';
});

window.addEventListener('afterprint', function () {
    const area = document.getElementById('printArea');
    if (area) area.style.display = 'none';
});
</script>
@endpush

@section('content')

{{-- Header --}}
<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);flex-wrap:wrap;gap:1rem;">
    <div>
        <h3><i class="fas fa-concierge-bell"></i> Front Desk Operations</h3>
        <p>{{ now()->format('l, F d, Y') }}</p>
    </div>
    <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
        <div style="position:relative;">
            <i class="fas fa-search" style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.6);font-size:.85rem;pointer-events:none;"></i>
            <input type="text" id="searchInput" placeholder="Search guest, room..."
                   style="background:rgba(255,255,255,.15);border:1.5px solid rgba(255,255,255,.3);border-radius:.5rem;padding:.45rem .75rem .45rem 2.1rem;color:#fff;font-size:.85rem;width:220px;outline:none;"
                   oninput="liveSearch(this.value)">
        </div>
        <a href="{{ route('bookings.create') }}" class="btn btn-light btn-sm"><i class="fas fa-plus"></i> New Booking</a>
        <a href="{{ route('rooming-chart.index') }}" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;border:2px solid rgba(255,255,255,.3);"><i class="fas fa-th"></i> Chart</a>
        <button onclick="printDashboard()" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;border:2px solid rgba(255,255,255,.3);"><i class="fas fa-print"></i> Print</button>
        <button onclick="window.location.reload()" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;border:2px solid rgba(255,255,255,.3);"><i class="fas fa-sync"></i></button>
    </div>
</div>

{{-- Today stats --}}
<div class="stat-grid stat-grid-4" style="margin-bottom:1.5rem;">
    @php
    $fdStats = [
        ['sign-in-alt', 'Check-Ins Today',    $todayCheckIns->count(),                        '#3b82f6', 'TODAY',  'check-in'],
        ['sign-out-alt','Check-Outs Today',   $todayCheckOuts->count(),                       '#f59e0b', 'TODAY',  'check-out'],
        ['bed',         'Guests In-House',    $bookings->where('status','checked_in')->count(),'#2d7a4f', 'ACTIVE', 'checked_in'],
        ['calendar-alt','Total Bookings',     $bookings->count(),                             '#8b5cf6', 'ALL',    'all'],
    ];
    @endphp
    @foreach($fdStats as [$icon,$label,$val,$color,$tag,$filter])
    <div class="stat-card" style="border-left:4px solid {{ $color }};cursor:pointer;" onclick="filterByStatus('{{ $filter }}')">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.875rem;">
            <div class="stat-icon" style="background:{{ $color }};color:#fff;margin-bottom:0;"><i class="fas fa-{{ $icon }}"></i></div>
            <span class="badge-modern" style="background:{{ $color }}20;color:{{ $color }};">{{ $tag }}</span>
        </div>
        <div class="stat-value lg" style="color:#1e293b;">{{ $val }}</div>
        <div class="stat-label">{{ $label }}</div>
    </div>
    @endforeach
</div>

{{-- Shift indicator (auto-detected, read-only) --}}
<div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem;padding:.75rem 1.25rem;background:#fff;border-radius:.75rem;border-left:4px solid {{ $shiftColor }};box-shadow:0 1px 4px rgba(0,0,0,.06);">
    <i class="fas fa-clock" style="color:{{ $shiftColor }};font-size:1.1rem;"></i>
    <span style="font-weight:700;color:#1e293b;font-size:.9rem;">{{ $shiftLabel }}</span>
    <span style="font-size:.78rem;color:#64748b;">· Stats reset each shift automatically</span>
    <span style="margin-left:auto;font-size:.78rem;color:#94a3b8;">{{ now()->format('h:i A') }}</span>
</div>

{{-- Shift revenue cards --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.25rem;">

    {{-- Amenity Revenue --}}
    <div style="background:linear-gradient(135deg,#1a5c38,#0d3d22);border-radius:12px;padding:1.25rem;box-shadow:0 4px 16px rgba(26,92,56,.3);">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.75rem;">
            <span style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(255,255,255,.65);">Amenity Revenue</span>
            <div style="width:34px;height:34px;background:rgba(255,255,255,.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-star" style="color:#fff;font-size:.85rem;"></i>
            </div>
        </div>
        <div style="font-size:1.5rem;font-weight:800;color:#fff;line-height:1;">₱{{ number_format($amenityRevenue, 2) }}</div>
        <div style="font-size:.72rem;color:rgba(255,255,255,.55);margin-top:.35rem;">This shift</div>
    </div>

    {{-- Service Revenue --}}
    <div style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);border-radius:12px;padding:1.25rem;box-shadow:0 4px 16px rgba(45,122,79,.3);">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.75rem;">
            <span style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(255,255,255,.65);">Service Revenue</span>
            <div style="width:34px;height:34px;background:rgba(255,255,255,.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-concierge-bell" style="color:#fff;font-size:.85rem;"></i>
            </div>
        </div>
        <div style="font-size:1.5rem;font-weight:800;color:#fff;line-height:1;">₱{{ number_format($serviceRevenue, 2) }}</div>
        <div style="font-size:.72rem;color:rgba(255,255,255,.55);margin-top:.35rem;">This shift</div>
    </div>

    {{-- Shift Bookings --}}
    <div style="background:#fff;border-radius:12px;padding:1.25rem;box-shadow:0 2px 12px rgba(0,0,0,.07);border:1.5px solid #e2e8f0;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.75rem;">
            <span style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Shift Bookings</span>
            <div style="width:34px;height:34px;background:linear-gradient(135deg,#1e40af,#1d4ed8);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-calendar-check" style="color:#fff;font-size:.85rem;"></i>
            </div>
        </div>
        <div style="font-size:2rem;font-weight:800;color:#1e293b;line-height:1;">{{ $shiftBookings->count() }}</div>
        <div style="font-size:.72rem;color:#94a3b8;margin-top:.35rem;">Created this shift</div>
        <div style="margin-top:.75rem;display:flex;gap:.4rem;flex-wrap:wrap;">
            @php $pending=$shiftBookings->where('status','pending')->count(); $confirmed=$shiftBookings->where('status','confirmed')->count(); @endphp
            @if($pending)<span style="background:#fff8e1;color:#856404;font-size:.65rem;font-weight:700;padding:2px 7px;border-radius:20px;">{{ $pending }} Pending</span>@endif
            @if($confirmed)<span style="background:#dbeafe;color:#1e40af;font-size:.65rem;font-weight:700;padding:2px 7px;border-radius:20px;">{{ $confirmed }} Confirmed</span>@endif
        </div>
    </div>

    {{-- Shift Revenue --}}
    @php
        $carriedSettled = $settledCarriedBills->sum('shift_paid_amount');
        $totalShiftCollected = $shiftRevenue; // already includes carried payments since it's based on verified_at
    @endphp
    <div style="background:#fff;border-radius:12px;padding:1.25rem;box-shadow:0 2px 12px rgba(0,0,0,.07);border:1.5px solid #e2e8f0;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.75rem;">
            <span style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Shift Revenue</span>
            <div style="width:34px;height:34px;background:linear-gradient(135deg,#7c3aed,#6d28d9);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-peso-sign" style="color:#fff;font-size:.85rem;"></i>
            </div>
        </div>
        <div style="font-size:1.5rem;font-weight:800;color:#1e293b;line-height:1;">₱{{ number_format($totalShiftCollected, 2) }}</div>
        <div style="font-size:.72rem;color:#94a3b8;margin-top:.35rem;">Total collected this shift</div>

        {{-- Breakdown: new bills vs carried --}}
        @if($carriedSettled > 0)
        <div style="margin-top:.75rem;padding-top:.75rem;border-top:1px solid #f1f5f9;">
            <div style="display:flex;justify-content:space-between;font-size:.75rem;margin-bottom:.3rem;">
                <span style="color:#64748b;">New bills</span>
                <span style="font-weight:700;color:#7c3aed;">₱{{ number_format($totalShiftCollected - $carriedSettled, 2) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:.75rem;margin-bottom:.3rem;">
                <span style="color:#64748b;">Carried over</span>
                <span style="font-weight:700;color:#2d7a4f;">₱{{ number_format($carriedSettled, 2) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:.75rem;padding-top:.3rem;border-top:1px solid #f1f5f9;">
                <span style="color:#64748b;">Today total</span>
                <span style="font-weight:700;color:#1e40af;">₱{{ number_format($todayRevenue, 2) }}</span>
            </div>
        </div>
        @else
        <div style="margin-top:.75rem;padding-top:.75rem;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;font-size:.75rem;">
            <span style="color:#64748b;">Today total</span>
            <span style="font-weight:700;color:#2d7a4f;">₱{{ number_format($todayRevenue, 2) }}</span>
        </div>
        @endif
    </div>

</div>

{{-- Shift summary cards --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.75rem;">
    {{-- Booking breakdown --}}
    <div class="card">
        <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
            <h6><i class="fas fa-chart-bar me-2"></i>Shift Booking Summary</h6>
        </div>
        <div class="card-body" style="padding:1.25rem;">
            @php
            $shiftStatuses = [
                ['Pending',    '#f59e0b', $shiftBookings->where('status','pending')->count()],
                ['Confirmed',  '#3b82f6', $shiftBookings->where('status','confirmed')->count()],
                ['Checked In', '#2d7a4f', $shiftBookings->where('status','checked_in')->count()],
                ['Cancelled',  '#ef4444', $shiftBookings->where('status','cancelled')->count()],
            ];
            $total = $shiftBookings->count();
            @endphp
            @foreach($shiftStatuses as [$label,$color,$count])
            <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.75rem;">
                <div style="width:8px;height:8px;border-radius:50%;background:{{ $color }};flex-shrink:0;"></div>
                <span style="flex:1;font-size:.875rem;color:#344767;">{{ $label }}</span>
                <span style="font-weight:700;color:#1e293b;font-size:.875rem;min-width:24px;text-align:right;">{{ $count }}</span>
                <div style="width:80px;background:#f1f5f9;border-radius:99px;height:5px;overflow:hidden;">
                    <div style="width:{{ $total>0 ? round(($count/$total)*100) : 0 }}%;height:100%;background:{{ $color }};border-radius:99px;"></div>
                </div>
            </div>
            @endforeach
            <div style="padding-top:.75rem;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;font-size:.8rem;color:#64748b;">
                <span>Total this shift</span>
                <strong style="color:#1e293b;">{{ $total }}</strong>
            </div>
        </div>
    </div>

    {{-- Revenue summary --}}
    <div class="card">
        <div class="card-grad-header" style="background:linear-gradient(135deg,#344767,#1e293b);">
            <h6><i class="fas fa-peso-sign me-2"></i>Revenue Summary</h6>
        </div>
        <div class="card-body" style="padding:1.25rem;">
            @foreach([
                ['This Shift',  $shiftRevenue,  '#7c3aed'],
                ['Today Total', $todayRevenue,  '#2d7a4f'],
                ['All Time',    $totalRevenue,  '#1e40af'],
            ] as [$label,$amount,$color])
            <div style="display:flex;justify-content:space-between;align-items:center;padding:.625rem 0;border-bottom:1px solid #f1f5f9;">
                <span style="font-size:.875rem;color:#64748b;">{{ $label }}</span>
                <span style="font-weight:700;color:{{ $color }};font-size:.9rem;">₱{{ number_format($amount,2) }}</span>
            </div>
            @endforeach

            {{-- Payment method breakdown --}}
            @if(!empty($shiftPaymentBreakdown))
            <div style="margin-top:.875rem;padding-top:.875rem;border-top:1px solid #f1f5f9;">
                <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;margin-bottom:.6rem;">
                    <i class="fas fa-credit-card me-1"></i> Breakdown by Method
                </div>
                @php
                $methodIcons = [
                    'gcash'         => ['fa-mobile-alt',  '#0070f3', '#e0f0ff'],
                    'maya'          => ['fa-wallet',       '#00b14f', '#e0f7ea'],
                    'paymaya'       => ['fa-wallet',       '#00b14f', '#e0f7ea'],
                    'cash'          => ['fa-money-bill',   '#2d7a4f', '#f0fdf4'],
                    'bank transfer' => ['fa-university',   '#7c3aed', '#f3e8ff'],
                    'bank_transfer' => ['fa-university',   '#7c3aed', '#f3e8ff'],
                ];
                @endphp
                @foreach($shiftPaymentBreakdown as $method => $amount)
                @php
                    $key = strtolower($method);
                    [$mIcon, $mColor, $mBg] = $methodIcons[$key] ?? ['fa-credit-card', '#64748b', '#f1f5f9'];
                    $pct = $shiftRevenue > 0 ? round(($amount / $shiftRevenue) * 100) : 0;
                @endphp
                <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:.5rem;">
                    <div style="width:28px;height:28px;background:{{ $mBg }};border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas {{ $mIcon }}" style="color:{{ $mColor }};font-size:.75rem;"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.2rem;">
                            <span style="font-size:.8rem;color:#344767;font-weight:600;">{{ $method }}</span>
                            <span style="font-size:.8rem;font-weight:700;color:{{ $mColor }};">₱{{ number_format($amount,2) }}</span>
                        </div>
                        <div style="background:#f1f5f9;border-radius:99px;height:4px;overflow:hidden;">
                            <div style="width:{{ $pct }}%;height:100%;background:{{ $mColor }};border-radius:99px;transition:width .3s;"></div>
                        </div>
                    </div>
                    <span style="font-size:.7rem;color:#94a3b8;min-width:28px;text-align:right;">{{ $pct }}%</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Bookings Table — This Shift / All tabs --}}
<div class="card" style="overflow:hidden;margin-bottom:1.5rem;">
    <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);">
        <div style="display:flex;align-items:center;gap:.75rem;">
            <h6 style="margin:0;"><i class="fas fa-calendar-check me-2"></i>Bookings</h6>
            <div style="display:flex;gap:.3rem;">
                <button onclick="switchTab('shift')" id="tab-shift"
                        style="padding:.25rem .75rem;border-radius:.4rem;font-size:.75rem;font-weight:600;border:1.5px solid rgba(255,255,255,.4);background:rgba(255,255,255,.25);color:#fff;cursor:pointer;">
                    This Shift <span style="background:rgba(255,255,255,.2);border-radius:99px;padding:1px 6px;font-size:.65rem;">{{ $shiftBookings->count() }}</span>
                </button>
                <button onclick="switchTab('all')" id="tab-all"
                        style="padding:.25rem .75rem;border-radius:.4rem;font-size:.75rem;font-weight:600;border:1.5px solid rgba(255,255,255,.4);background:transparent;color:#fff;cursor:pointer;">
                    All <span style="background:rgba(255,255,255,.2);border-radius:99px;padding:1px 6px;font-size:.65rem;">{{ $bookings->count() }}</span>
                </button>
            </div>
        </div>
        <button onclick="exportTable('bookingsTable','frontdesk-bookings')" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;border:2px solid rgba(255,255,255,.3);"><i class="fas fa-file-excel"></i> Export</button>
    </div>
    <div class="card-body p-0">
        <div style="overflow-x:auto;">
            <table class="table table-modern mb-0" id="bookingsTable">
                <thead><tr><th>ID</th><th>Guest</th><th>Room</th><th>Check In</th><th>Check Out</th><th>Status</th><th>Bill</th><th>Actions</th></tr></thead>
                <tbody>
                @php
                    $sc=['pending'=>['#fef3c7','#92400e'],'confirmed'=>['#dbeafe','#1e40af'],'checked_in'=>['#d1fae5','#065f46'],'checked_out'=>['#f1f5f9','#475569'],'cancelled'=>['#fee2e2','#991b1b']];
                    $pc=['paid'=>['#d1fae5','#065f46'],'partial'=>['#fef3c7','#92400e'],'unpaid'=>['#fee2e2','#991b1b']];
                    $allRows = $bookings->merge($shiftBookings)->unique('id');
                    $shiftIds = $shiftBookings->pluck('id')->toArray();
                @endphp
                @forelse($allRows->take(30) as $booking)
                @php [$sbg,$stxt]=$sc[$booking->status]??['#f1f5f9','#64748b']; @endphp
                <tr data-status="{{ $booking->status }}"
                    data-guest="{{ strtolower($booking->guest_name) }}"
                    data-room="{{ strtolower($booking->room_number ?? '') }}"
                    data-shift="{{ in_array($booking->id, $shiftIds) ? '1' : '0' }}">
                    <td>
                        <strong style="color:#2d7a4f;">#{{ $booking->id }}</strong>
                        @if(in_array($booking->id, $shiftIds))
                        <span style="background:#f0fdf4;color:#2d7a4f;font-size:.6rem;font-weight:700;padding:1px 5px;border-radius:4px;margin-left:3px;">SHIFT</span>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600;color:#1e293b;">{{ $booking->guest_name }}</div>
                        @if($booking->guest)<div style="font-size:.72rem;color:#64748b;">{{ $booking->guest->email }}</div>@endif
                    </td>
                    <td><span class="badge-modern" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed);color:#fff;">{{ $booking->room_number ?? '—' }}</span></td>
                    <td><div style="font-weight:600;">{{ $booking->check_in->format('M d, Y') }}</div><div style="font-size:.72rem;color:#64748b;">{{ $booking->check_in->format('g:i A') }}</div></td>
                    <td><div style="font-weight:600;">{{ $booking->check_out->format('M d, Y') }}</div><div style="font-size:.72rem;color:#64748b;">{{ $booking->check_out->format('g:i A') }}</div></td>
                    <td><span class="badge-modern" style="background:{{ $sbg }};color:{{ $stxt }};">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span></td>
                    <td>
                        @if($booking->bill)
                            @php [$pbg,$ptxt]=$pc[$booking->bill->payment_status]??['#f1f5f9','#64748b']; @endphp
                            <div style="font-weight:700;font-size:.875rem;">₱{{ number_format($booking->bill->total_amount,2) }}</div>
                            <span class="badge-modern" style="background:{{ $pbg }};color:{{ $ptxt }};font-size:.65rem;">{{ ucfirst($booking->bill->payment_status) }}</span>
                        @else <span style="color:#94a3b8;font-style:italic;font-size:.8rem;">No bill</span> @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:.4rem;">
                            @if($booking->bill)
                                <a href="{{ route('bills.show', $booking->bill) }}" class="btn btn-primary btn-sm" title="View Bill"><i class="fas fa-file-invoice"></i></a>
                            @else
                                <a href="{{ route('bills.create', ['booking_id'=>$booking->id]) }}" class="btn btn-sm" style="background:#8b5cf6;color:#fff;" title="Create Bill"><i class="fas fa-plus"></i></a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:3rem;color:#94a3b8;">No bookings found</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Carried balance alert --}}
@if($carriedBalance > 0)
<div style="display:flex;align-items:center;gap:.875rem;margin-bottom:1rem;padding:.875rem 1.25rem;background:#fff8e1;border-radius:.75rem;border-left:4px solid #f59e0b;box-shadow:0 1px 4px rgba(0,0,0,.06);">
    <i class="fas fa-exclamation-triangle" style="color:#f59e0b;font-size:1.1rem;flex-shrink:0;"></i>
    <div style="flex:1;">
        <div style="font-weight:700;color:#92400e;font-size:.875rem;">Outstanding Balance from Previous Shift</div>
        <div style="font-size:.78rem;color:#78350f;margin-top:.2rem;">
            {{ $carriedCount }} bill{{ $carriedCount > 1 ? 's' : '' }} with unpaid/partial balance totalling
            <strong>₱{{ number_format($carriedBalance, 2) }}</strong> — please follow up with guests.
        </div>
    </div>
    <a href="{{ route('bills.index', ['status' => 'partial']) }}" style="font-size:.78rem;font-weight:600;color:#92400e;text-decoration:none;white-space:nowrap;">
        View Bills <i class="fas fa-arrow-right"></i>
    </a>
</div>
@endif

{{-- Settled carried-over bills --}}
@if($settledCarriedBills->count())
<div class="card" style="overflow:hidden;margin-bottom:1.5rem;border-left:4px solid #2d7a4f;">
    <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
        <h6><i class="fas fa-check-circle me-2"></i>Carried Bills Settled This Shift
            <span style="background:rgba(255,255,255,.15);border-radius:99px;padding:2px 8px;font-size:.7rem;margin-left:.5rem;">{{ $settledCarriedBills->count() }}</span>
        </h6>
        <span style="font-size:.8rem;color:rgba(255,255,255,.8);">
            Collected: <strong style="color:#fff;">₱{{ number_format($settledCarriedBills->sum('shift_paid_amount'),2) }}</strong>
        </span>
    </div>
    <div class="card-body p-0">
        <div style="overflow-x:auto;">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Bill #</th>
                        <th>Guest</th>
                        <th>Room</th>
                        <th style="text-align:right;">Bill Total</th>
                        <th style="text-align:right;">Paid This Shift</th>
                        <th style="text-align:right;">Remaining</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($settledCarriedBills as $bill)
                @php
                    $pc = ['paid'=>['#d1fae5','#065f46'],'partial'=>['#fef3c7','#92400e'],'unpaid'=>['#fee2e2','#991b1b']];
                    [$pbg,$ptxt] = $pc[$bill->payment_status] ?? ['#f1f5f9','#64748b'];
                    $remaining = max(0, $bill->total_amount - $bill->paid_amount);
                @endphp
                <tr>
                    <td><strong style="color:#2d7a4f;">#{{ $bill->id }}</strong></td>
                    <td>
                        <div style="font-weight:600;color:#1e293b;font-size:.875rem;">{{ $bill->booking?->guest_name ?? '—' }}</div>
                        <div style="font-size:.7rem;color:#64748b;">From previous shift</div>
                    </td>
                    <td><span class="badge-modern" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed);color:#fff;">{{ $bill->booking?->room_number ?? '—' }}</span></td>
                    <td style="text-align:right;font-weight:700;">₱{{ number_format($bill->total_amount,2) }}</td>
                    <td style="text-align:right;font-weight:700;color:#2d7a4f;">₱{{ number_format($bill->shift_paid_amount,2) }}</td>
                    <td style="text-align:right;font-weight:700;color:{{ $remaining > 0 ? '#dc2626' : '#2d7a4f' }};">
                        {{ $remaining > 0 ? '₱'.number_format($remaining,2) : '✓ Settled' }}
                    </td>
                    <td><span class="badge-modern" style="background:{{ $pbg }};color:{{ $ptxt }};">{{ ucfirst($bill->payment_status) }}</span></td>
                    <td><a href="{{ route('bills.show', $bill) }}" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a></td>
                </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:#f0fdf4;">
                        <td colspan="4" style="text-align:right;font-size:.8rem;color:#2d7a4f;font-weight:700;">Shift Collection from Carried Bills</td>
                        <td style="text-align:right;font-weight:800;color:#2d7a4f;">₱{{ number_format($settledCarriedBills->sum('shift_paid_amount'),2) }}</td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endif

{{-- Shift Bills --}}
@if($shiftBills->count())
<div class="card" style="overflow:hidden;margin-bottom:1.5rem;">
    <div class="card-grad-header" style="background:linear-gradient(135deg,#344767,#1e293b);">
        <h6><i class="fas fa-file-invoice-dollar me-2"></i>Bills This Shift
            <span style="background:rgba(255,255,255,.15);border-radius:99px;padding:2px 8px;font-size:.7rem;margin-left:.5rem;">{{ $shiftBills->count() }}</span>
        </h6>
        <span style="font-size:.8rem;color:rgba(255,255,255,.7);">Collected: <strong style="color:#fff;">₱{{ number_format($shiftRevenue,2) }}</strong></span>
    </div>
    <div class="card-body p-0">
        <div style="overflow-x:auto;">
            <table class="table table-modern mb-0">
                <thead><tr><th>Bill #</th><th>Guest</th><th>Room</th><th style="text-align:right;">Total</th><th style="text-align:right;">Paid</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                @foreach($shiftBills->take(15) as $bill)
                @php [$pbg,$ptxt]=$pc[$bill->payment_status]??['#f1f5f9','#64748b']; @endphp
                <tr>
                    <td><strong style="color:#344767;">#{{ $bill->id }}</strong></td>
                    <td>
                        <div style="font-weight:600;color:#1e293b;font-size:.875rem;">{{ $bill->booking?->guest_name ?? '—' }}</div>
                        <div style="font-size:.72rem;color:#64748b;">{{ $bill->created_at->format('g:i A') }}</div>
                    </td>
                    <td><span class="badge-modern" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed);color:#fff;">{{ $bill->booking?->room_number ?? '—' }}</span></td>
                    <td style="text-align:right;font-weight:700;">₱{{ number_format($bill->total_amount,2) }}</td>
                    <td style="text-align:right;font-weight:700;color:#2d7a4f;">₱{{ number_format($bill->paid_amount,2) }}</td>
                    <td><span class="badge-modern" style="background:{{ $pbg }};color:{{ $ptxt }};">{{ ucfirst($bill->payment_status) }}</span></td>
                    <td><a href="{{ route('bills.show', $bill) }}" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a></td>
                </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:#f8fafc;">
                        <td colspan="3" style="text-align:right;font-size:.8rem;color:#64748b;font-weight:600;">Shift Totals</td>
                        <td style="text-align:right;font-weight:700;">₱{{ number_format($shiftBills->sum('total_amount'),2) }}</td>
                        <td style="text-align:right;font-weight:700;color:#2d7a4f;">₱{{ number_format($shiftRevenue,2) }}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<style>
@keyframes slideInRight {
    from { transform: translateX(120%); opacity: 0; }
    to   { transform: translateX(0);    opacity: 1; }
}
@media print {
    @page { size: A4 landscape; margin: 1cm 1.5cm; }

    /* Hide everything except the printable area */
    body > *:not(#printArea) { display: none !important; }
    #printArea { display: block !important; }

    /* Reset layout for print */
    .no-print, .dash-header, nav, aside, .sidebar, header { display: none !important; }

    .print-header {
        display: flex !important;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 2px solid #2d7a4f;
        padding-bottom: .5cm;
        margin-bottom: .5cm;
    }
    .print-header h1 { font-size: 14pt; color: #1a5c38; margin: 0 0 3px; }
    .print-header p  { font-size: 8pt; color: #666; margin: 0; }
    .print-header .print-meta { text-align: right; font-size: 8pt; color: #666; }

    /* Stat grid — 4 columns */
    .print-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: .3cm; margin-bottom: .4cm; }
    .print-stat-box { border: 1px solid #e2e8f0; border-radius: 4px; padding: .3cm .4cm; }
    .print-stat-box .label { font-size: 7pt; color: #888; text-transform: uppercase; letter-spacing: .5px; }
    .print-stat-box .value { font-size: 16pt; font-weight: 800; color: #1e293b; }
    .print-stat-box .sub   { font-size: 7pt; color: #aaa; }

    /* Shift revenue — 4 columns */
    .print-shift-row { display: grid; grid-template-columns: repeat(4,1fr); gap: .3cm; margin-bottom: .4cm; }
    .print-shift-box { border: 1px solid #e2e8f0; border-radius: 4px; padding: .3cm .4cm; }
    .print-shift-box .label { font-size: 7pt; color: #888; text-transform: uppercase; }
    .print-shift-box .value { font-size: 13pt; font-weight: 800; color: #1a5c38; }

    /* Summary row */
    .print-summary-row { display: grid; grid-template-columns: 1fr 1fr; gap: .3cm; margin-bottom: .4cm; }
    .print-summary-box { border: 1px solid #e2e8f0; border-radius: 4px; padding: .3cm .4cm; }
    .print-summary-box h3 { font-size: 8pt; font-weight: 700; color: #1a5c38; text-transform: uppercase; margin: 0 0 .2cm; border-bottom: 1px solid #e2e8f0; padding-bottom: .15cm; }
    .print-summary-row table { width: 100%; border-collapse: collapse; font-size: 8pt; }
    .print-summary-row td { padding: 2px 4px; }
    .print-summary-row td:last-child { text-align: right; font-weight: 700; }

    /* Tables */
    .print-table { width: 100%; border-collapse: collapse; font-size: 8pt; margin-bottom: .4cm; }
    .print-table th { background: #2d7a4f; color: #fff; padding: 4px 6px; text-align: left; font-size: 7pt; text-transform: uppercase; }
    .print-table td { padding: 4px 6px; border-bottom: 1px solid #f0f2f5; }
    .print-table tr:nth-child(even) td { background: #f8fafc; }
    .print-table tfoot td { font-weight: 700; border-top: 2px solid #2d7a4f; background: #f0fdf4; }

    .print-section-title { font-size: 9pt; font-weight: 700; color: #1a5c38; text-transform: uppercase; letter-spacing: .5px; margin: .3cm 0 .15cm; border-left: 3px solid #2d7a4f; padding-left: .2cm; }

    .print-footer { margin-top: .5cm; padding-top: .3cm; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; font-size: 7pt; color: #aaa; }
    .print-sig { display: flex; gap: 1.5cm; margin-top: .5cm; }
    .print-sig-block { flex: 1; }
    .print-sig-line { border-bottom: 1px solid #333; margin-bottom: .1cm; height: .6cm; }
    .print-sig-name { font-size: 8pt; font-weight: 700; }
    .print-sig-role { font-size: 7pt; color: #666; }
}
</style>

{{-- Hidden print area --}}
<div id="printArea" style="display:none;">
    <div class="print-header">
        <div>
            <h1>Casa Rafael Business Inn &amp; Events Place</h1>
            <p>Front Desk Shift Report &nbsp;·&nbsp; {{ $shiftLabel }}</p>
        </div>
        <div class="print-meta">
            <div><strong>Printed by:</strong> {{ auth()->user()->name ?? '—' }}</div>
            <div><strong>Date:</strong> {{ now()->format('F d, Y') }}</div>
            <div><strong>Time:</strong> {{ now()->format('h:i A') }}</div>
        </div>
    </div>

    {{-- Today stats --}}
    <div class="print-stats">
        <div class="print-stat-box">
            <div class="label">Check-Ins Today</div>
            <div class="value">{{ $todayCheckIns->count() }}</div>
        </div>
        <div class="print-stat-box">
            <div class="label">Check-Outs Today</div>
            <div class="value">{{ $todayCheckOuts->count() }}</div>
        </div>
        <div class="print-stat-box">
            <div class="label">Guests In-House</div>
            <div class="value">{{ $bookings->where('status','checked_in')->count() }}</div>
        </div>
        <div class="print-stat-box">
            <div class="label">Total Bookings</div>
            <div class="value">{{ $bookings->count() }}</div>
        </div>
    </div>

    {{-- Shift revenue --}}
    <div class="print-shift-row">
        <div class="print-shift-box">
            <div class="label">Amenity Revenue</div>
            <div class="value">₱{{ number_format($amenityRevenue,2) }}</div>
            <div class="sub">This shift</div>
        </div>
        <div class="print-shift-box">
            <div class="label">Service Revenue</div>
            <div class="value">₱{{ number_format($serviceRevenue,2) }}</div>
            <div class="sub">This shift</div>
        </div>
        <div class="print-shift-box">
            <div class="label">Shift Bookings</div>
            <div class="value">{{ $shiftBookings->count() }}</div>
            <div class="sub">Created this shift</div>
        </div>
        <div class="print-shift-box">
            <div class="label">Shift Revenue</div>
            <div class="value">₱{{ number_format($shiftRevenue,2) }}</div>
            <div class="sub">Today: ₱{{ number_format($todayRevenue,2) }}</div>
        </div>
    </div>

    {{-- Summary --}}
    <div class="print-summary-row">
        <div class="print-summary-box">
            <h3>Shift Booking Summary</h3>
            <table>
                @foreach([['Pending','#f59e0b',$shiftBookings->where('status','pending')->count()],['Confirmed','#3b82f6',$shiftBookings->where('status','confirmed')->count()],['Checked In','#2d7a4f',$shiftBookings->where('status','checked_in')->count()],['Cancelled','#ef4444',$shiftBookings->where('status','cancelled')->count()]] as [$l,$c,$n])
                <tr><td>{{ $l }}</td><td>{{ $n }}</td></tr>
                @endforeach
                <tr style="border-top:1px solid #e2e8f0;"><td><strong>Total</strong></td><td><strong>{{ $shiftBookings->count() }}</strong></td></tr>
            </table>
        </div>
        <div class="print-summary-box">
            <h3>Revenue Summary</h3>
            <table>
                <tr><td>This Shift</td><td>₱{{ number_format($shiftRevenue,2) }}</td></tr>
                <tr><td>Today Total</td><td>₱{{ number_format($todayRevenue,2) }}</td></tr>
                <tr><td>All Time</td><td>₱{{ number_format($totalRevenue,2) }}</td></tr>
                @if(!empty($shiftPaymentBreakdown))
                <tr><td colspan="2" style="padding-top:4px;font-size:7pt;color:#888;text-transform:uppercase;letter-spacing:.5px;">By Method</td></tr>
                @foreach($shiftPaymentBreakdown as $method => $amount)
                <tr><td style="padding-left:8px;">{{ $method }}</td><td>₱{{ number_format($amount,2) }}</td></tr>
                @endforeach
                @endif
            </table>
        </div>
    </div>

    {{-- Bookings this shift --}}
    @if($shiftBookings->count())
    <div class="print-section-title">Bookings This Shift</div>
    <table class="print-table">
        <thead><tr><th>#</th><th>Guest</th><th>Room</th><th>Check In</th><th>Check Out</th><th>Status</th><th>Bill Total</th><th>Payment</th></tr></thead>
        <tbody>
        @foreach($shiftBookings as $b)
        <tr>
            <td>#{{ $b->id }}</td>
            <td>{{ $b->guest_name }}</td>
            <td>{{ $b->room_number ?? '—' }}</td>
            <td>{{ $b->check_in->format('M d, Y') }}</td>
            <td>{{ $b->check_out->format('M d, Y') }}</td>
            <td>{{ ucfirst(str_replace('_',' ',$b->status)) }}</td>
            <td>{{ $b->bill ? '₱'.number_format($b->bill->total_amount,2) : '—' }}</td>
            <td>{{ $b->bill ? ucfirst($b->bill->payment_status) : '—' }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @endif

    {{-- Bills this shift --}}
    @if($shiftBills->count())
    <div class="print-section-title">Bills This Shift</div>
    <table class="print-table">
        <thead><tr><th>Bill #</th><th>Guest</th><th>Room</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($shiftBills as $bill)
        <tr>
            <td>#{{ $bill->id }}</td>
            <td>{{ $bill->booking?->guest_name ?? '—' }}</td>
            <td>{{ $bill->booking?->room_number ?? '—' }}</td>
            <td>₱{{ number_format($bill->total_amount,2) }}</td>
            <td>₱{{ number_format($bill->paid_amount,2) }}</td>
            <td>₱{{ number_format(max(0,$bill->total_amount-$bill->paid_amount),2) }}</td>
            <td>{{ ucfirst($bill->payment_status) }}</td>
        </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">Totals</td>
                <td>₱{{ number_format($shiftBills->sum('total_amount'),2) }}</td>
                <td>₱{{ number_format($shiftRevenue,2) }}</td>
                <td>₱{{ number_format($shiftBills->sum(fn($b)=>max(0,$b->total_amount-$b->paid_amount)),2) }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    @endif

    <div class="print-sig">
        <div class="print-sig-block">
            <div class="print-sig-line"></div>
            <div class="print-sig-name">{{ auth()->user()->name ?? 'Front Desk Officer' }}</div>
            <div class="print-sig-role">Front Desk · Prepared by</div>
        </div>
        <div class="print-sig-block">
            <div class="print-sig-line"></div>
            <div class="print-sig-name">Verified / Noted by</div>
            <div class="print-sig-role">Supervisor / Manager</div>
        </div>
    </div>

    <div class="print-footer">
        <span>Casa Rafael Business Inn &amp; Events Place · 16 South Osmeña Ave, General Santos City</span>
        <span>Generated: {{ now()->format('M d, Y h:i A') }}</span>
    </div>
</div>

<script>
let activeFilter = 'filter-all';
let activeTab = 'shift';

function printDashboard() {
    document.getElementById('printArea').style.display = 'block';
    window.print();
    // afterprint event will hide it
}

function switchTab(tab) {
    activeTab = tab;
    const rows = document.querySelectorAll('#bookingsTable tbody tr[data-shift]');
    rows.forEach(row => {
        row.style.display = (tab === 'all' || row.dataset.shift === '1') ? '' : 'none';
    });
    document.getElementById('tab-shift').style.background = tab === 'shift' ? 'rgba(255,255,255,.25)' : 'transparent';
    document.getElementById('tab-all').style.background   = tab === 'all'   ? 'rgba(255,255,255,.25)' : 'transparent';
}

function filterByStatus(status) {
    const rows = document.querySelectorAll('#bookingsTable tbody tr[data-status]');
    rows.forEach(row => {
        const statusMatch = status === 'all' ? true : row.dataset.status === status;
        const tabMatch    = activeTab === 'all' || row.dataset.shift === '1';
        row.style.display = (statusMatch && tabMatch) ? '' : 'none';
    });
    document.querySelectorAll('[id^="filter-"]').forEach(btn => btn.style.background = 'transparent');
    const active = document.getElementById('filter-' + status);
    if (active) { active.style.background = 'rgba(255,255,255,.25)'; activeFilter = 'filter-' + status; }
}

function liveSearch(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#bookingsTable tbody tr[data-status]').forEach(row => {
        const guest = row.dataset.guest || '';
        const room  = (row.dataset.room || '').toLowerCase();
        row.style.display = (!q || guest.includes(q) || room.includes(q)) ? '' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', () => switchTab('shift'));
</script>
@endpush
