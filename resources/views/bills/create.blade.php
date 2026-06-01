@extends('layouts.app')
@section('title', 'Create Bill')
@section('page-title', 'Create Bill')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-file-invoice-dollar"></i> Create New Bill</h3>
        <p>Generate a bill for a booking</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('bills.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back to Bills
        </a>
    </div>
</div>

@if($bookings->isEmpty())
<div class="card"><div class="card-body" style="text-align:center;padding:3rem;">
    <i class="fas fa-inbox" style="font-size:4rem;color:#dee2e6;display:block;margin-bottom:1rem;"></i>
    <h5 style="color:#344767;">No Bookings Available</h5>
    <p style="color:#67748e;">All bookings already have bills. Create a new booking first.</p>
    <a href="{{ route('bookings.create') }}" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
        <i class="fas fa-plus"></i> Create Booking
    </a>
</div></div>
@else
<form action="{{ route('bills.store') }}" method="POST">
@csrf

<div class="card mb-4">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-calendar-check"></i> Select Booking</h6></div>
    <div class="card-body">
        <select name="booking_id" id="booking_id" class="form-control" required>
            <option value="">-- Select a booking --</option>
            @foreach($bookings as $booking)
            <option value="{{ $booking->id }}"
                data-rate="{{ $booking->room_rate }}"
                data-checkin="{{ $booking->check_in->format('Y-m-d') }}"
                data-checkout="{{ $booking->check_out->format('Y-m-d') }}"
                {{ old('booking_id')==$booking->id?'selected':'' }}>
                #{{ $booking->id }} — {{ $booking->guest_name }} — Room {{ $booking->room_number }}
                ({{ $booking->check_in->format('M d') }} – {{ $booking->check_out->format('M d, Y') }})
            </option>
            @endforeach
        </select>
        <small style="color:#67748e;display:block;margin-top:.5rem;"><i class="fas fa-info-circle"></i> Only bookings without bills are shown</small>

        <div id="bookingDetails" style="display:none;margin-top:1.25rem;background:#f8f9fa;border-radius:.75rem;padding:1.25rem;">
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;text-align:center;">
                <div><div class="detail-label">Room Rate</div><div class="detail-value" id="dispRate">—</div></div>
                <div><div class="detail-label">Nights</div><div class="detail-value" id="dispNights">—</div></div>
                <div><div class="detail-label">Room Charges</div><div class="detail-value" style="color:#2d7a4f;" id="dispCharges">—</div></div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-bed"></i> Room Charges</h6></div>
    <div class="card-body">
        <div style="display:flex;align-items:center;gap:.5rem;">
            <span style="font-weight:700;color:#344767;">&#8369;</span>
            <input type="number" step="0.01" name="room_charges" id="room_charges" class="form-control" value="{{ old('room_charges') }}" placeholder="0.00" required style="max-width:300px;">
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
        <h6 class="section-title" style="margin:0;"><i class="fas fa-plus-circle"></i> Additional Charges</h6>
        <div style="display:flex;gap:.5rem;">
            <button type="button" id="loadServicesBtn" onclick="loadServiceRequests()" class="quick-action-btn" style="background:#43a047;color:#fff;display:none;">
                <i class="fas fa-concierge-bell"></i> Load Services
            </button>
            <button type="button" onclick="addChargeRow()" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                <i class="fas fa-plus"></i> Add Charge
            </button>
        </div>
    </div>
    <div class="card-body">
        <div id="serviceRequestsSection" style="display:none;background:#f0fff4;border:1px solid #c8e6c9;border-radius:.75rem;padding:1rem;margin-bottom:1rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.75rem;">
                <strong style="color:#2d7a4f;"><i class="fas fa-concierge-bell"></i> Service Requests</strong>
                <button type="button" onclick="addAllServiceRequests()" class="quick-action-btn" style="background:#2d7a4f;color:#fff;padding:.4rem .9rem;font-size:.8rem;">
                    <i class="fas fa-check-double"></i> Add All
                </button>
            </div>
            <div id="serviceRequestsList"></div>
        </div>

        <div id="chargesContainer"></div>

        <div style="background:#f8f9fa;border-radius:.5rem;padding:1rem;display:flex;justify-content:space-between;align-items:center;">
            <span style="color:#67748e;font-weight:600;">Additional Charges Total:</span>
            <strong id="additionalTotal" style="color:#344767;font-size:1.1rem;">&#8369;0.00</strong>
        </div>
    </div>
</div>

<div class="card mb-4" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);border:none;">
    <div class="card-body" style="display:flex;justify-content:space-between;align-items:center;padding:1.5rem;">
        <h5 style="color:#fff;margin:0;"><i class="fas fa-calculator"></i> Total Amount</h5>
        <h3 id="totalAmount" style="color:#fff;margin:0;font-weight:700;">&#8369;0.00</h3>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-credit-card"></i> Payment Info</h6></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
            <div class="form-group">
                <label class="form-label-sm">Payment Status</label>
                <select name="payment_status" class="form-control" required>
                    @foreach(['unpaid'=>'Unpaid','partial'=>'Partial','paid'=>'Paid'] as $v=>$l)
                    <option value="{{ $v }}" {{ old('payment_status')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label-sm">Payment Method <span style="color:#67748e;font-weight:400;">(Optional)</span></label>
                <input type="text" name="payment_method" class="form-control" value="{{ old('payment_method') }}" placeholder="Cash, GCash, Bank Transfer...">
            </div>
        </div>
        <div class="form-group" style="margin-top:1rem;">
            <label class="form-label-sm">Notes <span style="color:#67748e;font-weight:400;">(Optional)</span></label>
            <textarea name="notes" class="form-control" rows="3" placeholder="Charge postings, special billing notes...">{{ old('notes') }}</textarea>
        </div>
    </div>
</div>

<div style="display:flex;gap:1rem;">
    <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
        <i class="fas fa-check"></i> Create Bill
    </button>
    <a href="{{ route('bills.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
        <i class="fas fa-times"></i> Cancel
    </a>
</div>
</form>
@endif

<style>
.detail-label { color:#67748e; font-size:.75rem; text-transform:uppercase; font-weight:700; margin-bottom:.3rem; }
.detail-value { color:#344767; font-size:.95rem; font-weight:600; }
.form-label-sm { font-weight:600; color:#344767; margin-bottom:.5rem; display:block; font-size:.875rem; }
.charge-row { display:grid; grid-template-columns:2fr 1fr 1fr auto; gap:.75rem; margin-bottom:.75rem; align-items:start; }
@media(max-width:768px){ .charge-row { grid-template-columns:1fr 1fr; } }
</style>

<script>
let chargeIdx = 0, currentBookingId = null;
window.serviceRequestsData = [];

document.getElementById('booking_id').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    if (!this.value) { currentBookingId = null; document.getElementById('bookingDetails').style.display='none'; document.getElementById('loadServicesBtn').style.display='none'; return; }
    currentBookingId = this.value;
    const rate = parseFloat(opt.dataset.rate);
    const nights = Math.ceil((new Date(opt.dataset.checkout) - new Date(opt.dataset.checkin)) / 86400000);
    const charges = rate * nights;
    document.getElementById('dispRate').textContent = '₱' + rate.toFixed(2);
    document.getElementById('dispNights').textContent = nights;
    document.getElementById('dispCharges').textContent = '₱' + charges.toFixed(2);
    document.getElementById('room_charges').value = charges.toFixed(2);
    document.getElementById('bookingDetails').style.display = 'block';
    document.getElementById('loadServicesBtn').style.display = 'inline-flex';
    calcTotal(); loadServiceRequests();
});
document.getElementById('room_charges').addEventListener('input', calcTotal);

function addChargeRow(desc='', amt='', cat='other', srId=null, readonly=false) {
    const c = document.getElementById('chargesContainer');
    const row = document.createElement('div');
    row.className = 'charge-row'; row.dataset.index = chargeIdx;
    if (srId) row.dataset.serviceId = srId;
    const cats = ['room_service','minibar','laundry','restaurant','spa','other'];
    row.innerHTML = `
        <div>
            <input type="text" name="charges[${chargeIdx}][description]" class="form-control" placeholder="Description" value="${desc}" required ${readonly?'readonly style=background:#f8f9fa;':''}>
            ${srId ? `<input type="hidden" name="charges[${chargeIdx}][service_request_id]" value="${srId}"><small style="color:#2d7a4f;"><i class="fas fa-link"></i> SR #${srId}</small>` : ''}
        </div>
        <div style="display:flex;align-items:center;gap:.25rem;">
            <span style="color:#344767;font-weight:700;">&#8369;</span>
            <input type="number" step="0.01" name="charges[${chargeIdx}][amount]" class="form-control charge-amount" placeholder="0.00" value="${amt}" required oninput="calcCharges()" ${readonly?'readonly style=background:#f8f9fa;':''}>
        </div>
        <div>
            <select name="charges[${chargeIdx}][category]" class="form-control" ${readonly?'disabled':''}>
                ${cats.map(v=>`<option value="${v}" ${v===cat?'selected':''}>${v.replace('_',' ').replace(/\b\w/g,l=>l.toUpperCase())}</option>`).join('')}
            </select>
            ${readonly?`<input type="hidden" name="charges[${chargeIdx}][category]" value="${cat}">` : ''}
        </div>
        <button type="button" class="quick-action-btn" style="background:#dc3545;color:#fff;padding:.5rem .75rem;" onclick="removeCharge(this,${srId||'null'})">
            <i class="fas fa-trash"></i>
        </button>`;
    c.appendChild(row); chargeIdx++; calcCharges();
}

function removeCharge(btn, srId) {
    const row = btn.closest('.charge-row'); row.remove(); calcCharges();
    if (srId) { const card = document.getElementById('sr-card-'+srId); if(card) card.style.display=''; }
}

function calcCharges() {
    let t = 0; document.querySelectorAll('.charge-amount').forEach(i => t += parseFloat(i.value)||0);
    document.getElementById('additionalTotal').textContent = '₱' + t.toFixed(2); calcTotal();
}

function calcTotal() {
    const r = parseFloat(document.getElementById('room_charges').value)||0;
    const a = parseFloat(document.getElementById('additionalTotal').textContent.replace('₱',''))||0;
    document.getElementById('totalAmount').textContent = '₱' + (r+a).toFixed(2);
}

function loadServiceRequests() {
    if (!currentBookingId) return;
    fetch(`/bills/service-requests/${currentBookingId}`)
        .then(r => r.json())
        .then(data => {
            window.serviceRequestsData = data;
            const list = document.getElementById('serviceRequestsList');
            if (!data.length) { list.innerHTML = '<p style="color:#67748e;margin:0;"><i class="fas fa-info-circle"></i> No service requests available.</p>'; }
            else {
                list.innerHTML = data.map(s => `
                    <div id="sr-card-${s.id}" style="display:flex;justify-content:space-between;align-items:center;padding:.75rem;background:#fff;border-radius:.5rem;margin-bottom:.5rem;border:1px solid #c8e6c9;">
                        <div>
                            <strong style="color:#344767;">${s.service_name||s.description}</strong>
                            <div style="font-size:.75rem;color:#67748e;">SR #${s.id} &bull; ${s.service_type.replace('_',' ').toUpperCase()}</div>
                        </div>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <strong style="color:#2d7a4f;">&#8369;${parseFloat(s.amount).toFixed(2)}</strong>
                            <button type="button" onclick="addSR(${s.id})" class="quick-action-btn" style="background:#2d7a4f;color:#fff;padding:.35rem .75rem;font-size:.8rem;">
                                <i class="fas fa-plus"></i> Add
                            </button>
                        </div>
                    </div>`).join('');
            }
            document.getElementById('serviceRequestsSection').style.display = 'block';
        });
}

function addSR(id) {
    const s = window.serviceRequestsData.find(x => x.id===id); if(!s) return;
    const catMap = {room_service:'room_service',laundry:'laundry',minibar:'minibar',spa:'spa',restaurant:'restaurant'};
    addChargeRow((s.service_name?s.service_name+' - ':'')+s.description, s.amount, catMap[s.service_type]||'other', s.id, true);
    const card = document.getElementById('sr-card-'+id); if(card) card.style.display='none';
}

function addAllServiceRequests() {
    const added = new Set([...document.querySelectorAll('.charge-row[data-service-id]')].map(r=>parseInt(r.dataset.serviceId)));
    window.serviceRequestsData.forEach(s => { if(!added.has(s.id)) addSR(s.id); });
}
</script>
@endsection
