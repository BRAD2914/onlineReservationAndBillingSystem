@extends('layouts.app')

@section('title', 'Request Amenity or Service')
@section('page-title', 'Request Amenity or Service')

@section('content')
<div class="g-hero">
    <div class="g-hero-left">
        <div class="g-hero-icon"><i class="fas fa-concierge-bell"></i></div>
        <div class="g-hero-text">
            <h3>Request an Amenity or Service</h3>
            <p>Select from our available amenities and services for your stay</p>
        </div>
    </div>
    <a href="{{ route('guest.service-requests.index') }}" class="g-hero-btn">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('guest.service-requests.store') }}" id="serviceRequestForm">
    @csrf

    {{-- Booking Selection --}}
    <div class="g-card">
        <div class="g-card-head">
            <div class="g-card-title">
                <div class="g-card-title-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;"><i class="fas fa-calendar-check"></i></div>
                Select Your Booking
            </div>
        </div>
        <div class="g-card-body">
            <select name="booking_id" class="g-form-control" required>
                <option value="">Choose your booking...</option>
                @foreach($activeBookings as $booking)
                    <option value="{{ $booking->id }}">
                        Booking #{{ $booking->id }} — Room {{ $booking->room_number }}
                        ({{ $booking->check_in->format('M d') }} – {{ $booking->check_out->format('M d, Y') }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Service Catalog --}}
    @foreach($categories as $categoryKey => $categoryName)
        @if(isset($services[$categoryKey]) && $services[$categoryKey]->count() > 0)
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;"><i class="fas fa-concierge-bell"></i></div>
                    {{ $categoryName }}
                </div>
            </div>
            <div class="g-card-body">
                <div class="g-service-grid">
                    @foreach($services[$categoryKey] as $service)
                    <div class="g-service-card"
                         data-service-id="{{ $service->id }}"
                         data-service-type="{{ $service->category }}"
                         data-service-name="{{ $service->name }}"
                         data-service-price="{{ $service->price }}"
                         onclick="selectService(this)">
                        <div class="g-service-check"><i class="fas fa-check" style="font-size:.7rem;color:#fff;display:none;"></i></div>
                        <h6 style="margin:0 0 .5rem;color:#344767;font-weight:700;">{{ $service->name }}</h6>
                        @if($service->description)
                        <p style="margin:0 0 1rem;color:#64748b;font-size:.875rem;line-height:1.5;">{{ Str::limit($service->description, 80) }}</p>
                        @endif
                        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:1rem;border-top:1px solid #e2e8f0;">
                            <div>
                                <div style="color:#2d7a4f;font-size:1.25rem;font-weight:700;">&#8369;{{ number_format($service->price, 2) }}</div>
                                <div style="color:#64748b;font-size:.75rem;">{{ $service->unit }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    @endforeach

    {{-- Chargeable Amenities --}}
    @if($amenities->isNotEmpty())
    <div class="g-card">
        <div class="g-card-head">
            <div class="g-card-title">
                <div class="g-card-title-icon" style="background:linear-gradient(135deg,#1a5c38,#0d3d22);color:#fff;"><i class="fas fa-star"></i></div>
                Chargeable Amenities
            </div>
        </div>
        <div class="g-card-body">
            <div class="g-service-grid">
                @foreach($amenities as $amenity)
                <div class="g-service-card"
                     data-service-id="{{ $amenity->id }}"
                     data-service-type="amenity"
                     data-service-name="{{ $amenity->name }}"
                     data-service-price="{{ $amenity->price }}"
                     onclick="selectService(this)">
                    <div class="g-service-check"><i class="fas fa-check" style="font-size:.7rem;color:#fff;display:none;"></i></div>
                    <h6 style="margin:0 0 .5rem;color:#344767;font-weight:700;">{{ $amenity->name }}</h6>
                    @if($amenity->description)
                    <p style="margin:0 0 1rem;color:#64748b;font-size:.875rem;line-height:1.5;">{{ Str::limit($amenity->description, 80) }}</p>
                    @endif
                    <div style="display:flex;justify-content:space-between;align-items:center;padding-top:1rem;border-top:1px solid #e2e8f0;">
                        <div>
                            <div style="color:#2d7a4f;font-size:1.25rem;font-weight:700;">&#8369;{{ number_format($amenity->price, 2) }}</div>
                            <div style="color:#64748b;font-size:.75rem;">{{ $amenity->unit }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Selected summary --}}
    <div id="selectedServicesSection" style="display:none;">
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;"><i class="fas fa-shopping-cart"></i></div>
                    Selected Services (<span id="selectedCount">0</span>)
                </div>
                <button type="button" onclick="clearAllSelections()" class="g-badge" style="background:#fce4ec;color:#c2185b;border:none;cursor:pointer;">
                    <i class="fas fa-times"></i> Clear All
                </button>
            </div>
            <div class="g-card-body">
                <div id="selectedServicesList"></div>
                <div class="g-form-group" style="margin-top:1rem;">
                    <label>Additional Notes / Special Instructions</label>
                    <textarea name="general_notes" class="g-form-control" rows="3" placeholder="Any general requests..."></textarea>
                </div>
                <div class="g-alert g-alert-success" style="margin:1rem 0;">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Estimated Total: <span id="grandTotal">&#8369;0.00</span></strong><br>
                        <span style="font-size:.8rem;">Final amounts will be confirmed by staff and added to your bill.</span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-paper-plane"></i> Submit All Requests
                </button>
            </div>
        </div>
    </div>
