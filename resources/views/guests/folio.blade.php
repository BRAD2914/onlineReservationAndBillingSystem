@extends('layouts.app')
@section('title', 'Guest Folio – '.$guest->full_name)
@section('page-title', 'Guest Folio')
@section('content')

<script>document.body.classList.add('print-allowed');</script>

<div class="dash-header screen-only" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-file-invoice"></i> Guest Folio</h3>
        <p>Complete financial summary for {{ $guest->full_name }}</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('guests.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <button onclick="window.print()" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-print"></i> Print
        </button>
    </div>
</div>

{{-- Financial Summary --}}
<div class="stat-grid stat-grid-4" style="margin-bottom:2rem;">
    @php
    $summaryStats = [
        ['Total Bookings', $totalBookings, 'calendar-check', '#2d7a4f'],
        ['Total Spent', '&#8369;'.number_format($totalSpent,2), 'peso-sign', '#1e5a37'],
        ['Total Paid', '&#8369;'.number_format($totalPaid,2), 'check-circle', '#43a047'],
        ['Outstanding', '&#8369;'.number_format($totalUnpaid,2), 'exclamation-circle', $totalUnpaid>0?'#c0392b':'#43a047'],
    ];
    @endphp
    @foreach($summaryStats as [$label,$val,$icon,$color])
    <div class="stat-card gradient" style="background:linear-gradient(135deg,{{ $color }},{{ $color }}dd);color:#fff;border:none;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div class="stat-label" style="color:rgba(255,255,255,.9);">{{ $label }}</div>
                <div class="stat-value" style="color:#fff;">{!! $val !!}</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2);margin-bottom:0;color:#fff;"><i class="fas fa-{{ $icon }}"></i></div>
        </div>
    </div>
    @endforeach
</div>

{{-- Guest Info --}}
<div class="card mb-4">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-user"></i> Guest Information</h6></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1.5rem;text-align:center;">
            <div><div class="detail-label">Full Name</div><div class="detail-value">{{ $guest->full_name }}</div></div>
            <div><div class="detail-label">Email</div><div class="detail-value">{{ $guest->email ?? '—' }}</div></div>
            <div><div class="detail-label">Phone</div><div class="detail-value">{{ $guest->phone }}</div></div>
            <div><div class="detail-label">Guest Type</div>
                @php $gtColors=['vip'=>['#ec407a','VIP'],'corporate'=>['#2d7a4f','Corporate'],'regular'=>['#78909c','Regular']]; $gt=$gtColors[$guest->guest_type]??['#78909c','Regular']; @endphp
                <span class="badge-modern" style="background:{{ $gt[0] }};color:#fff;">{{ $gt[1] }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Booking History --}}
