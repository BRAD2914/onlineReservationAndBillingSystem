@extends('layouts.app')

@section('title', 'My Dashboard')
@section('page-title', 'My Dashboard')

@section('content')
@php
    $guest = auth()->guard('guest')->user();
    $allBookings = $bookings->getCollection();
    $activeBooking = $allBookings->first(fn($b) => in_array($b->status, ['confirmed','checked_in']));
    $unpaidBills   = $allBookings->filter(fn($b) => $b->bill && $b->bill->payment_status !== 'paid');
    $activeCount   = $allBookings->where('status','confirmed')->count() + $allBookings->where('status','checked_in')->count();
    $checkedOut    = $allBookings->where('status','checked_out')->count();
@endphp

<style>
/* ═══════════════════════════════════════════
   GUEST DASHBOARD — HOTEL APP STYLE
═══════════════════════════════════════════ */

/* Hero Banner */
.gh-hero {
    background: linear-gradient(135deg, #1a5c38 0%, #2d7a4f 60%, #3d9b65 100%);
    border-radius: 1.5rem;
    padding: 2rem;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
    color: #fff;
}
.gh-hero::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 200px; height: 200px;
    background: rgba(255,255,255,.06);
    border-radius: 50%;
}
.gh-hero::after {
    content: '';
    position: absolute;
    bottom: -60px; left: 30%;
    width: 280px; height: 280px;
    background: rgba(255,255,255,.04);
    border-radius: 50%;
}
.gh-hero-inner { position: relative; z-index: 1; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; }
.gh-hero-left { display: flex; align-items: center; gap: 1.25rem; }
.gh-avatar {
    width: 64px; height: 64px; border-radius: 50%;
    background: rgba(255,255,255,.2);
    border: 3px solid rgba(255,255,255,.5);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem; font-weight: 700; color: #fff;
    flex-shrink: 0;
}
.gh-hero-greeting { font-size: .85rem; opacity: .8; margin-bottom: .2rem; }
.gh-hero-name { font-size: 1.5rem; font-weight: 700; line-height: 1.2; }
.gh-hero-sub { font-size: .8rem; opacity: .7; margin-top: .3rem; }
.gh-hero-btn {
    background: rgba(255,255,255,.15);
    border: 1.5px solid rgba(255,255,255,.4);
    color: #fff; border-radius: 2rem;
    padding: .6rem 1.4rem; font-size: .875rem; font-weight: 600;
    text-decoration: none; display: inline-flex; align-items: center; gap: .5rem;
    backdrop-filter: blur(4px);
    transition: all .2s ease;
}
.gh-hero-btn:hover { background: rgba(255,255,255,.25); color: #fff; }

/* Stat Pills */
.gh-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}
@media(max-width:700px){ .gh-stats{ grid-template-columns: repeat(2,1fr); } }
.gh-stat {
    background: #fff;
    border-radius: 1.25rem;
    padding: 1.25rem 1rem;
    text-align: center;
    box-shadow: 0 4px 16px rgba(0,0,0,.06);
    border: 1.5px solid #f0f2f5;
    transition: transform .2s ease, box-shadow .2s ease;
}
.gh-stat:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }
.gh-stat-icon {
    width: 46px; height: 46px; border-radius: 1rem;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; margin: 0 auto .75rem;
}
.gh-stat-val { font-size: 1.6rem; font-weight: 800; color: #344767; line-height: 1; }
.gh-stat-lbl { font-size: .72rem; color: #8392ab; text-transform: uppercase; letter-spacing: .6px; margin-top: .35rem; }

/* Alert Strip */
.gh-strip {
    border-radius: 1rem; padding: .875rem 1.25rem;
    display: flex; align-items: center; gap: .875rem;
    margin-bottom: 1rem; font-size: .875rem;
}
.gh-strip-warn { background: #fff8e1; border: 1.5px solid #ffe082; color: #7b5800; }
.gh-strip-ok   { background: #e8f5e9; border: 1.5px solid #a5d6a7; color: #1b5e20; }
.gh-strip i { font-size: 1.1rem; flex-shrink: 0; }

/* Active Stay Card */
.gh-stay-card {
    background: linear-gradient(135deg, #0d3b26 0%, #1a5c38 100%);
    border-radius: 1.5rem; padding: 1.5rem;
    color: #fff; margin-bottom: 1.5rem;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 1rem;
    box-shadow: 0 8px 32px rgba(45,122,79,.3);
    position: relative; overflow: hidden;
}
.gh-stay-card::before {
    content: '\f236'; font-family: 'Font Awesome 6 Free'; font-weight: 900;
    position: absolute; right: 1.5rem; top: 50%; transform: translateY(-50%);
    font-size: 5rem; opacity: .07; color: #fff;
}
.gh-stay-label { font-size: .75rem; opacity: .7; text-transform: uppercase; letter-spacing: .6px; margin-bottom: .3rem; }
.gh-stay-room { font-size: 2rem; font-weight: 800; line-height: 1; }
.gh-stay-dates { font-size: .85rem; opacity: .8; margin-top: .4rem; }
.gh-stay-badge {
    background: rgba(255,255,255,.15); border: 1.5px solid rgba(255,255,255,.3);
    border-radius: 2rem; padding: .4rem 1rem; font-size: .8rem; font-weight: 600;
    display: inline-flex; align-items: center; gap: .4rem;
}

/* Quick Actions */
.gh-actions-grid {
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: .875rem; margin-bottom: 1.5rem;
}
@media(max-width:600px){ .gh-actions-grid{ grid-template-columns: repeat(2,1fr); } }
.gh-action-btn {
    background: #fff; border-radius: 1.25rem;
    padding: 1.25rem .75rem; text-align: center;
    text-decoration: none; color: #344767;
    box-shadow: 0 4px 16px rgba(0,0,0,.06);
    border: 1.5px solid #f0f2f5;
    transition: all .2s ease; display: block;
}
.gh-action-btn:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.1); color: #344767; border-color: #2d7a4f; }
.gh-action-icon {
    width: 50px; height: 50px; border-radius: 1rem;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; margin: 0 auto .75rem;
}
.gh-action-lbl { font-size: .8rem; font-weight: 600; }

/* Section Header */
.gh-sec-head {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 1rem;
}
.gh-sec-title { font-size: .8rem; font-weight: 700; color: #8392ab; text-transform: uppercase; letter-spacing: .8px; }

/* Filter Row */
.gh-filter {
    background: #fff; border-radius: 1.25rem;
    padding: 1rem 1.25rem; margin-bottom: 1.25rem;
    box-shadow: 0 4px 16px rgba(0,0,0,.06);
    display: flex; gap: .75rem; flex-wrap: wrap; align-items: flex-end;
}
.gh-filter-group { display: flex; flex-direction: column; gap: .3rem; flex: 1; min-width: 130px; }
.gh-filter-group label { font-size: .72rem; font-weight: 700; color: #8392ab; text-transform: uppercase; letter-spacing: .5px; }
.gh-filter-group .form-control {
    border-radius: .75rem; border: 1.5px solid #e9ecef;
    font-size: .875rem; padding: .5rem .875rem; min-height: 38px;
}
.gh-filter-group .form-control:focus { border-color: #2d7a4f; box-shadow: 0 0 0 3px rgba(45,122,79,.1); outline: none; }

/* Booking Cards */
.gh-card {
    background: #fff; border-radius: 1.25rem;
    box-shadow: 0 4px 16px rgba(0,0,0,.06);
    border: 1.5px solid #f0f2f5;
    overflow: hidden; margin-bottom: 1rem;
    transition: transform .2s ease, box-shadow .2s ease;
}
.gh-card:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,0,0,.1); }
.gh-card-head {
    padding: 1rem 1.25rem;
    display: flex; align-items: center; gap: 1rem;
    border-bottom: 1px solid #f8f9fa;
}
.gh-card-room-icon {
    width: 46px; height: 46px; border-radius: .875rem;
    background: linear-gradient(135deg, #2d7a4f, #1a5c38);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1.1rem; flex-shrink: 0;
}
.gh-card-title { font-size: 1rem; font-weight: 700; color: #344767; }
.gh-card-sub { font-size: .78rem; color: #8392ab; margin-top: .15rem; }
.gh-card-body {
    padding: 1rem 1.25rem;
    display: grid; grid-template-columns: repeat(3,1fr);
    gap: .75rem; border-bottom: 1px solid #f8f9fa;
}
@media(max-width:480px){ .gh-card-body{ grid-template-columns: repeat(2,1fr); } }
.gh-card-info label { font-size: .68rem; color: #8392ab; text-transform: uppercase; letter-spacing: .5px; display: block; margin-bottom: .2rem; }
.gh-card-info span { font-size: .875rem; font-weight: 600; color: #344767; }
.gh-card-foot {
    padding: .875rem 1.25rem;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: .75rem; background: #fafbfc;
}
.gh-bill-info { display: flex; align-items: center; gap: .875rem; flex-wrap: wrap; }
.gh-bill-amount { font-size: 1.1rem; font-weight: 800; color: #344767; }
.gh-bill-balance { font-size: .78rem; color: #e53935; font-weight: 600; }
.gh-foot-actions { display: flex; gap: .5rem; }

/* Badges */
.gh-badge {
    display: inline-flex; align-items: center; gap: .3rem;
    padding: .3rem .875rem; border-radius: 2rem;
    font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .4px;
}
.gh-badge-pending    { background: #fff3cd; color: #856404; }
.gh-badge-confirmed  { background: #d1ecf1; color: #0c5460; }
.gh-badge-checked_in { background: #d4edda; color: #155724; }
.gh-badge-checked_out{ background: #e2e3e5; color: #383d41; }
.gh-badge-cancelled  { background: #f8d7da; color: #721c24; }
.gh-badge-paid       { background: #d4edda; color: #155724; }
.gh-badge-partial    { background: #fff3cd; color: #856404; }
.gh-badge-unpaid     { background: #f8d7da; color: #721c24; }

/* Empty State */
.gh-empty {
    background: #fff; border-radius: 1.5rem;
    padding: 4rem 2rem; text-align: center;
    box-shadow: 0 4px 16px rgba(0,0,0,.06);
}
.gh-empty-icon {
    width: 90px; height: 90px;
    background: linear-gradient(135deg, #f0f2f5, #e9ecef);
    border-radius: 50%; display: flex; align-items: center;
    justify-content: center; margin: 0 auto 1.5rem;
    font-size: 2.5rem; color: #8392ab;
}
</style>

{{-- ── HERO BANNER ─────────────────────────────────── --}}
<div class="gh-hero">
    <div class="gh-hero-inner">
        <div class="gh-hero-left">
            <div class="gh-avatar">{{ strtoupper(substr($guest->first_name, 0, 1)) }}</div>
            <div>
                <div class="gh-hero-greeting">Welcome back 👋</div>
                <div class="gh-hero-name">{{ $guest->first_name }} {{ $guest->last_name }}</div>
                <div class="gh-hero-sub">{{ $guest->email }}</div>
            </div>
        </div>
        <a href="{{ route('guest.bookings.create') }}" class="gh-hero-btn">
            <i class="fas fa-plus"></i> New Booking
        </a>
    </div>
</div>

{{-- ── STAT PILLS ──────────────────────────────────── --}}
<div class="gh-stats">
    <div class="gh-stat">
        <div class="gh-stat-icon" style="background:linear-gradient(135deg,#e8f5e9,#c8e6c9);">
            <i class="fas fa-calendar-check" style="color:#2d7a4f;"></i>
        </div>
        <div class="gh-stat-val">{{ $bookings->total() }}</div>
        <div class="gh-stat-lbl">Total Bookings</div>
    </div>
    <div class="gh-stat">
        <div class="gh-stat-icon" style="background:linear-gradient(135deg,#e3f2fd,#bbdefb);">
            <i class="fas fa-clock" style="color:#1976d2;"></i>
        </div>
        <div class="gh-stat-val">{{ $activeCount }}</div>
        <div class="gh-stat-lbl">Active</div>
    </div>
    <div class="gh-stat">
        <div class="gh-stat-icon" style="background:linear-gradient(135deg,#fce4ec,#f8bbd0);">
            <i class="fas fa-file-invoice-dollar" style="color:#c2185b;"></i>
        </div>
        <div class="gh-stat-val">{{ $unpaidBills->count() }}</div>
        <div class="gh-stat-lbl">Unpaid Bills</div>
    </div>
    <div class="gh-stat">
        <div class="gh-stat-icon" style="background:linear-gradient(135deg,#f3e5f5,#e1bee7);">
            <i class="fas fa-check-double" style="color:#7b1fa2;"></i>
        </div>
        <div class="gh-stat-val">{{ $checkedOut }}</div>
        <div class="gh-stat-lbl">Completed</div>
    </div>
</div>

{{-- ── ALERT STRIPS ────────────────────────────────── --}}
@if($unpaidBills->count() > 0)
<div class="gh-strip gh-strip-warn">
    <i class="fas fa-exclamation-triangle"></i>
    <div style="flex:1;">
        <strong>{{ $unpaidBills->count() }} unpaid bill{{ $unpaidBills->count() > 1 ? 's' : '' }}</strong> — please settle your balance to avoid inconvenience.
    </div>
    <a href="{{ route('guest.bills.index') }}" class="btn btn-sm" style="background:#fb8c00;color:#fff;border-radius:.75rem;white-space:nowrap;">Pay Now</a>
</div>
@endif

{{-- ── ACTIVE STAY CARD ────────────────────────────── --}}
@if($activeBooking)
<div class="gh-stay-card">
    <div>
        <div class="gh-stay-label">
            @if($activeBooking->status === 'checked_in') Currently Staying
            @else Upcoming Stay
            @endif
        </div>
        <div class="gh-stay-room">Room {{ $activeBooking->room_number }}</div>
        <div class="gh-stay-dates">
            <i class="fas fa-sign-in-alt"></i> {{ $activeBooking->check_in->format('M d') }}
            &nbsp;→&nbsp;
            <i class="fas fa-sign-out-alt"></i> {{ $activeBooking->check_out->format('M d, Y') }}
            &nbsp;·&nbsp; {{ $activeBooking->check_in->diffInDays($activeBooking->check_out) }} night(s)
        </div>
    </div>
    <div style="display:flex;flex-direction:column;align-items:flex-end;gap:.75rem;">
        <span class="gh-stay-badge">
            @if($activeBooking->status === 'checked_in')
                <i class="fas fa-circle" style="color:#69f0ae;font-size:.5rem;"></i> Checked In
            @else
                <i class="fas fa-check-circle"></i> Confirmed
            @endif
        </span>
        <a href="{{ route('guest.bookings.show', $activeBooking) }}" class="gh-hero-btn" style="font-size:.8rem;padding:.5rem 1rem;">
            View Details <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>
@endif

{{-- ── QUICK ACTIONS ───────────────────────────────── --}}
<div class="gh-actions-grid">
    <a href="{{ route('guest.bookings.create') }}" class="gh-action-btn">
        <div class="gh-action-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
            <i class="fas fa-plus"></i>
        </div>
        <div class="gh-action-lbl">Book Room</div>
    </a>
    <a href="{{ route('guest.bills.index') }}" class="gh-action-btn">
        <div class="gh-action-icon" style="background:linear-gradient(135deg,#1976d2,#1565c0);color:#fff;">
            <i class="fas fa-file-invoice-dollar"></i>
        </div>
        <div class="gh-action-lbl">My Bills</div>
    </a>
    <a href="{{ route('guest.service-requests.index') }}" class="gh-action-btn">
        <div class="gh-action-icon" style="background:linear-gradient(135deg,#fb8c00,#f57c00);color:#fff;">
            <i class="fas fa-concierge-bell"></i>
        </div>
        <div class="gh-action-lbl">Services</div>
    </a>
    <a href="{{ route('guest.profile.index') }}" class="gh-action-btn">
        <div class="gh-action-icon" style="background:linear-gradient(135deg,#8e24aa,#6a1b9a);color:#fff;">
            <i class="fas fa-user-circle"></i>
        </div>
        <div class="gh-action-lbl">Profile</div>
    </a>
</div>

{{-- ── BOOKINGS FEED ───────────────────────────────── --}}
<div class="gh-sec-head">
    <div class="gh-sec-title"><i class="fas fa-list"></i> My Bookings</div>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('dashboard') }}">
    <div class="gh-filter">
        <div class="gh-filter-group">
            <label>From</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="gh-filter-group">
            <label>To</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div class="gh-filter-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">All</option>
                @foreach(['pending','confirmed','checked_in','checked_out','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_',' ',$s)) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;gap:.5rem;padding-bottom:1px;">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i></a>
        </div>
    </div>
</form>

{{-- Cards --}}
@if($bookings->count() > 0)
    @foreach($bookings as $booking)
    <div class="gh-card">
        <div class="gh-card-head">
            <div class="gh-card-room-icon"><i class="fas fa-door-open"></i></div>
            <div style="flex:1;">
                <div class="gh-card-title">Room {{ $booking->room_number }}</div>
                <div class="gh-card-sub">
                    #{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}
                    &middot; {{ $booking->created_at->diffForHumans() }}
                </div>
            </div>
            <span class="gh-badge gh-badge-{{ $booking->status }}">
                @if($booking->status=='pending') <i class="fas fa-clock"></i> Pending
                @elseif($booking->status=='confirmed') <i class="fas fa-check-circle"></i> Confirmed
                @elseif($booking->status=='checked_in') <i class="fas fa-door-open"></i> Checked In
                @elseif($booking->status=='checked_out') <i class="fas fa-check"></i> Checked Out
                @else <i class="fas fa-times-circle"></i> Cancelled
                @endif
            </span>
        </div>

        <div class="gh-card-body">
            <div class="gh-card-info">
                <label><i class="fas fa-sign-in-alt"></i> Check-In</label>
                <span>{{ $booking->check_in->format('M d, Y') }}</span>
            </div>
            <div class="gh-card-info">
                <label><i class="fas fa-sign-out-alt"></i> Check-Out</label>
                <span>{{ $booking->check_out->format('M d, Y') }}</span>
            </div>
            <div class="gh-card-info">
                <label><i class="fas fa-moon"></i> Nights</label>
                <span>{{ $booking->check_in->diffInDays($booking->check_out) }}</span>
            </div>
        </div>

        <div class="gh-card-foot">
            <div class="gh-bill-info">
                @if($booking->bill)
                    <div>
                        <div style="font-size:.68rem;color:#8392ab;text-transform:uppercase;letter-spacing:.5px;">Total</div>
                        <div class="gh-bill-amount">&#8369;{{ number_format($booking->bill->total_amount, 2) }}</div>
                    </div>
                    <span class="gh-badge gh-badge-{{ $booking->bill->payment_status }}">
                        @if($booking->bill->payment_status=='paid') <i class="fas fa-check-circle"></i> Paid
                        @elseif($booking->bill->payment_status=='partial') <i class="fas fa-adjust"></i> Partial
                        @else <i class="fas fa-times-circle"></i> Unpaid
                        @endif
                    </span>
                    @if($booking->bill->payment_status !== 'paid')
                        <div class="gh-bill-balance">
                            Balance: &#8369;{{ number_format($booking->bill->total_amount - ($booking->bill->paid_amount ?? 0), 2) }}
                        </div>
                    @endif
                @else
                    <span style="font-size:.8rem;color:#8392ab;"><i class="fas fa-info-circle"></i> No bill yet</span>
                @endif
            </div>
            <div class="gh-foot-actions">
                <a href="{{ route('guest.bookings.show', $booking) }}" class="btn btn-info btn-sm" title="View"><i class="fas fa-eye"></i></a>
                @if(in_array($booking->status, ['pending','confirmed']))
                    <a href="{{ route('guest.bookings.edit', $booking) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                @endif
                @if($booking->bill)
                    <a href="{{ route('guest.bills.show', $booking->bill) }}" class="btn btn-success btn-sm" title="Bill"><i class="fas fa-file-invoice-dollar"></i></a>
                @endif
            </div>
        </div>
    </div>
    @endforeach

    @if($bookings->hasPages())
        <div style="margin-top:1rem;">{{ $bookings->links() }}</div>
    @endif

@else
<div class="gh-empty">
    <div class="gh-empty-icon"><i class="fas fa-calendar-plus"></i></div>
    <h5 style="color:#344767;font-weight:700;margin-bottom:.5rem;">No bookings yet</h5>
    <p style="color:#8392ab;margin-bottom:1.5rem;">Start your stay at Casa Rafael by making your first booking.</p>
    <a href="{{ route('guest.bookings.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Book a Room
    </a>
</div>
@endif

@endsection
