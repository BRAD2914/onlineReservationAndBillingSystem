@extends('layouts.app')
@section('title', 'Amenities & Service Requests')
@section('page-title', 'Amenities & Service Requests')
@section('content')

{{-- Hero --}}
<div class="g-hero">
    <div class="g-hero-left">
        <div class="g-hero-icon"><i class="fas fa-concierge-bell"></i></div>
        <div class="g-hero-text">
            <h3>Amenities &amp; Service Requests</h3>
            <p>Request additional amenities or services for your stay</p>
        </div>
    </div>
    @if($activeBookings->count() > 0)
    <a href="{{ route('guest.service-requests.create') }}" class="g-hero-btn">
        <i class="fas fa-plus"></i> New Request
    </a>
    @endif
</div>

@if($activeBookings->count() === 0)
<div class="g-empty">
    <div class="g-empty-icon"><i class="fas fa-calendar-times"></i></div>
    <h5 style="color:#344767;font-weight:700;margin-bottom:.5rem;">No Active Bookings</h5>
    <p style="color:#8392ab;margin-bottom:1.5rem;">You need an active booking to request services.</p>
    <a href="{{ route('guest.bookings.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Book a Room</a>
</div>
@else

{{-- Stats --}}
@php
    $totalReqs     = $requests->count();
    $pendingReqs   = $requests->where('status','pending')->count();
    $completedReqs = $requests->where('status','completed')->count();
    $totalSpent    = $requests->where('status','completed')->sum('amount');
@endphp
<div class="g-stats" style="grid-template-columns:repeat(4,1fr);">
    <div class="g-stat">
        <div class="g-stat-icon" style="background:linear-gradient(135deg,#e8f5e9,#c8e6c9);"><i class="fas fa-list" style="color:#2d7a4f;"></i></div>
        <div class="g-stat-val">{{ $totalReqs }}</div>
        <div class="g-stat-lbl">Total</div>
    </div>
    <div class="g-stat">
        <div class="g-stat-icon" style="background:linear-gradient(135deg,#fff8e1,#ffecb3);"><i class="fas fa-clock" style="color:#f57c00;"></i></div>
        <div class="g-stat-val">{{ $pendingReqs }}</div>
        <div class="g-stat-lbl">Pending</div>
    </div>
    <div class="g-stat">
        <div class="g-stat-icon" style="background:linear-gradient(135deg,#d4edda,#b2dfdb);"><i class="fas fa-check-double" style="color:#155724;"></i></div>
        <div class="g-stat-val">{{ $completedReqs }}</div>
        <div class="g-stat-lbl">Completed</div>
    </div>
    <div class="g-stat">
        <div class="g-stat-icon" style="background:linear-gradient(135deg,#e3f2fd,#bbdefb);"><i class="fas fa-peso-sign" style="color:#1976d2;"></i></div>
        <div class="g-stat-val" style="font-size:1rem;">&#8369;{{ number_format($totalSpent,0) }}</div>
        <div class="g-stat-lbl">Total Spent</div>
    </div>
</div>