<div class="card">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-history"></i> Booking & Billing History</h6></div>
    <div class="card-body p-0">
        @if($bookings->count() > 0)
        <div style="overflow-x:auto;">
            <table class="table-modern" style="width:100%;">
                <thead>
                    <tr>
                        <th>Date</th><th>Booking</th><th>Room</th><th>Check In</th><th>Check Out</th>
                        <th>Status</th><th>Amount</th><th>Payment</th><th>Paid On</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    @php
                        $sc=['pending'=>'#e8a020','confirmed'=>'#2d7a4f','checked_in'=>'#1e5a37','checked_out'=>'#5a6c57','cancelled'=>'#c0392b'];
                        $pc=['paid'=>'#43a047','partial'=>'#e8a020','unpaid'=>'#c0392b'];
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight:600;color:#344767;">{{ $booking->created_at->format('M d, Y') }}</div>
                            <div style="font-size:.75rem;color:#67748e;">{{ $booking->created_at->format('l') }}</div>
                        </td>
                        <td><strong style="color:#2d7a4f;">#{{ $booking->id }}</strong></td>
                        <td><span class="badge-modern badge-confirmed">{{ $booking->room_number }}</span></td>
                        <td>
                            <div style="font-weight:600;color:#344767;">{{ $booking->check_in->format('M d, Y') }}</div>
                            @if($booking->actual_check_in_time)
                            <div style="font-size:.75rem;color:#67748e;"><i class="fas fa-clock"></i> {{ $booking->actual_check_in_time->format('g:i A') }}</div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight:600;color:#344767;">{{ $booking->check_out->format('M d, Y') }}</div>
                            @if($booking->actual_check_out_time)
                            <div style="font-size:.75rem;color:#67748e;"><i class="fas fa-clock"></i> {{ $booking->actual_check_out_time->format('g:i A') }}</div>
                            @endif
                        </td>
                        <td><span class="badge-modern" style="background:{{ $sc[$booking->status]??'#78909c' }};color:#fff;">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span></td>
                        <td>
                            @if($booking->bill)
                            <strong style="color:#344767;">&#8369;{{ number_format($booking->bill->total_amount,2) }}</strong>
                            <div style="font-size:.7rem;color:#67748e;">Bill #{{ $booking->bill->id }}</div>
                            @else<span style="color:#67748e;font-style:italic;">No bill</span>@endif
                        </td>
                        <td>
                            @if($booking->bill)
                            <span class="badge-modern" style="background:{{ $pc[$booking->bill->payment_status]??'#78909c' }};color:#fff;">{{ ucfirst($booking->bill->payment_status) }}</span>
                            @if($booking->bill->payment_status !== 'unpaid')
                            <div style="font-size:.7rem;color:#67748e;margin-top:.25rem;">
                                Paid: &#8369;{{ number_format($booking->bill->paid_amount??0,2) }}
                            </div>
                            @endif
                            @if($booking->bill->payment_status !== 'paid' && $booking->bill->total_amount > 0)
                            <div style="font-size:.7rem;color:#c0392b;margin-top:.1rem;">
                                Due: &#8369;{{ number_format(max(0,$booking->bill->total_amount-($booking->bill->paid_amount??0)),2) }}
                            </div>
                            @endif
                            @else<span style="color:#67748e;">—</span>@endif
                        </td>
                        <td style="font-size:.8rem;color:#344767;">
                            @if($booking->bill && ($booking->bill->paid_amount ?? 0) > 0)
                            {{ $booking->bill->updated_at->format('M d, Y') }}
                            @else—@endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" style="text-align:right;font-weight:700;color:#344767;">TOTAL:</td>
                        <td><strong style="color:#344767;font-size:1.1rem;">&#8369;{{ number_format($totalSpent,2) }}</strong></td>
                        <td colspan="2">
                            @if($totalUnpaid > 0)
                            <span style="color:#c0392b;font-weight:700;"><i class="fas fa-exclamation-triangle"></i> &#8369;{{ number_format($totalUnpaid,2) }} outstanding</span>
                            @else
                            <span style="color:#43a047;font-weight:700;"><i class="fas fa-check-circle"></i> Fully Paid</span>
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
        <div style="text-align:center;padding:3rem;color:#67748e;">
            <i class="fas fa-inbox" style="font-size:4rem;opacity:.2;display:block;margin-bottom:1rem;"></i>
            <p style="font-size:1.1rem;font-weight:600;margin:0;">No booking history found</p>
        </div>
        @endif
    </div>
</div>

<style>
.detail-label { color:#67748e; font-size:.75rem; text-transform:uppercase; font-weight:700; margin-bottom:.3rem; }
.detail-value { color:#344767; font-size:.9rem; font-weight:600; }
@media print {
    .screen-only { display:none !important; }
    .sidebar, .navbar { display:none !important; }
    .main-content { margin:0 !important; padding:1rem !important; width:100% !important; }
    @page { margin:.5cm; size:A4 landscape; }
    .table-modern { font-size:8pt !important; }
    .table-modern thead th, .table-modern tbody td, .table-modern tfoot td { padding:.25rem .35rem !important; }
    .stat-grid { display:flex !important; gap:.5rem !important; }
    .stat-card { flex:1 !important; padding:.5rem !important; }
}
</style>
@endsection
