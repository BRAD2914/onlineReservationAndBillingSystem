@extends('layouts.app')
@section('title', 'Booking #' . $booking->id)
@section('page-title', 'Booking Details')
@section('content')

{{-- Hero --}}
<div class="g-hero">
    <div class="g-hero-left">
        <div class="g-hero-icon"><i class="fas fa-calendar-check"></i></div>
        <div class="g-hero-text">
            <h3>Booking #{{ str_pad($booking->id,3,'0',STR_PAD_LEFT) }}</h3>
            <p>Room {{ $booking->room_number }} &middot; {{ $booking->check_in->format('M d') }} – {{ $booking->check_out->format('M d, Y') }}</p>
        </div>
    </div>
    <span class="g-badge g-badge-{{ $booking->status }}" style="font-size:.8rem;padding:.4rem 1rem;">
        @if($booking->status=='pending') <i class="fas fa-clock"></i> Pending
        @elseif($booking->status=='confirmed') <i class="fas fa-check-circle"></i> Confirmed
        @elseif($booking->status=='checked_in') <i class="fas fa-door-open"></i> Checked In
        @elseif($booking->status=='checked_out') <i class="fas fa-check"></i> Checked Out
        @else <i class="fas fa-times-circle"></i> Cancelled
        @endif
    </span>
</div>

@if(session('success'))
<div class="g-alert g-alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif

{{-- Active stay banner --}}
@if($booking->status === 'checked_in')
<div style="background:linear-gradient(135deg,#0d3b26,#1a5c38);border-radius:1.25rem;padding:1.5rem;color:#fff;margin-bottom:1.25rem;display:flex;align-items:center;gap:1rem;">
    <div style="width:48px;height:48px;background:rgba(255,255,255,.15);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">
        <i class="fas fa-door-open"></i>
    </div>
    <div>
        <div style="font-weight:700;font-size:1rem;">You're currently checked in</div>
        <div style="font-size:.85rem;opacity:.8;margin-top:.2rem;">Check-out on {{ $booking->check_out->format('M d, Y') }}</div>
    </div>
</div>
@endif