{{-- Requests list --}}
<div class="g-card">
    <div class="g-card-head">
        <div class="g-card-title">
            <div class="g-card-title-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;"><i class="fas fa-list"></i></div>
            My Requests
        </div>
        <a href="{{ route('guest.service-requests.create') }}" class="g-hero-btn" style="font-size:.8rem;padding:.5rem 1rem;background:linear-gradient(135deg,#2d7a4f,#1a5c38);border:none;">
            <i class="fas fa-plus"></i> New Request
        </a>
    </div>

    @if($requests->count() > 0)
    @php $grouped = $requests->groupBy(fn($r) => $r->created_at->format('Y-m-d').'|'.$r->booking_id); @endphp
    <div class="g-card-body-flush">
        @foreach($grouped as $groupKey => $groupReqs)
        @php [$date,$bookingId] = explode('|',$groupKey); $booking = $groupReqs->first()->booking; @endphp
        <div style="border-bottom:1px solid #f0f2f5;">
            {{-- Group header --}}
            <div onclick="toggleGroup('grp-{{ $loop->index }}')"
                 style="padding:1rem 1.5rem;cursor:pointer;display:flex;align-items:center;justify-content:space-between;background:#fafbfc;transition:background .2s;"
                 onmouseover="this.style.background='#f0fdf4'" onmouseout="this.style.background='#fafbfc'">
                <div style="display:flex;align-items:center;gap:.875rem;">
                    <div style="width:42px;height:42px;background:linear-gradient(135deg,#2d7a4f,#1a5c38);border-radius:.875rem;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.95rem;flex-shrink:0;">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;color:#344767;font-size:.9rem;">{{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</div>
                        <div style="font-size:.75rem;color:#8392ab;">
                            Booking #{{ $booking->id }} · Room {{ $booking->room_number }}
                            · {{ $groupReqs->count() }} {{ Str::plural('request',$groupReqs->count()) }}
                            · &#8369;{{ number_format($groupReqs->sum('amount'),2) }}
                        </div>
                    </div>
                </div>
                <i class="fas fa-chevron-down" id="icon-grp-{{ $loop->index }}"
                   style="color:#8392ab;transition:transform .3s;{{ $loop->first ? 'transform:rotate(180deg)' : '' }}"></i>
            </div>

            {{-- Group rows --}}
            <div id="grp-{{ $loop->index }}" style="{{ $loop->first ? '' : 'display:none;' }}">
                @foreach($groupReqs as $req)
                <div style="display:flex;align-items:center;justify-content:space-between;padding:.875rem 1.5rem;border-top:1px solid #f8f9fa;flex-wrap:wrap;gap:.75rem;">
                    <div style="display:flex;align-items:center;gap:.875rem;flex:1;min-width:200px;">
                        <div style="width:38px;height:38px;background:#f0f2f5;border-radius:.75rem;display:flex;align-items:center;justify-content:center;color:#8392ab;font-size:.9rem;flex-shrink:0;">
                            <i class="fas fa-concierge-bell"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;color:#344767;font-size:.875rem;">
                                {{ $req->service ? $req->service->name : ucwords(str_replace('_',' ',$req->service_type)) }}
                            </div>
                            @if($req->description)
                            <div style="font-size:.75rem;color:#8392ab;">{{ Str::limit($req->description,60) }}</div>
                            @endif
                            @if($req->staff_notes)
                            <div style="font-size:.75rem;color:#2d7a4f;margin-top:.2rem;"><i class="fas fa-comment"></i> {{ Str::limit($req->staff_notes,50) }}</div>
                            @endif
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:.875rem;flex-wrap:wrap;">
                        <strong style="color:#344767;">&#8369;{{ number_format($req->amount,2) }}</strong>
                        <span class="g-badge g-badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span>
                        <div style="font-size:.75rem;color:#8392ab;">{{ $req->created_at->format('g:i A') }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="g-card-body" style="text-align:center;padding:3rem;">
        <div class="g-empty-icon" style="margin:0 auto 1rem;"><i class="fas fa-inbox"></i></div>
        <p style="color:#8392ab;margin-bottom:1.25rem;">No service requests yet</p>
        <a href="{{ route('guest.service-requests.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Make Your First Request</a>
    </div>
    @endif
</div>

{{-- Available services preview --}}
@if($services->flatten()->count() > 0)
<div class="g-card">
    <div class="g-card-head">
        <div class="g-card-title">
            <div class="g-card-title-icon" style="background:linear-gradient(135deg,#fb8c00,#f57c00);color:#fff;"><i class="fas fa-star"></i></div>
            Available Services
        </div>
        <a href="{{ route('guest.service-requests.create') }}" class="g-badge" style="background:#e8f5e9;color:#2d7a4f;text-decoration:none;">Request Now</a>
    </div>
    <div class="g-card-body">
        <div class="g-service-grid">
            @foreach($services as $categoryServices)
            @foreach($categoryServices->take(4) as $service)
            <div style="border:1.5px solid #e9ecef;border-radius:1rem;padding:1rem;display:flex;align-items:center;gap:.875rem;transition:all .2s;"
                 onmouseover="this.style.borderColor='#2d7a4f';this.style.background='#f0fdf4'" onmouseout="this.style.borderColor='#e9ecef';this.style.background='#fff'">
                <div style="width:42px;height:42px;background:linear-gradient(135deg,#2d7a4f,#1a5c38);border-radius:.875rem;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem;flex-shrink:0;">
                    <i class="fas {{ $service->icon ?? 'fa-concierge-bell' }}"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:700;color:#344767;font-size:.875rem;">{{ $service->name }}</div>
                    <div style="font-size:.8rem;color:#2d7a4f;font-weight:600;">&#8369;{{ number_format($service->price,2) }} {{ $service->unit }}</div>
                </div>
            </div>
            @endforeach
            @endforeach
        </div>
        <div style="text-align:center;margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid #f0f2f5;">
            <a href="{{ route('guest.service-requests.create') }}" class="btn btn-primary"><i class="fas fa-arrow-right"></i> View All & Request</a>
        </div>
    </div>
</div>
@endif

@endif

<script>
function toggleGroup(id) {
    const el = document.getElementById(id);
    const icon = document.getElementById('icon-'+id);
    const show = el.style.display === 'none';
    el.style.display = show ? 'block' : 'none';
    icon.style.transform = show ? 'rotate(180deg)' : 'rotate(0deg)';
}
</script>
@endsection
