@extends('layouts.app')
@section('title', 'Room '.$room->room_number)
@section('page-title', 'Room Details')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-door-open"></i> Room {{ $room->room_number }}</h3>
        <p>{{ $room->room_type }} &bull; Floor {{ $room->floor ?? 'N/A' }}</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('rooms.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <a href="{{ route('rooms.edit', $room) }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-edit"></i> Edit Room
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">
    {{-- Room Details --}}
    <div class="card">
        <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-info-circle"></i> Room Information</h6></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">
                <div><div class="detail-label">Room Number</div><div class="detail-value" style="font-size:1.25rem;">{{ $room->room_number }}</div></div>
                <div><div class="detail-label">Room Type</div><div class="detail-value">{{ $room->room_type }}</div></div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">
                <div><div class="detail-label">Rate per Night</div><div class="detail-value">&#8369;{{ number_format($room->rate_per_night,2) }}</div></div>
                <div><div class="detail-label">Capacity</div><div class="detail-value"><i class="fas fa-users"></i> {{ $room->capacity }} {{ $room->capacity>1?'guests':'guest' }}</div></div>
                <div><div class="detail-label">Floor</div><div class="detail-value">{{ $room->floor ?? '—' }}</div></div>
            </div>
            @if($room->description)
            <div style="margin-bottom:1rem;"><div class="detail-label">Description</div><p style="color:#344767;font-size:.875rem;margin:.35rem 0 0;line-height:1.6;">{{ $room->description }}</p></div>
            @endif
            @if($room->getAmenities()->isNotEmpty())
            <div>
                <div class="detail-label">Amenities</div>
                <div style="display:flex;flex-wrap:wrap;gap:.4rem;margin-top:.35rem;">
                    @foreach($room->getAmenities() as $amenity)
                    <span style="background:#e8f5e9;color:#2d7a4f;font-size:.78rem;font-weight:600;padding:3px 10px;border-radius:20px;">
                        @if($amenity->icon)<i class="fas {{ $amenity->icon }}"></i> @endif{{ $amenity->name }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Status + Stats --}}
    <div>
        <div class="card mb-4">
            <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-circle"></i> Status</h6></div>
            <div class="card-body" style="text-align:center;padding:1.5rem;">
                @php
                $statusCfg = [
                    'available'   => ['#43a047','check','Available','Ready for booking'],
                    'occupied'    => ['#c0392b','user','Occupied','Currently in use'],
                    'maintenance' => ['#e8a020','tools','Maintenance','Under maintenance'],
                    'reserved'    => ['#2d7a4f','bookmark','Reserved','Reserved for guest'],
                ];
                [$sc,$si,$sl,$sd] = $statusCfg[$room->status] ?? ['#78909c','question','Unknown',''];
                @endphp
                <div style="width:80px;height:80px;margin:0 auto 1rem;background:{{ $sc }};border-radius:50%;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-{{ $si }}" style="font-size:2rem;color:#fff;"></i>
                </div>
                <h5 style="color:{{ $sc }};margin-bottom:.5rem;">{{ $sl }}</h5>
                <p style="color:#67748e;font-size:.875rem;margin:0;">{{ $sd }}</p>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-chart-bar"></i> Quick Stats</h6></div>
            <div class="card-body">
                <div style="margin-bottom:1rem;">
                    <div class="detail-label">Total Bookings</div>
                    <div style="color:#344767;font-size:1.5rem;font-weight:700;">{{ $room->bookings->count() }}</div>
                </div>
                <div>
                    <div class="detail-label">Created</div>
                    <div class="detail-value">{{ $room->created_at->format('M d, Y') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Booking History --}}
@if($room->bookings->count() > 0)
<div class="card">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-history"></i> Recent Booking History</h6></div>
    <div class="card-body p-0">
        <table class="table-modern" style="width:100%;">
            <thead><tr>
                <th>Booking ID</th><th>Guest</th><th>Check In</th><th>Check Out</th><th>Status</th><th>Actions</th>
            </tr></thead>
            <tbody>
                @foreach($room->bookings->take(10) as $booking)
                <tr>
                    <td><strong style="color:#2d7a4f;">#{{ $booking->id }}</strong></td>
                    <td>{{ $booking->guest_name }}</td>
                    <td>{{ $booking->check_in->format('M d, Y') }}</td>
                    <td>{{ $booking->check_out->format('M d, Y') }}</td>
                    <td><span class="badge-modern badge-{{ $booking->status }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span></td>
                    <td>
                        <a href="{{ route('bookings.edit', $booking) }}" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;padding:.4rem .9rem;font-size:.8rem;">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<style>
.detail-label { color:#67748e; font-size:.75rem; text-transform:uppercase; font-weight:700; margin-bottom:.3rem; }
.detail-value { color:#344767; font-size:.9rem; font-weight:600; }
</style>
@endsection
