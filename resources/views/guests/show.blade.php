@extends('layouts.app')

@section('title', 'Guest Profile')
@section('page-title', 'Guest Profile')

@section('content')
<div class="dash-header" style="background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%);">
    <div>
        <h3><i class="fas fa-user-circle"></i> {{ $guest->full_name }}</h3>
        <p>Complete guest information and booking history</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('guests.edit',$guest) }}" class="quick-action-btn" style="background:#fff; color:#2d7a4f;"><i class="fas fa-edit"></i> Edit</a>
        <a href="{{ route('guests.folio',$guest) }}" class="quick-action-btn" style="background:rgba(255,255,255,.2); color:#fff; border:2px solid #fff;"><i class="fas fa-file-alt"></i> Folio</a>
        <a href="{{ route('guests.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.15); color:#fff; border:2px solid rgba(255,255,255,.5);"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
</div>

<div style="display:grid; grid-template-columns:2fr 1fr; gap:1.5rem; align-items:start;">
    <div class="card">
        <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5;">
            <h6 class="section-title mb-0"><i class="fas fa-user"></i> Personal Information</h6>
        </div>
        <div class="card-body" style="padding:1.5rem;">
            @php
                $fields = [
                    ['label'=>'Full Name',   'value'=>$guest->full_name,  'bold'=>true],
                    ['label'=>'Email',       'value'=>$guest->email,      'icon'=>'fa-envelope'],
                    ['label'=>'Phone',       'value'=>$guest->phone,      'icon'=>'fa-phone'],
                    ['label'=>'Date of Birth','value'=>$guest->date_of_birth ? $guest->date_of_birth->format('M d, Y') : null],
                    ['label'=>'Nationality', 'value'=>$guest->nationality],
                    ['label'=>'ID Type',     'value'=>$guest->id_type],
                    ['label'=>'ID Number',   'value'=>$guest->id_number],
                ];
            @endphp
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                <div>
                    <div class="stat-label">Full Name</div>
                    <p style="color:#344767; font-weight:700; margin:.35rem 0 0;">{{ $guest->full_name }}</p>
                </div>
                <div>
                    <div class="stat-label">Guest Type</div>
                    <p style="margin:.35rem 0 0;">
                        @if($guest->guest_type=='vip') <span class="badge-modern badge-cancelled">VIP</span>
                        @elseif($guest->guest_type=='corporate') <span class="badge-modern badge-confirmed">Corporate</span>
                        @else <span class="badge-modern" style="background:#e9ecef; color:#67748e;">Regular</span>
                        @endif
                    </p>
                </div>
                <div>
                    <div class="stat-label">Email</div>
                    <p style="color:#344767; font-size:.875rem; margin:.35rem 0 0;"><i class="fas fa-envelope" style="color:#8392ab;"></i> {{ $guest->email }}</p>
                </div>
                <div>
                    <div class="stat-label">Phone</div>
                    <p style="color:#344767; font-size:.875rem; margin:.35rem 0 0;"><i class="fas fa-phone" style="color:#8392ab;"></i> {{ $guest->phone }}</p>
                </div>
                @if($guest->date_of_birth)
                <div>
                    <div class="stat-label">Date of Birth</div>
                    <p style="color:#344767; font-size:.875rem; margin:.35rem 0 0;">{{ $guest->date_of_birth->format('M d, Y') }}</p>
                </div>
                @endif
                @if($guest->nationality)
                <div>
                    <div class="stat-label">Nationality</div>
                    <p style="color:#344767; font-size:.875rem; margin:.35rem 0 0;">{{ $guest->nationality }}</p>
                </div>
                @endif
                @if($guest->id_type)
                <div>
                    <div class="stat-label">ID Type</div>
                    <p style="color:#344767; font-size:.875rem; margin:.35rem 0 0;">{{ $guest->id_type }}</p>
                </div>
                @endif
                @if($guest->id_number)
                <div>
                    <div class="stat-label">ID Number</div>
                    <p style="color:#344767; font-size:.875rem; margin:.35rem 0 0;">{{ $guest->id_number }}</p>
                </div>
                @endif
            </div>
            @if($guest->address || $guest->city || $guest->country)
            <div style="margin-top:1.25rem; padding-top:1.25rem; border-top:1px solid #f0f2f5;">
                <div class="stat-label">Address</div>
                <p style="color:#344767; font-size:.875rem; margin:.35rem 0 0; line-height:1.6;">
                    @if($guest->address){{ $guest->address }}<br>@endif
                    {{ $guest->city }}{{ $guest->city && ($guest->state || $guest->country) ? ', ' : '' }}{{ $guest->state }}{{ $guest->state && $guest->country ? ', ' : '' }}{{ $guest->country }} {{ $guest->zip_code }}
                </p>
            </div>
            @endif
            @if($guest->preferences)
            <div style="margin-top:1.25rem; padding-top:1.25rem; border-top:1px solid #f0f2f5;">
                <div class="stat-label">Preferences</div>
                <p style="color:#344767; font-size:.875rem; margin:.35rem 0 0; line-height:1.6;">{{ $guest->preferences }}</p>
            </div>
            @endif
            @if($guest->notes)
            <div style="margin-top:1.25rem; padding-top:1.25rem; border-top:1px solid #f0f2f5;">
                <div class="stat-label">Notes</div>
                <p style="color:#344767; font-size:.875rem; margin:.35rem 0 0; line-height:1.6;">{{ $guest->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5;">
            <h6 class="section-title mb-0"><i class="fas fa-chart-bar"></i> Quick Stats</h6>
        </div>
        <div class="card-body" style="padding:1.5rem;">
            <div style="margin-bottom:1.5rem;">
                <div class="stat-label">Total Bookings</div>
                <div class="stat-value" style="margin-top:.35rem;">{{ $bookings->count() }}</div>
            </div>
            <div>
                <div class="stat-label">Member Since</div>
                <p style="color:#344767; font-size:.875rem; margin:.35rem 0 0;">{{ $guest->created_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>
</div>

@if($bookings->count() > 0)
<div class="card" style="margin-top:1.5rem;">
    <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5;">
        <h6 class="section-title mb-0"><i class="fas fa-history"></i> Booking History</h6>
    </div>
    <div class="card-body" style="padding:0; overflow-x:auto;">
        <table class="table-modern">
            <thead>
                <tr><th>Booking ID</th><th>Room</th><th>Check In</th><th>Check Out</th><th>Status</th><th>Amount</th><th>Payment</th></tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td><strong style="color:#2d7a4f;">#{{ $booking->id }}</strong></td>
                    <td><span class="badge-modern badge-confirmed">{{ $booking->room_number }}</span></td>
                    <td style="color:#67748e;">{{ $booking->check_in->format('M d, Y') }}</td>
                    <td style="color:#67748e;">{{ $booking->check_out->format('M d, Y') }}</td>
                    <td><span class="badge-modern badge-{{ $booking->status }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span></td>
                    <td><strong style="color:#344767;">&#8369;{{ $booking->bill ? number_format($booking->bill->total_amount,2) : '0.00' }}</strong></td>
                    <td>
                        @if($booking->bill)
                            <span class="badge-modern badge-{{ $booking->bill->payment_status }}">{{ ucfirst($booking->bill->payment_status) }}</span>
                        @else <span style="color:#8392ab;">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
