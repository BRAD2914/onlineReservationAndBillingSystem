@extends('layouts.app')

@section('title', 'Create Booking')
@section('page-title', 'Create New Booking')

@section('content')
<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f 0%,#1e5a37 100%);">
    <div>
        <h3><i class="fas fa-plus-circle"></i> Create New Booking</h3>
        <p>Add a new booking for {{ now()->format('F d, Y') }}</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('bookings.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-list"></i> View All Bookings
        </a>
    </div>
</div>

<div class="card">
    <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);">
        <h6><i class="fas fa-edit"></i> Booking Information</h6>
        <span style="color:rgba(255,255,255,.8);font-size:.875rem;"><i class="fas fa-info-circle"></i> Fill in all required fields</span>
    </div>
    <div class="card-body" style="padding:2rem;">
        <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
            @csrf
            <input type="hidden" name="guest_id" id="guest_id" value="{{ old('guest_id') }}">

            <div class="form-row-2" style="margin-bottom:1.5rem;">
                <div class="form-group">
                    <label class="form-label-icon">
                        <span class="label-icon" style="background:linear-gradient(135deg,#3b82f6,#2563eb);"><i class="fas fa-user"></i></span>
                        Select Guest
                    </label>
                    <div style="display:flex;gap:.5rem;align-items:flex-start;">
                        <select name="guest_name" id="guest_select" class="form-control" required>
                            <option value="">Choose a registered guest...</option>
                            @foreach($guests as $guest)
                                <option value="{{ $guest->full_name }}"
                                        data-email="{{ $guest->email }}"
                                        data-phone="{{ $guest->phone }}"
                                        data-guest-id="{{ $guest->id }}"
                                        {{ old('guest_name') == $guest->full_name ? 'selected' : '' }}>
                                    {{ $guest->full_name }} - {{ $guest->email }}
                                    @if($guest->phone) | &#128241; {{ $guest->phone }} @endif
                                </option>
                            @endforeach
                        </select>
                        <button type="button" onclick="openAddGuestModal()"
                            style="white-space:nowrap;padding:.75rem 1rem;background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;border:none;border-radius:.5rem;font-size:.8rem;font-weight:600;cursor:pointer;flex-shrink:0;">
                            <i class="fas fa-user-plus"></i> New
                        </button>
                    </div>
                    <small class="text-muted"><i class="fas fa-info-circle"></i> {{ $guests->count() }} registered guests available — or add a new one</small>
                </div>

                <div class="form-group">
                    <label class="form-label-icon">
                        <span class="label-icon" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);"><i class="fas fa-door-open"></i></span>
                        Select Room
                    </label>
                    <select name="room_number" id="room_select" class="form-control" required>
                        <option value="">Choose an available room...</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->room_number }}"
                                    data-rate="{{ $room->rate_per_night }}"
                                    data-type="{{ $room->room_type }}"
                                    data-capacity="{{ $room->capacity }}"
                                    {{ old('room_number') == $room->room_number ? 'selected' : '' }}>
                                Room {{ $room->room_number }} - {{ $room->room_type }}
                                (&#8369;{{ number_format($room->rate_per_night, 2) }}/night, {{ $room->capacity }} guests)
                            </option>
                        @endforeach
                    </select>
                    @if($rooms->isEmpty())
                        <small style="color:#991b1b;"><i class="fas fa-exclamation-triangle"></i> No available rooms found</small>
                    @else
                        <small class="text-muted"><i class="fas fa-check-circle"></i> Only available rooms are shown</small>
                    @endif
                </div>
            </div>

            <div class="form-row-2" style="margin-bottom:1.5rem;">
                <div class="form-group">
                    <label class="form-label-icon">
                        <span class="label-icon" style="background:linear-gradient(135deg,#f59e0b,#d97706);"><i class="fas fa-calendar-alt"></i></span>
                        <span id="checkInLabel">Check In Date</span>
                    </label>
                    <input type="date" name="check_in" id="check_in" class="form-control" value="{{ old('check_in') }}" required>
                </div>
                <div class="form-group" id="checkOutGroup">
                    <label class="form-label-icon">
                        <span class="label-icon" style="background:linear-gradient(135deg,#f59e0b,#d97706);"><i class="fas fa-calendar-check"></i></span>
                        Check Out Date
                    </label>
                    <input type="date" name="check_out" id="check_out" class="form-control" value="{{ old('check_out') }}" required>
                </div>
            </div>

            <div class="form-row-2" style="margin-bottom:1.5rem;">
                <div class="form-group">
                    <label class="form-label-icon">
                        <span class="label-icon" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed);"><i class="fas fa-peso-sign"></i></span>
                        Room Rate (per night)
                    </label>
                    <div style="display:flex;">
                        <span style="background:#2d7a4f;color:#fff;padding:.75rem 1rem;border-radius:.5rem 0 0 .5rem;font-weight:600;">&#8369;</span>
                        <input type="number" step="0.01" name="room_rate" id="room_rate" class="form-control"
                               style="border-left:none;border-radius:0 .5rem .5rem 0;"
                               value="{{ old('room_rate') }}" placeholder="0.00" required>
                    </div>
                    <small class="text-muted"><i class="fas fa-magic"></i> Auto-filled when you select a room</small>
                </div>
                <div class="form-group">
                    <label style="display:block;margin-bottom:.75rem;font-weight:700;color:#1e293b;font-size:.875rem;text-transform:uppercase;letter-spacing:.05em;">Auto-fill Rate</label>
                    <div style="background:#f8fafc;padding:1rem;border-radius:.5rem;border:2px solid #e2e8f0;display:flex;align-items:center;gap:.5rem;">
                        <input type="checkbox" id="autoFillRate" checked style="width:1.25rem;height:1.25rem;accent-color:#2d7a4f;">
                        <label for="autoFillRate" style="font-size:.875rem;color:#64748b;cursor:pointer;margin:0;">
                            <i class="fas fa-wand-magic-sparkles"></i> Auto-fill rate from room
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-group" style="border-top:2px solid #f1f5f9;padding-top:1.5rem;">
                <label class="form-label-icon">
                    <span class="label-icon" style="background:linear-gradient(135deg,#0ea5e9,#0284c7);"><i class="fas fa-tag"></i></span>
                    Booking Source
                </label>
                <select name="booking_source" class="form-control" required>
                    <option value="walk_in" {{ old('booking_source','walk_in')==='walk_in'?'selected':'' }}>🚶 Walk-in</option>
                    <option value="ota"     {{ old('booking_source')==='ota'?'selected':'' }}>🌐 OTA (Online Travel Agency)</option>
                </select>
                <small style="color:#67748e;"><i class="fas fa-info-circle"></i> Online bookings made through the website are automatically tagged</small>
            </div>

            <div class="form-group" style="border-top:2px solid #f1f5f9;padding-top:1.5rem;margin-top:1rem;">
                <label class="form-label-icon">
                    <span class="label-icon" style="background:linear-gradient(135deg,#64748b,#475569);"><i class="fas fa-sticky-note"></i></span>
                    Special Notes (Optional)
                </label>
                <textarea name="notes" class="form-control" rows="4"
                          placeholder="Add any special requests, dietary requirements, or important notes...">{{ old('notes') }}</textarea>
            </div>

            <div style="display:flex;gap:1rem;justify-content:flex-end;padding-top:1.5rem;border-top:2px solid #f1f5f9;margin-top:1.5rem;">
                <a href="{{ route('bookings.index') }}" class="quick-action-btn" style="background:#fff;color:#64748b;border:2px solid #e2e8f0;">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1e5a37);color:#fff;box-shadow:0 4px 12px rgba(45,122,79,.3);">
                    <i class="fas fa-check"></i> Create Booking
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.form-row-2 { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:1.5rem; }
.form-label-icon { display:flex; align-items:center; gap:.75rem; margin-bottom:.75rem; font-weight:700; color:#1e293b; font-size:.875rem; text-transform:uppercase; letter-spacing:.05em; }
.label-icon { width:32px; height:32px; border-radius:.5rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.label-icon i { font-size:.875rem; color:#fff; }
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
    const autoFillRate = document.getElementById('autoFillRate');

    const today = new Date().toISOString().split('T')[0];
    if (checkIn) checkIn.min = today;
    if (checkOut) checkOut.min = today;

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
                if (autoFillRate && autoFillRate.checked)
                    roomRateInput.value = parseFloat(opt.dataset.rate).toFixed(2);
                handleRoomTypeChange();
            } else {
                if (autoFillRate && autoFillRate.checked) roomRateInput.value = '';
                if (checkOutGroup) checkOutGroup.style.display = 'block';
                if (checkInLabel) checkInLabel.textContent = 'Check In Date';
                if (checkOut) checkOut.required = true;
            }
        });
        if (roomSelect.value) {
            const opt = roomSelect.options[roomSelect.selectedIndex];
            if (opt.dataset.rate && !roomRateInput.value && autoFillRate && autoFillRate.checked)
                roomRateInput.value = parseFloat(opt.dataset.rate).toFixed(2);
            handleRoomTypeChange();
        }
    }

    if (autoFillRate && roomSelect && roomRateInput) {
        autoFillRate.addEventListener('change', function () {
            if (this.checked && roomSelect.value) {
                const opt = roomSelect.options[roomSelect.selectedIndex];
                if (opt.dataset.rate) roomRateInput.value = parseFloat(opt.dataset.rate).toFixed(2);
            }
        });
    }

    if (checkIn) {
        checkIn.addEventListener('change', function () {
            if (checkOut) checkOut.min = this.value;
            const opt = roomSelect ? roomSelect.options[roomSelect.selectedIndex] : null;
            if (opt && opt.value && (opt.dataset.type || '').toLowerCase().includes('function hall') && checkOut)
                checkOut.value = this.value;
        });
    }

    if (guestSelect) {        const guestIdInput = document.getElementById('guest_id');
        guestSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (guestIdInput) guestIdInput.value = opt.value ? (opt.dataset.guestId || '') : '';
        });
        if (guestSelect.value && guestIdInput) {
            const opt = guestSelect.options[guestSelect.selectedIndex];
            if (opt.dataset.guestId) guestIdInput.value = opt.dataset.guestId;
        }
    }

    const form = document.getElementById('bookingForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            if (!guestSelect.value || !roomSelect.value || !checkIn.value || !roomRateInput.value) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            const opt = roomSelect.options[roomSelect.selectedIndex];
            const isFH = (opt.dataset.type || '').toLowerCase().includes('function hall');
            if (!isFH && checkOut && checkIn.value && checkOut.value && checkOut.value <= checkIn.value) {
                e.preventDefault();
                alert('Check-out date must be after check-in date.');
                return false;
            }
        });
    }
});
</script>