<div class="g-layout">
    {{-- LEFT --}}
    <div>
        {{-- Room card --}}
        <div style="background:linear-gradient(135deg,#1a5c38,#2d7a4f);border-radius:1.25rem;padding:2rem;text-align:center;color:#fff;margin-bottom:1.25rem;">
            <div style="font-size:.75rem;opacity:.8;text-transform:uppercase;letter-spacing:.8px;margin-bottom:.5rem;">Room Number</div>
            <div style="font-size:3.5rem;font-weight:800;line-height:1;">{{ $booking->room_number }}</div>
            <div style="font-size:.85rem;opacity:.7;margin-top:.5rem;">{{ $booking->check_in->diffInDays($booking->check_out) }} night(s)</div>
        </div>

        {{-- Booking info --}}
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;"><i class="fas fa-info-circle"></i></div>
                    Booking Details
                </div>
            </div>
            <div class="g-card-body">
                <div class="g-info-grid">
                    <div class="g-info-item"><label>Booking ID</label><span>#{{ str_pad($booking->id,3,'0',STR_PAD_LEFT) }}</span></div>
                    <div class="g-info-item"><label>Check-In</label><span>{{ $booking->check_in->format('M d, Y') }}</span></div>
                    <div class="g-info-item"><label>Check-Out</label><span>{{ $booking->check_out->format('M d, Y') }}</span></div>
                    <div class="g-info-item"><label>Total Nights</label><span>{{ $booking->check_in->diffInDays($booking->check_out) }}</span></div>
                    <div class="g-info-item"><label>Booked On</label><span>{{ $booking->created_at->format('M d, Y') }}</span></div>
                    <div class="g-info-item"><label>Status</label>
                        <span class="g-badge g-badge-{{ $booking->status }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span>
                    </div>
                </div>
                @if($booking->notes)
                <div style="margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid #f0f2f5;">
                    <div style="font-size:.7rem;color:#8392ab;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.5rem;">Special Requests</div>
                    <div style="background:#f8f9fa;border-radius:.75rem;padding:1rem;color:#344767;font-size:.9rem;">{{ $booking->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Guest info --}}
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#1976d2,#1565c0);color:#fff;"><i class="fas fa-user"></i></div>
                    Guest Information
                </div>
            </div>
            <div class="g-card-body">
                <div class="g-info-grid">
                    <div class="g-info-item"><label>Name</label><span>{{ $booking->guest_name }}</span></div>
                    @if($booking->guest)
                    <div class="g-info-item"><label>Email</label><span>{{ $booking->guest->email }}</span></div>
                    <div class="g-info-item"><label>Phone</label><span>{{ $booking->guest->phone ?? '—' }}</span></div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Bill summary --}}
        @if($booking->bill)
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;"><i class="fas fa-file-invoice-dollar"></i></div>
                    Bill Summary
                </div>
                <a href="{{ route('guest.bills.show', $booking->bill) }}" class="g-badge" style="background:#e8f5e9;color:#2d7a4f;text-decoration:none;">View Full Bill</a>
            </div>
            <div class="g-card-body">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                    <div>
                        <div style="font-size:.7rem;color:#8392ab;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;">Total Amount</div>
                        <div style="font-size:1.75rem;font-weight:800;color:#344767;">&#8369;{{ number_format($booking->bill->total_amount,2) }}</div>
                    </div>
                    <span class="g-badge g-badge-{{ $booking->bill->payment_status }}" style="font-size:.8rem;">
                        @if($booking->bill->payment_status=='paid') <i class="fas fa-check-circle"></i> Paid
                        @elseif($booking->bill->payment_status=='partial') <i class="fas fa-adjust"></i> Partial
                        @else <i class="fas fa-times-circle"></i> Unpaid
                        @endif
                    </span>
                </div>
                @if($booking->bill->payment_status !== 'paid')
                <div style="margin-top:.875rem;padding:.75rem;background:#fce4ec;border-radius:.75rem;font-size:.875rem;color:#880e4f;font-weight:600;">
                    <i class="fas fa-exclamation-circle"></i>
                    Balance Due: &#8369;{{ number_format($booking->bill->total_amount - ($booking->bill->paid_amount ?? 0),2) }}
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>

    {{-- RIGHT SIDEBAR --}}
    <div>
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;"><i class="fas fa-bolt"></i></div>
                    Actions
                </div>
            </div>
            <div class="g-card-body">
                <div class="g-actions">
                    @if(in_array($booking->status,['pending','confirmed']))
                    <a href="{{ route('guest.bookings.edit', $booking) }}" class="g-action-link g-action-warning">
                        <div class="g-action-link-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-edit"></i></div>
                        Edit Booking
                    </a>
                    @endif
                    @if($booking->bill)
                    <a href="{{ route('guest.bills.show', $booking->bill) }}" class="g-action-link g-action-primary">
                        <div class="g-action-link-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-file-invoice-dollar"></i></div>
                        View Bill
                    </a>
                    @php $balance = $booking->bill ? max(0, $booking->bill->total_amount - ($booking->bill->paid_amount ?? 0)) : 0; @endphp
                    @if($balance > 0)
                    <a href="{{ route('public.payment.show', $booking->bill->id) }}" class="g-action-link g-action-primary" style="background:linear-gradient(135deg,#1a5c8a,#2d7ab5);">
                        <div class="g-action-link-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-credit-card"></i></div>
                        <div>
                            Add Payment
                            <div style="font-size:.7rem;opacity:.8;margin-top:1px;">Balance: ₱{{ number_format($balance, 2) }}</div>
                        </div>
                    </a>
                    @endif
                    @endif
                    <a href="{{ route('guest.bookings.create') }}" class="g-action-link g-action-info">
                        <div class="g-action-link-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-plus"></i></div>
                        Book Another Room
                    </a>
                    <a href="{{ route('dashboard') }}" class="g-action-link g-action-secondary">
                        <div class="g-action-link-icon" style="background:#e9ecef;"><i class="fas fa-home"></i></div>
                        Back to Dashboard
                    </a>
                    @if(in_array($booking->status,['pending','confirmed']))
                    @php $cancelRequested = str_contains($booking->notes ?? '', '[CANCELLATION REQUESTED'); @endphp
                    @if($cancelRequested)
                    <div style="background:#fff8e1;border:1.5px solid #ffe082;border-radius:10px;padding:12px 14px;font-size:12px;color:#856404;display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-clock"></i>
                        <span><strong>Cancellation Requested</strong> — Our team will review and contact you shortly.</span>
                    </div>
                    @else
                    <form method="POST" action="{{ route('guest.bookings.cancel', $booking) }}"
                          onsubmit="return confirm('Request cancellation for this booking? Our team will review your request and contact you.')">
                        @csrf
                        <button type="submit" class="g-action-link" style="width:100%;border:none;cursor:pointer;text-align:left;background:#fff8e1;color:#856404;border:1.5px solid #ffe082;border-radius:10px;">
                            <div class="g-action-link-icon" style="background:#ffe082;color:#856404;"><i class="fas fa-ban"></i></div>
                            Request Cancellation
                        </button>
                    </form>
                    @endif
                    @endif
                </div>
            </div>
        </div>

        <div class="g-card">
            <div class="g-card-body" style="text-align:center;">
                <div style="width:52px;height:52px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto .875rem;font-size:1.3rem;color:#2d7a4f;">
                    <i class="fas fa-headset"></i>
                </div>
                <div style="font-weight:700;color:#344767;margin-bottom:.5rem;">Need Help?</div>
                <p style="font-size:.8rem;color:#8392ab;margin-bottom:1rem;">Our front desk is here for you.</p>
                <div style="font-size:.85rem;color:#344767;display:flex;flex-direction:column;gap:.4rem;">
                    <div><i class="fas fa-phone" style="color:#2d7a4f;"></i> 0943 063 0512</div>
                    <div><i class="fas fa-envelope" style="color:#2d7a4f;"></i> casarafael.gensan@gmail.com</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
