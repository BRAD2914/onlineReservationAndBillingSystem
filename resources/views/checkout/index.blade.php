@extends('layouts.app')

@section('title', 'Checkout')
@section('page-title', 'Checkout')

@section('content')
<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-sign-out-alt"></i> Checkout</h3>
        <p>Complete your stay and settle your bill</p>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-4" style="border-radius:.75rem;box-shadow:0 2px 12px rgba(0,0,0,.08);">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('checkout.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold" style="font-size:.875rem;color:#344767;">
                    <i class="fas fa-door-open"></i> Room Number
                </label>
                <input type="text" name="room_number" class="search-input w-100"
                       placeholder="Enter room number..." value="{{ request('room_number') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold" style="font-size:.875rem;color:#344767;">
                    <i class="fas fa-filter"></i> Payment Status
                </label>
                <select name="payment_status" class="search-input w-100">
                    <option value="">All Status</option>
                    <option value="paid"    {{ request('payment_status') == 'paid'    ? 'selected' : '' }}>Paid</option>
                    <option value="partial" {{ request('payment_status') == 'partial' ? 'selected' : '' }}>Partial</option>
                    <option value="unpaid"  {{ request('payment_status') == 'unpaid'  ? 'selected' : '' }}>Unpaid</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="quick-action-btn" style="background:#2d7a4f;color:#fff;">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="{{ route('checkout.index') }}" class="quick-action-btn" style="background:#67748e;color:#fff;">
                    <i class="fas fa-times"></i> Clear
                </a>
            </div>
        </form>
    </div>
</div>

@if($activeBookings->isEmpty())
<div class="card text-center p-5" style="border-radius:.75rem;box-shadow:0 2px 12px rgba(0,0,0,.08);">
    <div style="width:80px;height:80px;background:#f8f9fa;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;font-size:2.5rem;color:#67748e;">
        <i class="fas fa-calendar-check"></i>
    </div>
    <h4 style="color:#344767;margin-bottom:.5rem;">No Active Bookings</h4>
    <p style="color:#67748e;margin-bottom:2rem;">You don't have any active bookings to checkout.</p>
    <a href="{{ route('guest.bookings.index') }}" class="quick-action-btn mx-auto" style="background:#2d7a4f;color:#fff;">
        <i class="fas fa-calendar"></i> View My Bookings
    </a>
</div>
@else
<p class="section-title"><i class="fas fa-list"></i> Active Bookings — Select one to proceed with checkout</p>

@foreach($activeBookings as $booking)
<div class="card mb-3" style="border-radius:.75rem;box-shadow:0 2px 12px rgba(0,0,0,.08);transition:all .3s;">
    <div class="card-body p-4">
        <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;">
            <div style="background:#2d7a4f;color:#fff;padding:.5rem 1rem;border-radius:.5rem;font-weight:700;font-size:1.25rem;display:inline-flex;align-items:center;gap:.5rem;">
                <i class="fas fa-door-open"></i> Room {{ $booking->room_number }}
            </div>
            <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
                <span class="badge-modern badge-{{ $booking->status }}">
                    {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                </span>
                @if($booking->bill)
                    <span class="badge-modern badge-{{ $booking->bill->payment_status }}">
                        {{ ucfirst($booking->bill->payment_status) }}
                    </span>
                @else
                    <span class="badge-modern badge-unpaid">Unpaid</span>
                @endif
            </div>
        </div>

        <div class="stat-grid stat-grid-4" style="margin-bottom:1.5rem;">
            <div>
                <div class="stat-label"><i class="fas fa-calendar-check"></i> Check-In</div>
                <div class="stat-value" style="font-size:1rem;">{{ $booking->check_in->format('M d, Y') }}</div>
            </div>
            <div>
                <div class="stat-label"><i class="fas fa-calendar-times"></i> Check-Out</div>
                <div class="stat-value" style="font-size:1rem;">{{ $booking->check_out->format('M d, Y') }}</div>
            </div>
            <div>
                <div class="stat-label"><i class="fas fa-moon"></i> Nights</div>
                <div class="stat-value" style="font-size:1rem;">{{ $booking->check_in->diffInDays($booking->check_out) }}</div>
            </div>
            <div>
                <div class="stat-label"><i class="fas fa-money-bill-wave"></i> Room Rate</div>
                <div class="stat-value" style="font-size:1rem;">&#8369;{{ number_format($booking->room_rate, 2) }}</div>
            </div>
        </div>

        @if($booking->bill)
        <div style="background:#f8f9fa;border-radius:.5rem;padding:1rem;margin-bottom:1.5rem;">
            <div class="row g-3">
                <div class="col-4">
                    <div class="stat-label">Total Amount</div>
                    <div style="color:#344767;font-weight:700;font-size:1.25rem;">&#8369;{{ number_format($booking->bill->total_amount, 2) }}</div>
                </div>
                <div class="col-4">
                    <div class="stat-label">Amount Paid</div>
                    <div style="color:#43a047;font-weight:700;font-size:1.25rem;">&#8369;{{ number_format($booking->bill->amount_paid, 2) }}</div>
                </div>
                <div class="col-4">
                    <div class="stat-label">Balance</div>
                    <div style="color:#dc3545;font-weight:700;font-size:1.25rem;">&#8369;{{ number_format($booking->bill->total_amount - $booking->bill->amount_paid, 2) }}</div>
                </div>
            </div>
        </div>
        @endif

        <div style="display:flex;justify-content:flex-end;">
            @if($booking->status === 'checked_in')
                <a href="{{ route('checkout.show', $booking->id) }}" class="quick-action-btn"
                   style="background:#2d7a4f;color:#fff;">
                    <i class="fas fa-sign-out-alt"></i> Proceed to Checkout
                </a>
            @else
                <span style="color:#67748e;font-style:italic;padding:.75rem;">
                    <i class="fas fa-info-circle"></i> Please check in at the front desk first
                </span>
            @endif
        </div>
    </div>
</div>
@endforeach
@endif
@endsection