<!-- quick add guest modal -->
<div id="addGuestModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;overflow-y:auto;padding:20px;">
    <div style="background:#fff;border-radius:16px;padding:32px;max-width:520px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,.3);margin:auto;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
            <h5 style="margin:0;color:#344767;font-size:16px;font-weight:700;"><i class="fas fa-user-plus" style="color:#2d7a4f;"></i> Add New Guest</h5>
            <button type="button" onclick="closeAddGuestModal()" style="background:none;border:none;font-size:20px;color:#8392ab;cursor:pointer;">&times;</button>
        </div>

        <div id="guestModalError" style="display:none;background:#fee2e2;color:#dc3545;border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:13px;"></div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
            <div>
                <label style="font-size:12px;font-weight:600;color:#344767;display:block;margin-bottom:6px;">First Name <span style="color:#dc3545;">*</span></label>
                <input type="text" id="ng_first_name" class="form-control" placeholder="First name">
            </div>
            <div>
                <label style="font-size:12px;font-weight:600;color:#344767;display:block;margin-bottom:6px;">Last Name <span style="color:#dc3545;">*</span></label>
                <input type="text" id="ng_last_name" class="form-control" placeholder="Last name">
            </div>
        </div>
        <div style="margin-bottom:1rem;">
            <label style="font-size:12px;font-weight:600;color:#344767;display:block;margin-bottom:6px;">Phone <span style="color:#dc3545;">*</span></label>
            <input type="tel" id="ng_phone" class="form-control" placeholder="+63 XXX XXX XXXX">
        </div>
        <div style="margin-bottom:1rem;">
            <label style="font-size:12px;font-weight:600;color:#344767;display:block;margin-bottom:6px;">Email <span style="font-weight:400;color:#8392ab;">(optional)</span></label>
            <input type="email" id="ng_email" class="form-control" placeholder="guest@email.com">
        </div>
        <div style="margin-bottom:1.5rem;">
            <label style="font-size:12px;font-weight:600;color:#344767;display:block;margin-bottom:6px;">Guest Type</label>
            <select id="ng_guest_type" class="form-control">
                <option value="regular">Regular</option>
                <option value="vip">VIP</option>
                <option value="corporate">Corporate</option>
            </select>
        </div>

        <div style="display:flex;gap:.75rem;justify-content:flex-end;">
            <button type="button" onclick="closeAddGuestModal()"
                style="padding:10px 20px;border:2px solid #e9ecef;background:#fff;border-radius:9px;font-size:13px;font-weight:600;color:#67748e;cursor:pointer;">
                Cancel
            </button>
            <button type="button" onclick="submitNewGuest()" id="saveGuestBtn"
                style="padding:10px 20px;background:linear-gradient(135deg,#2d7a4f,#1a5c38);border:none;border-radius:9px;font-size:13px;font-weight:600;color:#fff;cursor:pointer;">
                <i class="fas fa-check"></i> Save Guest
            </button>
        </div>
    </div>
