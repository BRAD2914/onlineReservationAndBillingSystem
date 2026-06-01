@extends('layouts.app')

@section('title', 'Book a Room')
@section('page-title', 'Book a Room')

@section('content')
<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-calendar-plus"></i> Book Another Room</h3>
        <p>Reserve an additional room or service for your stay</p>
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

    <form method="POST" action="{{ route('guest.bookings.store') }}" id="bookingForm">
        @csrf
        <div class="card-body p-4">

            <div class="form-group mb-4">
                <label class="fw-bold text-uppercase" style="font-size:.875rem;letter-spacing:.5px;color:#1e293b;">
                    <i class="fas fa-door-open" style="color:#2d7a4f;"></i> Select Room
                </label>
                <select name="room_number" id="room_number" class="form-control" required
                    style="padding:.875rem;border:2px solid #e2e8f0;border-radius:.75rem;font-size:1rem;">
                    <option value="">Choose a room...</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->room_number }}"
                                data-rate="{{ $room->rate_per_night }}"
                                data-type="{{ $room->room_type }}"
                                {{ old('room_number') == $room->room_number ? 'selected' : '' }}>
                            Room {{ $room->room_number }} - {{ $room->room_type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row mb-4" id="dateRow">
                <div class="col-md-6 mb-3 mb-md-0" id="checkInGroup">
                    <label class="fw-bold text-uppercase" style="font-size:.875rem;letter-spacing:.5px;color:#1e293b;">
                        <i class="fas fa-calendar-alt" style="color:#2d7a4f;"></i> <span id="checkInLabel">Check-in Date</span>
                    </label>
                    <input type="date" name="check_in" id="check_in" class="form-control" required
                           value="{{ old('check_in') }}" min="{{ date('Y-m-d') }}"
                           style="padding:.875rem;border:2px solid #e2e8f0;border-radius:.75rem;font-size:1rem;">
                </div>
                <div class="col-md-6" id="checkOutGroup">
                    <label class="fw-bold text-uppercase" style="font-size:.875rem;letter-spacing:.5px;color:#1e293b;">
                        <i class="fas fa-calendar-alt" style="color:#2d7a4f;"></i> Check-out Date
                    </label>
                    <input type="date" name="check_out" id="check_out" class="form-control" required
                           value="{{ old('check_out') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           style="padding:.875rem;border:2px solid #e2e8f0;border-radius:.75rem;font-size:1rem;">
                </div>
            </div>

            <div class="form-group mb-4">
                <label class="fw-bold text-uppercase" style="font-size:.875rem;letter-spacing:.5px;color:#1e293b;">
                    <i class="fas fa-users" style="color:#2d7a4f;"></i> Number of Guests
                </label>
                <input type="number" name="number_of_guests" id="number_of_guests" class="form-control"
                       value="{{ old('number_of_guests', 1) }}" min="1" max="10"
                       style="padding:.875rem;border:2px solid #e2e8f0;border-radius:.75rem;font-size:1rem;">
            </div>

            <div class="form-group mb-4">
                <label class="fw-bold text-uppercase" style="font-size:.875rem;letter-spacing:.5px;color:#1e293b;">
                    <i class="fas fa-comment-alt" style="color:#2d7a4f;"></i> Special Requests (Optional)
                </label>
                <textarea name="special_requests" id="special_requests" class="form-control" rows="4"
                          placeholder="Any special requirements or requests..."
                          style="padding:.875rem;border:2px solid #e2e8f0;border-radius:.75rem;font-size:1rem;resize:vertical;">{{ old('special_requests') }}</textarea>
            </div>

            <div id="availabilityAlert" style="display:none;padding:1.25rem;border-radius:.75rem;margin-bottom:1.5rem;">
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <i id="availabilityIcon" class="fas" style="font-size:1.25rem;"></i>
                    <span id="availabilityMessage" style="font-weight:600;font-size:.9375rem;"></span>
                </div>
            </div>
        </div>

        <div style="background:#f8fafc;padding:1.5rem 2rem;border-top:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
            <a href="{{ route('dashboard') }}" class="quick-action-btn"
               style="background:#fff;color:#64748b;border:2px solid #e2e8f0;">
                <i class="fas fa-arrow-left"></i> Cancel
            </a>
            <button type="submit" id="submitBtn" class="quick-action-btn"
                style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);color:#fff;box-shadow:0 4px 12px rgba(45,122,79,.3);">
                <i class="fas fa-check-circle"></i> Create Booking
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
        const alert = document.getElementById('availabilityAlert');
        const icon  = document.getElementById('availabilityIcon');
        const msg   = document.getElementById('availabilityMessage');
        if (!roomSelect.value || !checkIn.value || !checkOut.value) { alert.style.display = 'none'; submitBtn.disabled = false; return; }

        alert.style.display = 'block';
        alert.style.cssText += 'background:#f1f5f9;border:2px solid #cbd5e1;';
        icon.className = 'fas fa-spinner fa-spin'; icon.style.color = '#64748b';
        msg.textContent = 'Checking availability...'; msg.style.color = '#475569';
        submitBtn.disabled = true;

        fetch('{{ route("guest.bookings.check-availability") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ room_number: roomSelect.value, check_in: checkIn.value, check_out: checkOut.value })
        })
        .then(r => r.json())
        .then(data => {
            if (data.available) {
                alert.style.cssText = 'display:block;padding:1.25rem;border-radius:.75rem;margin-bottom:1.5rem;background:#d1fae5;border:2px solid #10b981;';
                icon.className = 'fas fa-check-circle'; icon.style.color = '#059669';
                msg.textContent = data.message; msg.style.color = '#065f46';
                submitBtn.disabled = false;
            } else {
                alert.style.cssText = 'display:block;padding:1.25rem;border-radius:.75rem;margin-bottom:1.5rem;background:#fee2e2;border:2px solid #ef4444;';
                icon.className = 'fas fa-exclamation-triangle'; icon.style.color = '#dc2626';
                msg.textContent = data.message; msg.style.color = '#991b1b';
                submitBtn.disabled = true;
            }
        })
        .catch(() => { alert.style.display = 'none'; submitBtn.disabled = false; });
    }
});
</script>
@endsection
