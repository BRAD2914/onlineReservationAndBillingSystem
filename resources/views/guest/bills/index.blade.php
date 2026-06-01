@extends('layouts.app')
@section('title', 'My Bills')
@section('page-title', 'My Bills')
@section('content')
@php
    $totalAmount  = $bills->sum('total_amount');
    $totalPaid    = $bills->sum('paid_amount');
    $totalBalance = $totalAmount - $totalPaid;
    // Use accessor-computed status (paid_amount vs total_amount) not stale DB field
    $paidCount    = $bills->filter(fn($b) => $b->payment_status === 'paid')->count();
    $unpaidCount  = $bills->filter(fn($b) => in_array($b->payment_status, ['unpaid','partial']))->count();
@endphp

{{-- Hero --}}
<div class="g-hero">
    <div class="g-hero-left">
        <div class="g-hero-icon"><i class="fas fa-file-invoice-dollar"></i></div>
        <div class="g-hero-text">
            <h3>My Bills</h3>
            <p>View and manage your billing statements</p>
        </div>
    </div>
</div>

{{-- Stats --}}
<div class="g-stats">
    <div class="g-stat">
        <div class="g-stat-icon" style="background:linear-gradient(135deg,#e8f5e9,#c8e6c9);">
            <i class="fas fa-file-invoice" style="color:#2d7a4f;"></i>
        </div>
        <div class="g-stat-val">{{ $bills->count() }}</div>
        <div class="g-stat-lbl">Total Bills</div>
    </div>
    <div class="g-stat">
        <div class="g-stat-icon" style="background:linear-gradient(135deg,#d4edda,#b2dfdb);">
            <i class="fas fa-check-circle" style="color:#155724;"></i>
        </div>
        <div class="g-stat-val">{{ $paidCount }}</div>
        <div class="g-stat-lbl">Paid</div>
    </div>
    <div class="g-stat">
        <div class="g-stat-icon" style="background:linear-gradient(135deg,#e3f2fd,#bbdefb);">
            <i class="fas fa-peso-sign" style="color:#1976d2;"></i>
        </div>
        <div class="g-stat-val" style="font-size:1.1rem;">&#8369;{{ number_format($totalAmount,2) }}</div>
        <div class="g-stat-lbl">Total Billed</div>
    </div>
    <div class="g-stat">
        <div class="g-stat-icon" style="background:{{ $totalBalance > 0 ? 'linear-gradient(135deg,#fce4ec,#f8bbd0)' : 'linear-gradient(135deg,#d4edda,#b2dfdb)' }};">
            <i class="fas fa-{{ $totalBalance > 0 ? 'exclamation-circle' : 'check-double' }}"
               style="color:{{ $totalBalance > 0 ? '#c2185b' : '#155724' }};"></i>
        </div>
        <div class="g-stat-val" style="font-size:1.1rem; color:{{ $totalBalance > 0 ? '#c2185b' : '#155724' }};">
            &#8369;{{ number_format($totalBalance,2) }}
        </div>
        <div class="g-stat-lbl">Balance Due</div>
    </div>
</div>

{{-- Unpaid alert --}}
@if($unpaidCount > 0)
<div class="g-alert g-alert-warning">
    <i class="fas fa-exclamation-triangle"></i>
    <div style="flex:1;">You have <strong>{{ $unpaidCount }} unpaid bill{{ $unpaidCount > 1 ? 's' : '' }}</strong>. Please settle your balance at your earliest convenience.</div>
</div>
@endif

{{-- Filter --}}
<form method="GET" action="{{ route('guest.bills.index') }}">
    <div class="g-filter">
        <div class="g-filter-group">
            <label>Search</label>
            <input type="text" name="search" class="form-control" placeholder="Room or Bill ID..." value="{{ request('search') }}">
        </div>
        <div class="g-filter-group">
            <label>Status</label>
            <select name="payment_status" class="form-control">
                <option value="">All</option>
                <option value="paid"    {{ request('payment_status')=='paid'    ? 'selected':'' }}>Paid</option>
                <option value="partial" {{ request('payment_status')=='partial' ? 'selected':'' }}>Partial</option>
                <option value="unpaid"  {{ request('payment_status')=='unpaid'  ? 'selected':'' }}>Unpaid</option>
            </select>
        </div>
        <div class="g-filter-group">
            <label>From</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="g-filter-group">
            <label>To</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div style="display:flex;gap:.5rem;padding-bottom:1px;">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
            <a href="{{ route('guest.bills.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i></a>
        </div>
    </div>
</form>

{{-- Bills list --}}
@forelse($bills as $bill)
<div class="g-card">
    <div class="g-card-head">
        <div class="g-card-title">
            <div class="g-card-title-icon" style="background:linear-gradient(135deg,#344767,#1a2332);color:#fff;">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div>
                <div>Bill #{{ str_pad($bill->id,3,'0',STR_PAD_LEFT) }}</div>
                <div style="font-size:.75rem;font-weight:400;color:#8392ab;">
                    Room {{ $bill->booking->room_number }} &middot;
                    {{ $bill->booking->check_in->format('M d') }} – {{ $bill->booking->check_out->format('M d, Y') }}
                </div>
            </div>
        </div>
        <span class="g-badge g-badge-{{ $bill->payment_status }}">
            @if($bill->payment_status=='paid') <i class="fas fa-check-circle"></i> Paid
            @elseif($bill->payment_status=='partial') <i class="fas fa-adjust"></i> Partial
            @else <i class="fas fa-times-circle"></i> Unpaid
            @endif
        </span>
    </div>
    <div class="g-card-body">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
            <div style="display:flex;gap:2rem;flex-wrap:wrap;">
                <div>
                    <div style="font-size:.7rem;color:#8392ab;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.25rem;">Total Amount</div>
                    <div style="font-size:1.4rem;font-weight:800;color:#344767;">&#8369;{{ number_format($bill->total_amount,2) }}</div>
                </div>
                @if($bill->paid_amount > 0)
                <div>
                    <div style="font-size:.7rem;color:#8392ab;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.25rem;">Amount Paid</div>
                    <div style="font-size:1.1rem;font-weight:700;color:#2d7a4f;">&#8369;{{ number_format($bill->paid_amount,2) }}</div>
                </div>
                @endif
                @if($bill->payment_status !== 'paid')
                <div>
                    <div style="font-size:.7rem;color:#8392ab;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.25rem;">Balance Due</div>
                    <div style="font-size:1.1rem;font-weight:700;color:#e53935;">&#8369;{{ number_format($bill->total_amount - $bill->paid_amount,2) }}</div>
                </div>
                @endif
            </div>
            <a href="{{ route('guest.bills.show', $bill->id) }}" class="g-action-link g-action-primary" style="padding:.625rem 1.25rem;">
                <i class="fas fa-eye"></i> View Details
            </a>
        </div>
    </div>
</div>
@empty
<div class="g-empty">
    <div class="g-empty-icon"><i class="fas fa-file-invoice"></i></div>
    <h5 style="color:#344767;font-weight:700;margin-bottom:.5rem;">No bills yet</h5>
    <p style="color:#8392ab;margin-bottom:1.5rem;">Your billing statements will appear here once created.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary"><i class="fas fa-home"></i> Back to Dashboard</a>
</div>
@endforelse

@if($bills->hasPages())
<div style="margin-top:1rem;">{{ $bills->links() }}</div>
@endif
@endsection