</div>

<script>
function openAddGuestModal() {
    document.getElementById('addGuestModal').style.display = 'flex';
    document.getElementById('ng_first_name').focus();
}

function closeAddGuestModal() {
    document.getElementById('addGuestModal').style.display = 'none';
    document.getElementById('guestModalError').style.display = 'none';
    ['ng_first_name','ng_last_name','ng_phone','ng_email'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('ng_guest_type').value = 'regular';
}

function submitNewGuest() {
    const firstName = document.getElementById('ng_first_name').value.trim();
    const lastName  = document.getElementById('ng_last_name').value.trim();
    const phone     = document.getElementById('ng_phone').value.trim();
    const email     = document.getElementById('ng_email').value.trim();
    const guestType = document.getElementById('ng_guest_type').value;
    const errEl     = document.getElementById('guestModalError');

    if (!firstName || !lastName || !phone) {
        errEl.textContent = 'First name, last name and phone are required.';
        errEl.style.display = 'block';
        return;
    }

    const btn = document.getElementById('saveGuestBtn');
    btn.textContent = 'Saving...';
    btn.disabled = true;

    fetch('{{ route("guests.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            first_name: firstName,
            last_name:  lastName,
            phone:      phone,
            email:      email || null,
            guest_type: guestType,
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // add new guest to dropdown and select it
            const select = document.getElementById('guest_select');
            const opt    = document.createElement('option');
            opt.value              = data.guest.full_name;
            opt.dataset.guestId    = data.guest.id;
            opt.dataset.email      = data.guest.email || '';
            opt.dataset.phone      = data.guest.phone || '';
            opt.textContent        = data.guest.full_name + (data.guest.email ? ' - ' + data.guest.email : '') + (data.guest.phone ? ' | 📱 ' + data.guest.phone : '');
            opt.selected           = true;
            select.appendChild(opt);

            // update hidden guest_id
            document.getElementById('guest_id').value = data.guest.id;

            closeAddGuestModal();
        } else {
            errEl.textContent = data.message || 'Failed to create guest. Please try again.';
            errEl.style.display = 'block';
        }
    })
    .catch(() => {
        errEl.textContent = 'Something went wrong. Please try again.';
        errEl.style.display = 'block';
    })
    .finally(() => {
        btn.innerHTML = '<i class="fas fa-check"></i> Save Guest';
        btn.disabled = false;
    });
}

// close modal on backdrop click
document.getElementById('addGuestModal').addEventListener('click', function(e) {
    if (e.target === this) closeAddGuestModal();
});
</script>
@endsection
