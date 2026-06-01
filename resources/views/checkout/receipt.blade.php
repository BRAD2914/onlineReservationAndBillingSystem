@extends('layouts.app')

@section('title', 'Checkout Receipt')
@section('page-title', 'Checkout Receipt')

@section('content')
<div style="max-width:800px;margin:0 auto;">

    @if(session('success'))
    <div style="background:linear-gradient(135deg,#43a047,#2e7d32);border-radius:.75rem;padding:2.5rem 2rem;margin-bottom:2rem;color:#fff;text-align:center;box-shadow:0 8px 24px rgba(67,160,71,.25);">
        <div style="width:80px;height:80px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;font-size:2.5rem;">
            <i class="fas fa-check"></i>
        </div>
        <h2 style="margin:0 0 .5rem;font-weight:700;font-size:2rem;">Checkout Successful!</h2>
        <p style="margin:0;opacity:.95;font-size:1.125rem;">{{ session('success') }}</p>
    </div>
    @endif

    <div class="card mb-4" style="border-radius:.75rem;box-shadow:0 2px 12px rgba(0,0,0,.08);">
        <div class="card-body p-4">
            <div style="text-align:center;padding-bottom:1.5rem;border-bottom:2px solid #e9ecef;margin-bottom:1.5rem;">
                <h3 style="color:#2d7a4f;margin:0 0 .5rem;font-weight:700;">Casa Rafael Hotel</h3>
                <p style="color:#67748e;margin:0;font-size:.875rem;">Checkout Receipt</p>
            </div>

            <div style="text-align:center;margin-bottom:2rem;">
                <div style="color:#67748e;font-size:.75rem;text-transform:uppercase;font-weight:600;margin-bottom:.25rem;">Receipt Number</div>
                <div style="color:#344767;font-weight:700;font-size:1.5rem;">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</div>
            </div>

            <div class="stat-grid stat-grid-3 mb-4">
                <div>
                    <div class="stat-label"><i class="fas fa-user"></i> Guest Name</div>
                    <div style="color:#344767;font-weight:700;font-size:1rem;">{{ $booking->guest_name }}</div>
                </div>
                <div>
                    <div class="stat-label"><i class="fas fa-door-open"></i> Room Number</div>
                    <div style="color:#344767;font-weight:700;font-size:1rem;">{{ $booking->room_number }}</div>
                </div>
                <div>
                    <div class="stat-label"><i class="fas fa-moon"></i> Total Nights</div>
                    <div style="color:#344767;font-weight:700;font-size:1rem;">{{ $booking->check_in->diffInDays($booking->check_out) }}</div>
                </div>
                <div>
                    <div class="stat-label"><i class="fas fa-calendar-check"></i> Check-In</div>
                    <div style="color:#344767;font-weight:700;font-size:1rem;">{{ $booking->check_in->format('M d, Y') }}</div>
                </div>
                <div>
                    <div class="stat-label"><i class="fas fa-calendar-times"></i> Check-Out</div>
                    <div style="color:#344767;font-weight:700;font-size:1rem;">{{ $booking->check_out->format('M d, Y') }}</div>
                </div>
                @if($booking->actual_check_out_time)
                <div>
                    <div class="stat-label"><i class="fas fa-clock"></i> Actual Check-Out</div>
                    <div style="color:#344767;font-weight:700;font-size:1rem;">{{ $booking->actual_check_out_time->format('M d, Y g:i A') }}</div>
                </div>
                @endif
            </div>

            {{-- Charges --}}
            <div style="background:#f8f9fa;border-radius:.5rem;padding:1.5rem;margin-bottom:1.5rem;">
                <h6 class="section-title"><i class="fas fa-file-invoice-dollar"></i> Charges Breakdown</h6>

                <div style="display:flex;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid #dee2e6;">
                    <span style="color:#67748e;font-weight:600;">
                        Room Charges ({{ $booking->check_in->diffInDays($booking->check_out) }} nights &times; &#8369;{{ number_format($booking->room_rate, 2) }})
                    </span>
                    <span style="color:#344767;font-weight:700;">&#8369;{{ number_format($booking->bill->room_charges, 2) }}</span>
                </div>

                @if($serviceRequests->isNotEmpty())
                <div style="padding:.75rem 0;border-bottom:1px solid #dee2e6;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:.5rem;">
                        <span style="color:#67748e;font-weight:600;">Service Charges</span>
                        <span style="color:#344767;font-weight:700;">&#8369;{{ number_format($booking->bill->additional_charges, 2) }}</span>
                    </div>
                    @foreach($serviceRequests as $service)
                    <div style="display:flex;justify-content:space-between;padding:.4rem 0 .4rem 1rem;">
                        <span style="color:#344767;font-size:.875rem;">{{ $service->service_name }}</span>
                        <span style="color:#344767;font-weight:600;font-size:.875rem;">&#8369;{{ number_format($service->amount, 2) }}</span>
                    </div>
                    @endforeach
                </div>
                @endif

                <div style="display:flex;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid #dee2e6;">
                    <span style="color:#67748e;font-weight:600;">Subtotal</span>
                    <span style="color:#344767;font-weight:700;">&#8369;{{ number_format($booking->bill->room_charges + $booking->bill->additional_charges, 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid #dee2e6;">
                    <span style="color:#67748e;font-weight:600;">Tax (12%)</span>
                    <span style="color:#344767;font-weight:700;">&#8369;{{ number_format($booking->bill->tax, 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:1rem 0;font-size:1.25rem;font-weight:700;color:#2d7a4f;border-top:2px solid #2d7a4f;margin-top:.5rem;">
                    <span>Total Amount</span>
                    <span>&#8369;{{ number_format($booking->bill->total_amount, 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:.75rem 0;color:#43a047;">
                    <span style="font-weight:600;">Amount Paid</span>
                    <span style="font-weight:700;">&#8369;{{ number_format($booking->bill->amount_paid, 2) }}</span>
                </div>
                @if($booking->bill->amount_paid < $booking->bill->total_amount)
                <div style="display:flex;justify-content:space-between;padding:.75rem 0;color:#dc3545;font-weight:700;">
                    <span>Balance Due</span>
                    <span>&#8369;{{ number_format($booking->bill->total_amount - $booking->bill->amount_paid, 2) }}</span>
                </div>
                @endif
            </div>

            @if($booking->bill->payment_method)
            <div style="text-align:center;padding:1rem;background:#e8f5e9;border-radius:.5rem;margin-bottom:1.5rem;">
                <div style="color:#2e7d32;font-weight:600;">
                    <i class="fas fa-wallet"></i> Payment Method: {{ $booking->bill->payment_method }}
                </div>
            </div>
            @endif

            <div style="text-align:center;padding-top:1.5rem;border-top:2px solid #e9ecef;">
                <p style="color:#67748e;margin:0;font-size:.875rem;">
                    Thank you for staying with us! We hope to see you again soon.
                </p>
            </div>
        </div>
    </div>

    <div class="no-print d-flex gap-3 justify-content-center flex-wrap mb-4">
        <button onclick="window.print()" class="quick-action-btn" style="background:#2d7a4f;color:#fff;">
            <i class="fas fa-print"></i> Print Receipt
        </button>
        <a href="{{ route('guest.bookings.index') }}" class="quick-action-btn" style="background:#67748e;color:#fff;">
            <i class="fas fa-calendar"></i> View My Bookings
        </a>
        <a href="{{ route('guest.bills.index') }}" class="quick-action-btn" style="background:#67748e;color:#fff;">
            <i class="fas fa-file-invoice"></i> View Bills
        </a>
    </div>
</div>

<style>
@media print { .no-print { display:none !important; } }
</style>
@endsection
