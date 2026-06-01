@extends('layouts.app')
@section('title', 'Request #' . $serviceRequest->id)
@section('page-title', 'Request Details')
@section('content')

@php
$sc = ['pending'=>['#fff8e1','#856404'],'approved'=>['#e8f5e9','#1a5c38'],'completed'=>['#e3f2fd','#1565c0'],'rejected'=>['#fce4ec','#c62828']];
[$sbg,$stxt] = $sc[$serviceRequest->status] ?? ['#f1f5f9','#64748b'];
$isAmenity = in_array($serviceRequest->service_type, ['amenity','extras']);
@endphp

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-{{ $isAmenity ? 'star' : 'concierge-bell' }}"></i> Request #{{ $serviceRequest->id }}</h3>
        <p>{{ $isAmenity ? 'Amenity' : 'Service' }} request for {{ $serviceRequest->booking?->guest?->first_name ?? $serviceRequest->booking?->guest_name }}</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('service-requests.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

<div style="display:grid;grid-template-columns:1fr 360px;gap:1.5rem;align-items:start;">

    {{-- LEFT: Main details --}}
    <div>
        <div class="card mb-3">
            <div class="card-body" style="padding:1.75rem;">

                {{-- Header row --}}
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;margin-bottom:.4rem;">
                            {{ $isAmenity ? 'Amenity' : 'Service' }} · {{ ucwords(str_replace('_',' ',$serviceRequest->service_type)) }}
                        </div>
                        <h5 style="margin:0;color:#1e293b;font-weight:700;">
                            {{ $serviceRequest->service?->name ?? ucwords(str_replace('_',' ',$serviceRequest->service_type)) }}
                        </h5>
                    </div>
                    <span style="background:{{ $sbg }};color:{{ $stxt }};padding:.35rem .9rem;border-radius:20px;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;">
                        {{ ucfirst($serviceRequest->status) }}
                    </span>
                </div>

                {{-- Details grid --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.5rem;">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin-bottom:.3rem;">Description</div>
                        <p style="margin:0;color:#344767;font-size:.875rem;line-height:1.6;white-space:pre-wrap;">{{ $serviceRequest->description }}</p>
                    </div>
                    <div>
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin-bottom:.3rem;">Amount</div>
                        <div style="font-size:1.75rem;font-weight:800;color:#2d7a4f;line-height:1;">&#8369;{{ number_format($serviceRequest->amount, 2) }}</div>
                    </div>
                    <div>
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin-bottom:.3rem;">Requested</div>
                        <div style="color:#344767;font-size:.875rem;">{{ $serviceRequest->created_at->format('M d, Y') }}</div>
                        <div style="color:#94a3b8;font-size:.78rem;">{{ $serviceRequest->created_at->format('g:i A') }}</div>
                    </div>
                    @if($serviceRequest->updated_at != $serviceRequest->created_at)
                    <div>
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin-bottom:.3rem;">Last Updated</div>
                        <div style="color:#344767;font-size:.875rem;">{{ $serviceRequest->updated_at->format('M d, Y g:i A') }}</div>
                    </div>
                    @endif
                </div>

                @if($serviceRequest->staff_notes)
                <div style="background:#fffbf0;border-left:3px solid #f59e0b;border-radius:4px;padding:.875rem 1rem;margin-bottom:1.25rem;">
                    <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;color:#92400e;margin-bottom:.3rem;"><i class="fas fa-sticky-note"></i> Staff Notes</div>
                    <p style="margin:0;color:#78350f;font-size:.875rem;line-height:1.6;white-space:pre-wrap;">{{ $serviceRequest->staff_notes }}</p>
                </div>
                @endif

                {{-- Quick status actions --}}
                <div style="display:flex;gap:.6rem;flex-wrap:wrap;padding-top:1.25rem;border-top:1px solid #f1f5f9;">
                    @if($serviceRequest->status === 'pending')
                    <form action="{{ route('service-requests.update-status', $serviceRequest) }}" method="POST" style="display:inline;">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="approved">
                        <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;">
                            <i class="fas fa-thumbs-up"></i> Approve
                        </button>
                    </form>
                    <form action="{{ route('service-requests.update-status', $serviceRequest) }}" method="POST" style="display:inline;">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    </form>
                    @elseif($serviceRequest->status === 'approved')
                    <form action="{{ route('service-requests.update-status', $serviceRequest) }}" method="POST" style="display:inline;">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                            <i class="fas fa-check-double"></i> Mark Completed
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- Update form --}}
        <div class="card">
            <div class="card-grad-header" style="background:linear-gradient(135deg,#344767,#1e293b);">
                <h6><i class="fas fa-edit"></i> Update Request</h6>
            </div>
            <div class="card-body" style="padding:1.5rem;">
                <form action="{{ route('service-requests.update-status', $serviceRequest) }}" method="POST">
                    @csrf @method('PUT')
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
                        <div>
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-control" required>
                                @foreach(['completed','rejected'] as $s)
                                <option value="{{ $s }}" {{ $serviceRequest->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Amount</label>
                            <input type="number" name="amount" step="0.01" min="0" value="{{ $serviceRequest->amount }}" class="form-control">
                        </div>
                    </div>
                    <div style="margin-bottom:1rem;">
                        <label class="form-label fw-semibold">Staff Notes</label>
                        <textarea name="staff_notes" class="form-control" rows="3" placeholder="Internal notes...">{{ old('staff_notes', $serviceRequest->staff_notes) }}</textarea>
                    </div>
                    <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- RIGHT: Guest & Booking sidebar --}}
    <div>
        <div class="card">
            <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
                <h6><i class="fas fa-user"></i> Guest &amp; Booking</h6>
            </div>
            <div class="card-body" style="padding:1.25rem;">
                @if($serviceRequest->booking?->guest)
                @php $guest = $serviceRequest->booking->guest; @endphp
                <div style="display:flex;align-items:center;gap:.875rem;margin-bottom:1.25rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
                    <div style="width:44px;height:44px;background:linear-gradient(135deg,#2d7a4f,#1a5c38);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1rem;flex-shrink:0;">
                        {{ strtoupper(substr($guest->first_name,0,1)) }}
                    </div>
                    <div>
                        <div style="font-weight:700;color:#1e293b;">{{ $guest->full_name }}</div>
                        <div style="font-size:.78rem;color:#64748b;">{{ $guest->email }}</div>
                    </div>
                </div>
                @if($guest->phone)
                <div style="margin-bottom:.875rem;">
                    <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:.2rem;">Phone</div>
                    <div style="font-size:.875rem;color:#344767;"><i class="fas fa-phone" style="color:#2d7a4f;margin-right:.3rem;"></i>{{ $guest->phone }}</div>
                </div>
                @endif
                @endif

                @if($serviceRequest->booking)
                @php $booking = $serviceRequest->booking; @endphp
                <div style="margin-bottom:.875rem;">
                    <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:.3rem;">Booking</div>
                    <div style="display:flex;align-items:center;gap:.5rem;">
                        <span style="background:#dbeafe;color:#1e40af;padding:.2rem .6rem;border-radius:.4rem;font-weight:700;font-size:.8rem;">#{{ str_pad($booking->id,6,'0',STR_PAD_LEFT) }}</span>
                        <a href="{{ route('bookings.edit', $booking) }}" style="color:#2d7a4f;font-size:.8rem;font-weight:600;text-decoration:none;">
                            <i class="fas fa-external-link-alt"></i> View
                        </a>
                    </div>
                </div>
                <div style="margin-bottom:.875rem;">
                    <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:.2rem;">Room</div>
                    <div style="font-size:.875rem;color:#344767;font-weight:600;">
                        {{ $booking->room_number ?? 'Unassigned' }} · {{ $booking->room_type }}
                    </div>
                </div>
                <div style="background:#f0fdf4;border-radius:.5rem;padding:.75rem 1rem;">
                    <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:.4rem;">Stay Period</div>
                    <div style="font-size:.875rem;color:#1e293b;font-weight:600;">
                        {{ $booking->check_in->format('M d') }} &ndash; {{ $booking->check_out->format('M d, Y') }}
                    </div>
                    <div style="font-size:.75rem;color:#64748b;margin-top:.2rem;">
                        {{ $booking->check_in->diffInDays($booking->check_out) }} night(s)
                    </div>
                </div>
                @endif
            </div>
        </div>

        @if(auth()->guard('web')->user()?->isSystemAdmin())
        <div style="margin-top:1rem;">
            <form action="{{ route('service-requests.destroy', $serviceRequest) }}" method="POST"
                  onsubmit="return confirm('Delete this request permanently?')">
                @csrf @method('DELETE')
                <button type="submit" class="quick-action-btn w-100" style="background:#fee2e2;color:#c62828;justify-content:center;">
                    <i class="fas fa-trash"></i> Delete Request
                </button>
            </form>
        </div>
        @endif
    </div>

</div>

<style>@media(max-width:900px){div[style*="grid-template-columns:1fr 360px"]{grid-template-columns:1fr!important;}}</style>
@endsection
