@extends('layouts.app')
@section('title', 'My Bookings')
@section('page-title', 'My Bookings')
@section('content')

<div class="g-hero">
    <div class="g-hero-left">
        <div class="g-hero-icon"><i class="fas fa-calendar-check"></i></div>
        <div class="g-hero-text">
            <h3>My Bookings</h3>
            <p>View and manage all your reservations</p>
        </div>
    </div>
    <a href="{{ route('guest.bookings.create') }}" class="g-hero-btn">
        <i class="fas fa-plus"></i> New Booking
    </a>
</div>

@if($bookings->count() > 0)
    @foreach($bookings as $booking)
    <div class="g-card">
        <div style="padding:1rem 1.25rem;border-bottom:1px solid #f8f9fa;display:flex;align-items:center;gap:1rem;">
            <div style="width:46px;height:46px;border-radius:.875rem;background:linear-gradient(135deg,#2d7a4f,#1a5c38);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;flex-shrink:0;">
                <i class="fas fa-door-open"></i>
            </div>
            <div style="flex:1;">
                <div style="font-size:1rem;font-weight:700;color:#344767;">Room {{ $booking->room_number }}</div>
                <div style="font-size:.78rem;color:#8392ab;">#{{ str_pad($booking->id,3,'0',STR_PAD_LEFT) }} &middot; {{ $booking->created_at->diffForHumans() }}</div>
            </div>
            <span class="g-badge g-badge-{{ $booking->status }}">
                @if($booking->status=='pending') <i class="fas fa-clock"></i> Pending
                @elseif($booking->status=='confirmed') <i class="fas fa-check-circle"></i> Confirmed
                @elseif($booking->status=='checked_in') <i class="fas fa-door-open"></i> Checked In
                @elseif($booking->status=='checked_out') <i class="fas fa-check"></i> Checked Out
                @else <i class="fas fa-times-circle"></i> Cancelled
                @endif
            </span>
        </div>
        <div style="padding:1rem 1.25rem;display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;border-bottom:1px solid #f8f9fa;">
            <div class="g-info-item"><label><i class="fas fa-sign-in-alt"></i> Check-In</label><span>{{ $booking->check_in->format('M d, Y') }}</span></div>
            <div class="g-info-item"><label><i class="fas fa-sign-out-alt"></i> Check-Out</label><span>{{ $booking->check_out->format('M d, Y') }}</span></div>
            <div class="g-info-item"><label><i class="fas fa-moon"></i> Nights</label><span>{{ $booking->check_in->diffInDays($booking->check_out) }}</span></div>
        </div>
        <div style="padding:.875rem 1.25rem;background:#fafbfc;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;">
            @if($booking->bill)
            <div style="display:flex;align-items:center;gap:.875rem;flex-wrap:wrap;">
                <div style="font-size:1rem;font-weight:800;color:#344767;">&#8369;{{ number_format($booking->bill->total_amount,2) }}</div>
                <span class="g-badge g-badge-{{ $booking->bill->payment_status }}">
                    @if($booking->bill->payment_status=='paid') <i class="fas fa-check-circle"></i> Paid
                    @elseif($booking->bill->payment_status=='partial') <i class="fas fa-adjust"></i> Partial
                    @else <i class="fas fa-times-circle"></i> Unpaid
                    @endif
                </span>
            </div>
            @else
            <span style="font-size:.8rem;color:#8392ab;"><i class="fas fa-info-circle"></i> No bill yet</span>
            @endif
            <div style="display:flex;gap:.5rem;">
                <a href="{{ route('guest.bookings.show', $booking) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> View</a>
                @if(in_array($booking->status,['pending','confirmed']))
                <a href="{{ route('guest.bookings.edit', $booking) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                @endif
                @if($booking->bill)
                <a href="{{ route('guest.bills.show', $booking->bill) }}" class="btn btn-success btn-sm"><i class="fas fa-file-invoice-dollar"></i></a>
                @endif
            </div>
        </div>
    </div>
    @endforeach

    @if($bookings->hasPages())
    <div style="margin-top:1rem;">{{ $bookings->links() }}</div>
    @endif
@else
<div class="g-empty">
    <div class="g-empty-icon"><i class="fas fa-calendar-plus"></i></div>
    <h5 style="color:#344767;font-weight:700;margin-bottom:.5rem;">No bookings yet</h5>
    <p style="color:#8392ab;margin-bottom:1.5rem;">Start your stay at Casa Rafael by making your first booking.</p>
    <a href="{{ route('guest.bookings.create') }}" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Book a Room</a>
</div>
@endif
@endsection
