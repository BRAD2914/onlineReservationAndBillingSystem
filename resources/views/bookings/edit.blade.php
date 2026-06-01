@extends('layouts.app')

@section('title', 'Edit Booking')
@section('page-title', 'Edit Booking')

@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f 0%,#1e5a37 100%);">
    <div>
        <h3><i class="fas fa-edit"></i> Edit Booking #{{ $booking->id }}</h3>
        <p>Update booking information</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('bookings.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

@if($booking->bill)
<div class="card mb-3">
    <div class="card-header"><h6><i class="fas fa-file-invoice-dollar"></i> Billing &amp; Payment Information</h6></div>
    <div class="card-body">
        <div class="detail-grid">
            <div>
                <div class="detail-label">Bill ID</div>
                <a href="{{ route('bills.show', $booking->bill) }}" style="color:#1976D2;font-weight:600;">
                    #{{ $booking->bill->id }} <i class="fas fa-external-link-alt" style="font-size:.75rem;"></i>
                </a>
            </div>
            <div>
                <div class="detail-label">Total Amount</div>
                <div class="detail-value">&#8369;{{ number_format($booking->bill->total_amount, 2) }}</div>
            </div>
            <div>
                <div class="detail-label">Payment Status</div>
                <span class="badge-modern badge-{{ $booking->bill->payment_status }}">{{ ucfirst($booking->bill->payment_status) }}</span>
            </div>
            <div>
                <div class="detail-label">Payment Method</div>
                <div class="detail-value">{{ $booking->bill->payment_method ?? 'Not specified' }}</div>
            </div>
        </div>
        <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #f0f2f5;display:flex;gap:.5rem;">
            <a href="{{ route('bills.show', $booking->bill) }}" class="quick-action-btn btn-info" style="background:linear-gradient(195deg,#49a3f1,#1A73E8);color:#fff;">
                <i class="fas fa-eye"></i> View Bill
            </a>
            <a href="{{ route('bills.edit', $booking->bill) }}" class="quick-action-btn" style="background:linear-gradient(195deg,#FFA726,#FB8C00);color:#fff;">
                <i class="fas fa-edit"></i> Edit Bill
            </a>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header"><h6><i class="fas fa-edit"></i> Booking Information</h6></div>
    <div class="card-body">
        <form action="{{ route('bookings.update', $booking) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="guest_id" id="guest_id" value="{{ old('guest_id', $booking->guest_id) }}">

            <div class="form-row-2">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Select Guest</label>
                    <select name="guest_name" id="guest_select" class="form-control" required>
                        <option value="">-- Select Guest --</option>
                        @foreach($guests as $guest)
                            <option value="{{ $guest->full_name }}"
                                    data-email="{{ $guest->email }}"
                                    data-phone="{{ $guest->phone }}"
                                    data-guest-id="{{ $guest->id }}"
                                    {{ old('guest_name', $booking->guest_name) == $guest->full_name ? 'selected' : '' }}>
                                {{ $guest->full_name }} - {{ $guest->email }}
                                @if($guest->phone) &#128241; {{ $guest->phone }} @endif
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted"><i class="fas fa-info-circle"></i> {{ $guests->count() }} registered guests available</small>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-door-open"></i> Select Room</label>
                    <select name="room_number" id="room_select" class="form-control" required>
                        <option value="">-- Select Room --</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->room_number }}"
                                    data-rate="{{ $room->rate_per_night }}"
                                    data-type="{{ $room->room_type }}"
                                    data-capacity="{{ $room->capacity }}"
                                    {{ old('room_number', $booking->room_number) == $room->room_number ? 'selected' : '' }}>
                                Room {{ $room->room_number }} - {{ $room->room_type }}
                                (&#8369;{{ number_format($room->rate_per_night, 2) }}/night, {{ $room->capacity }} guests)
                                @if($room->status != 'available' && $room->room_number != $booking->room_number)
                                    - {{ ucfirst($room->status) }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Available rooms and current room shown</small>
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label><i class="fas fa-calendar-alt"></i> <span id="checkInLabel">Check In Date</span></label>
                    <input type="date" name="check_in" id="check_in" class="form-control"
                           value="{{ old('check_in', $booking->check_in->format('Y-m-d')) }}" required>
                </div>
                <div class="form-group" id="checkOutGroup">
                    <label><i class="fas fa-calendar-alt"></i> Check Out Date</label>
                    <input type="date" name="check_out" id="check_out" class="form-control"
                           value="{{ old('check_out', $booking->check_out->format('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label><i class="fas fa-info-circle"></i> Status</label>
                    <select name="status" class="form-control" required>
                        @foreach(['pending','confirmed','checked_in','checked_out','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $booking->status == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-peso-sign"></i> Room Rate (per night) &#8369;</label>
                    <input type="number" step="0.01" name="room_rate" id="room_rate" class="form-control"
                           value="{{ old('room_rate', $booking->room_rate) }}" required>
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Updates when room is changed</small>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-sticky-note"></i> Notes</label>
                <textarea name="notes" class="form-control" rows="4">{{ old('notes', $booking->notes) }}</textarea>
            </div>

            <div class="form-group">
                <label><i class="fas fa-tag"></i> Booking Source</label>
                @if(($booking->booking_source ?? 'walk_in') === 'online')
                    <input type="hidden" name="booking_source" value="online">
                    <div style="background:#eff6ff;border:1.5px solid #bfdbfe;border-radius:8px;padding:10px 14px;font-size:14px;color:#1d4ed8;font-weight:600;">
                        <i class="fas fa-laptop"></i> Online Booking (Casa Rafael Website) — cannot be changed
                    </div>
                @else
                    <select name="booking_source" class="form-control">
                        <option value="walk_in" {{ old('booking_source', $booking->booking_source ?? 'walk_in')==='walk_in'?'selected':'' }}>🚶 Walk-in</option>
                        <option value="ota"     {{ old('booking_source', $booking->booking_source)==='ota'?'selected':'' }}>🌐 OTA (Online Travel Agency)</option>
                    </select>
                @endif
            </div>

            <div style="display:flex;gap:1rem;margin-top:1.5rem;">
                <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);color:#fff;">
                    <i class="fas fa-save"></i> Update Booking
                </button>
                <a href="{{ route('bookings.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.detail-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:1.25rem; }
.detail-label { color:#67748e; font-size:.75rem; text-transform:uppercase; font-weight:700; margin-bottom:.3rem; }
.detail-value { color:#344767; font-size:.9rem; font-weight:600; }
.form-row-2 { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:1.5rem; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const roomSelect   = document.getElementById('room_select');
    const roomRateInput = document.getElementById('room_rate');
    const guestSelect  = document.getElementById('guest_select');
    const checkIn      = document.getElementById('check_in');
    const checkOut     = document.getElementById('check_out');
    const checkOutGroup = document.getElementById('checkOutGroup');
    const checkInLabel = document.getElementById('checkInLabel');

    function handleRoomTypeChange() {
        if (!roomSelect || !checkIn || !checkOut) return;
        const opt = roomSelect.options[roomSelect.selectedIndex];
        if (!opt.value) return;
        const isFH = (opt.dataset.type || '').toLowerCase().includes('function hall');
        checkOutGroup.style.display = isFH ? 'none' : 'block';
        checkInLabel.textContent = isFH ? 'Event Date' : 'Check In Date';
        checkOut.required = !isFH;
        if (isFH && checkIn.value) checkOut.value = checkIn.value;
    }

    if (roomSelect && roomRateInput) {
        roomSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (opt.value) {
                const rate = opt.dataset.rate;
                if (confirm('Update room rate to ₱' + parseFloat(rate).toFixed(2) + '?'))
                    roomRateInput.value = parseFloat(rate).toFixed(2);
                handleRoomTypeChange();
            }
        });
        handleRoomTypeChange();
    }

    if (checkIn) {
        checkIn.addEventListener('change', function () {
            const opt = roomSelect ? roomSelect.options[roomSelect.selectedIndex] : null;
            if (opt && opt.value && (opt.dataset.type || '').toLowerCase().includes('function hall') && checkOut)
                checkOut.value = this.value;
        });
    }

    if (guestSelect) {
        const guestIdInput = document.getElementById('guest_id');
        guestSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (guestIdInput) guestIdInput.value = opt.value ? (opt.dataset.guestId || '') : '';
        });
        if (guestSelect.value && guestIdInput) {
            const opt = guestSelect.options[guestSelect.selectedIndex];
            if (opt.dataset.guestId) guestIdInput.value = opt.dataset.guestId;
        }
    }
});
</script>
@endsection