</form>

<style>
@media(max-width:768px){ .g-service-grid { grid-template-columns: 1fr; } }
</style>

<script>
let selectedServices = [];

function selectService(card) {
    const sid = card.dataset.serviceId;
    const idx = selectedServices.findIndex(s => s.id === sid);
    const check = card.querySelector('.g-service-check');
    if (idx >= 0) {
        selectedServices.splice(idx, 1);
        card.classList.remove('selected');
        check.style.background = 'transparent'; check.style.borderColor = '#e9ecef';
        check.querySelector('i').style.display = 'none';
    } else {
        selectedServices.push({ id: sid, name: card.dataset.serviceName, price: parseFloat(card.dataset.servicePrice), type: card.dataset.serviceType, quantity: 1, notes: '' });
        card.classList.add('selected');
        check.style.background = '#2d7a4f'; check.style.borderColor = '#2d7a4f';
        check.querySelector('i').style.display = 'block';
    }
    updateSelectedServicesList();
}

function updateSelectedServicesList() {
    const section = document.getElementById('selectedServicesSection');
    const list = document.getElementById('selectedServicesList');
    if (selectedServices.length === 0) { section.style.display = 'none'; return; }
    section.style.display = 'block';
    document.getElementById('selectedCount').textContent = selectedServices.length;
    let html = '', total = 0;
    selectedServices.forEach((s, i) => {
        const sub = s.price * s.quantity; total += sub;
        html += `<div style="background:#f8fafc;border:2px solid #e2e8f0;border-radius:.75rem;padding:1rem;margin-bottom:.75rem;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.75rem;">
                <div>
                    <h6 style="margin:0 0 .2rem;color:#1e293b;font-weight:700;">${s.name}</h6>
                    <p style="margin:0;color:#64748b;font-size:.8rem;">&#8369;${s.price.toFixed(2)} per unit</p>
                </div>
                <button type="button" onclick="removeService(${i})" style="background:#ef4444;color:#fff;border:none;width:30px;height:30px;border-radius:.5rem;cursor:pointer;flex-shrink:0;"><i class="fas fa-times"></i></button>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;">
                <div style="display:flex;align-items:center;gap:.5rem;">
                    <button type="button" onclick="changeQty(${i},-1)"
                        style="width:34px;height:34px;border:2px solid #e2e8f0;background:#fff;border-radius:.5rem;font-size:1.1rem;font-weight:700;cursor:pointer;color:#344767;display:flex;align-items:center;justify-content:center;">−</button>
                    <span style="min-width:28px;text-align:center;font-size:1rem;font-weight:700;color:#1e293b;" id="qty_${i}">${s.quantity}</span>
                    <button type="button" onclick="changeQty(${i},1)"
                        style="width:34px;height:34px;border:2px solid #2d7a4f;background:#2d7a4f;border-radius:.5rem;font-size:1.1rem;font-weight:700;cursor:pointer;color:#fff;display:flex;align-items:center;justify-content:center;">+</button>
                </div>
                <div style="color:#2d7a4f;font-size:1rem;font-weight:700;">&#8369;${sub.toFixed(2)}</div>
            </div>
            <div style="margin-top:.75rem;">
                <input type="text" value="${s.notes}" onchange="updateNotes(${i},this.value)" placeholder="Special instructions (optional)"
                    style="width:100%;padding:.5rem .75rem;border:2px solid #e2e8f0;border-radius:.5rem;font-size:.8rem;box-sizing:border-box;">
            </div>
            <input type="hidden" name="services[${i}][service_id]" value="${s.id}">
            <input type="hidden" name="services[${i}][service_type]" value="${s.type}">
            <input type="hidden" name="services[${i}][quantity]" value="${s.quantity}">
            <input type="hidden" name="services[${i}][notes]" value="${s.notes}">
        </div>`;
    });
    });
    list.innerHTML = html;
    document.getElementById('grandTotal').textContent = '&#8369;' + total.toFixed(2);
    section.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function changeQty(i, delta) {
    selectedServices[i].quantity = Math.max(1, (selectedServices[i].quantity || 1) + delta);
    updateSelectedServicesList();
}
function updateNotes(i, v) { selectedServices[i].notes = v; updateSelectedServicesList(); }

function removeService(i) {
    const card = document.querySelector(`[data-service-id="${selectedServices[i].id}"]`);
    if (card) {
        card.classList.remove('selected');
        const chk = card.querySelector('.g-service-check');
        chk.style.background = 'transparent'; chk.style.borderColor = '#e9ecef';
        chk.querySelector('i').style.display = 'none';
    }
    selectedServices.splice(i, 1);
    updateSelectedServicesList();
}

function clearAllSelections() {
    selectedServices.forEach(s => {
        const card = document.querySelector(`[data-service-id="${s.id}"]`);
        if (card) {
            card.classList.remove('selected');
            const chk = card.querySelector('.g-service-check');
            chk.style.background = 'transparent'; chk.style.borderColor = '#e9ecef';
            chk.querySelector('i').style.display = 'none';
        }
    });
    selectedServices = [];
    updateSelectedServicesList();
}

document.getElementById('serviceRequestForm').addEventListener('submit', function(e) {
    if (selectedServices.length === 0) { e.preventDefault(); alert('Please select at least one service.'); return; }
    if (!document.querySelector('select[name="booking_id"]').value) { e.preventDefault(); alert('Please select a booking.'); return; }
});
</script>
@endsection
