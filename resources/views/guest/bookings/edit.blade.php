@extends('layouts.app')

@section('title', 'Edit Booking')
@section('page-title', 'Edit Booking')

@section('content')
<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-edit"></i> Edit Booking #{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}</h3>
        <p>Update your booking details</p>
    </div>
</div>

<div class="card" style="border-radius:1rem;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.08);">
    @if($errors->any())
    <div style="background:#fee2e2;border-left:4px solid #dc2626;padding:1.25rem 1.5rem;margin:1.5rem;">
        <div style="display:flex;align-items:start;gap:1rem;">
            <i class="fas fa-exclamation-circle" style="color:#dc2626;font-size:1.25rem;margin-top:.2rem;"></i>
            <div>
                <h6 style="margin:0 0 .5rem;color:#991b1b;font-weight:700;">Please fix the following errors:</h6>
                <ul style="margin:0;padding-left:1.5rem;color:#991b1b;">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <form method="POST" action="{{ route('guest.bookings.update', $booking) }}" id="bookingForm">
        @csrf
        @method('PUT')
        <div class="card-body p-4">

            <div class="form-group mb-4">
                <label class="fw-bold" style="color:#344767;font-size:.875rem;">
                    <i class="fas fa-door-open"></i> Select Room
                </label>
                <select name="room_number" id="room_number" class="form-control" required
                    style="padding:.75rem;border:2px solid #e2e8f0;border-radius:.5rem;">
                    <option value="">Choose a room...</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->room_number }}"
                                data-rate="{{ $room->rate_per_night }}"
                                data-type="{{ $room->room_type }}"
                                {{ old('room_number', $booking->room_number) == $room->room_number ? 'selected' : '' }}>
                            Room {{ $room->room_number }} - {{ $room->room_type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row mb-4" id="dateRow">
                <div class="col-md-6 mb-3 mb-md-0" id="checkInGroup">
                    <label class="fw-bold" style="color:#344767;font-size:.875rem;">
                        <i class="fas fa-calendar-alt"></i> <span id="checkInLabel">Check-in Date</span>
                    </label>
                    <input type="date" name="check_in" id="check_in" class="form-control" required
                           value="{{ old('check_in', $booking->check_in->format('Y-m-d')) }}"
                           min="{{ date('Y-m-d') }}"
                           style="padding:.75rem;border:2px solid #e2e8f0;border-radius:.5rem;">
                </div>
                <div class="col-md-6" id="checkOutGroup">
                    <label class="fw-bold" style="color:#344767;font-size:.875rem;">
                        <i class="fas fa-calendar-alt"></i> Check-out Date
                    </label>
                    <input type="date" name="check_out" id="check_out" class="form-control" required
                           value="{{ old('check_out', $booking->check_out->format('Y-m-d')) }}"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           style="padding:.75rem;border:2px solid #e2e8f0;border-radius:.5rem;">
                </div>
            </div>

            <div class="form-group mb-4">
                <label class="fw-bold" style="color:#344767;font-size:.875rem;">
                    <i class="fas fa-users"></i> Number of Guests
                </label>
                <input type="number" name="number_of_guests" id="number_of_guests" class="form-control"
                       value="{{ old('number_of_guests', 1) }}" min="1" max="10"
                       style="padding:.75rem;border:2px solid #e2e8f0;border-radius:.5rem;">
            </div>

            <div class="form-group mb-4">
                <label class="fw-bold" style="color:#344767;font-size:.875rem;">
                    <i class="fas fa-comment-alt"></i> Special Requests (Optional)
                </label>
                <textarea name="special_requests" id="special_requests" class="form-control" rows="4"
                          placeholder="Any special requirements or requests..."
                          style="padding:.75rem;border:2px solid #e2e8f0;border-radius:.5rem;resize:vertical;">{{ old('special_requests', $booking->notes) }}</textarea>
            </div>

            <div id="availabilityAlert" style="display:none;padding:1rem;border-radius:.5rem;margin-bottom:1.5rem;">
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <i id="availabilityIcon" class="fas" style="font-size:1.25rem;"></i>
                    <span id="availabilityMessage" style="font-weight:600;"></span>
                </div>
            </div>
        </div>

        <div style="background:#f8fafc;padding:1.5rem 2rem;border-top:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
            <a href="{{ route('guest.bookings.show', $booking) }}" class="quick-action-btn"
               style="background:#67748e;color:#fff;">
                <i class="fas fa-arrow-left"></i> Cancel
            </a>
            <button type="submit" id="submitBtn" class="quick-action-btn"
                style="background:#2d7a4f;color:#fff;box-shadow:0 4px 12px rgba(45,122,79,.3);">
                <i class="fas fa-save"></i> Update Booking
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roomSelect = document.getElementById('room_number');
    const checkIn   = document.getElementById('check_in');
    const checkOut  = document.getElementById('check_out');
    const submitBtn = document.getElementById('submitBtn');
    const avAlert   = document.getElementById('availabilityAlert');
    const avIcon    = document.getElementById('availabilityIcon');
    const avMsg     = document.getElementById('availabilityMessage');

    roomSelect.addEventListener('change', function() { handleRoomTypeChange(); checkAvailability(); });
    checkIn.addEventListener('change', function() {
        if (this.value) {
            const d = new Date(this.value); d.setDate(d.getDate() + 1);
            checkOut.min = d.toISOString().split('T')[0];
            if (checkOut.value && checkOut.value <= this.value) checkOut.value = '';
        }
        checkAvailability();
    });
    checkOut.addEventListener('change', checkAvailability);

    function handleRoomTypeChange() {
        const opt = roomSelect.options[roomSelect.selectedIndex];
        if (!opt || !opt.value) return;
        const isFH = (opt.dataset.type || opt.text).toLowerCase().includes('function hall');
        document.getElementById('checkOutGroup').style.display = isFH ? 'none' : 'block';
        document.getElementById('checkInLabel').textContent = isFH ? 'Event Date' : 'Check-in Date';
        if (isFH && checkIn.value) checkOut.value = checkIn.value;
    }

    function checkAvailability() {
        if (!roomSelect.value || !checkIn.value || !checkOut.value) { avAlert.style.display = 'none'; submitBtn.disabled = false; return; }
        avAlert.style.display = 'block';
        avAlert.className = ''; avAlert.style.cssText = 'display:block;padding:1rem;border-radius:.5rem;margin-bottom:1.5rem;background:#f8f9fa;border:1px solid #e9ecef;';
        avIcon.className = 'fas fa-spinner fa-spin'; avIcon.style.color = '#67748e';
        avMsg.textContent = 'Checking availability...'; avMsg.style.color = '#67748e';
        submitBtn.disabled = true;

        fetch('{{ route("guest.bookings.check-availability") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ room_number: roomSelect.value, check_in: checkIn.value, check_out: checkOut.value })
        })
        .then(r => r.json())
        .then(data => {
            if (data.available) {
                avAlert.style.cssText = 'display:block;padding:1rem;border-radius:.5rem;margin-bottom:1.5rem;background:#e8f5e9;border:2px solid #43a047;';
                avIcon.className = 'fas fa-check-circle'; avIcon.style.color = '#2e7d32';
                avMsg.textContent = data.message; avMsg.style.color = '#2e7d32';
                submitBtn.disabled = false;
            } else {
                avAlert.style.cssText = 'display:block;padding:1rem;border-radius:.5rem;margin-bottom:1.5rem;background:#ffebee;border:2px solid #e53935;';
                avIcon.className = 'fas fa-exclamation-triangle'; avIcon.style.color = '#c62828';
                avMsg.textContent = data.message; avMsg.style.color = '#c62828';
                submitBtn.disabled = true;
            }
        })
        .catch(() => { avAlert.style.display = 'none'; submitBtn.disabled = false; });
    }

    handleRoomTypeChange();
});
</script>
@endsection
