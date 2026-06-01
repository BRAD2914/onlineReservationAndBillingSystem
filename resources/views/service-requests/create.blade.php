@extends('layouts.app')
@section('title', 'New Amenity & Service Request')
@section('page-title', 'New Amenity & Service Request')

@section('content')
<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-concierge-bell"></i> New Amenity &amp; Service Request</h3>
        <p>Add amenities or services for a guest booking</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('service-requests.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger mb-3">
    <ul style="margin:0;padding-left:1.25rem;">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
</div>
@endif

<form action="{{ route('service-requests.store') }}" method="POST" id="srForm">
@csrf
{{-- status is auto-set in controller; hidden default --}}
<input type="hidden" name="status" value="approved">

<div style="display:grid;grid-template-columns:1fr 380px;gap:1.5rem;align-items:start;">

    {{-- LEFT: Catalog --}}
    <div>
        {{-- Booking selector — cards --}}
        <div class="card mb-3">
            <div class="card-grad-header" style="background:linear-gradient(135deg,#1e40af,#1d4ed8);">
                <h6><i class="fas fa-bed me-2"></i>Select Booking <span style="color:rgba(255,255,255,.6);font-size:.75rem;font-weight:400;">— click to select</span></h6>
            </div>
            <div class="card-body" style="padding:1.25rem;">
                <input type="hidden" name="booking_id" id="bookingId" required>
                @if($bookings->isEmpty())
                <div style="text-align:center;padding:1.5rem;color:#94a3b8;">
                    <i class="fas fa-calendar-times" style="font-size:2rem;opacity:.3;display:block;margin-bottom:.5rem;"></i>
                    No active bookings found.
                </div>
                @else
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:.75rem;">
                    @foreach($bookings as $b)
                    @php
                        $nights = $b->check_in->diffInDays($b->check_out);
                        $sc = ['confirmed'=>['#dbeafe','#1e40af'],'checked_in'=>['#d1fae5','#065f46'],'pending'=>['#fef3c7','#92400e']];
                        [$sbg,$stxt] = $sc[$b->status] ?? ['#f1f5f9','#64748b'];
                        $isSelected = old('booking_id', $selectedBooking?->id) == $b->id;
                    @endphp
                    <div class="booking-pick-card {{ $isSelected ? 'selected' : '' }}"
                         data-id="{{ $b->id }}"
                         data-guest="{{ $b->guest_name }}"
                         data-room="{{ $b->room_number ?? 'Unassigned' }}"
                         data-checkin="{{ $b->check_in->format('M d, Y') }}"
                         data-checkout="{{ $b->check_out->format('M d, Y') }}"
                         onclick="selectBookingCard(this)"
                         style="border:2px solid {{ $isSelected ? '#1e40af' : '#e2e8f0' }};border-radius:.75rem;padding:1rem;cursor:pointer;transition:all .18s;background:{{ $isSelected ? '#eff6ff' : '#fff' }};position:relative;">

                        {{-- Selected indicator --}}
                        <div class="bpc-check" style="position:absolute;top:.6rem;right:.6rem;width:20px;height:20px;background:#1e40af;border-radius:50%;display:{{ $isSelected ? 'flex' : 'none' }};align-items:center;justify-content:center;">
                            <i class="fas fa-check" style="color:#fff;font-size:.6rem;"></i>
                        </div>

                        <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:.625rem;">
                            <div style="width:36px;height:36px;background:linear-gradient(135deg,#1e40af,#1d4ed8);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fas fa-bed" style="color:#fff;font-size:.85rem;"></i>
                            </div>
                            <div>
                                <div style="font-weight:700;color:#1e293b;font-size:.875rem;">#{{ str_pad($b->id,6,'0',STR_PAD_LEFT) }}</div>
                                <div style="font-size:.72rem;color:#64748b;">{{ $b->guest_name }}</div>
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.4rem;font-size:.78rem;">
                            <div style="background:#f8fafc;border-radius:.4rem;padding:.35rem .5rem;">
                                <div style="color:#94a3b8;font-size:.65rem;text-transform:uppercase;margin-bottom:.1rem;">Room</div>
                                <div style="font-weight:700;color:#1e293b;">{{ $b->room_number ?? '—' }}</div>
                            </div>
                            <div style="background:#f8fafc;border-radius:.4rem;padding:.35rem .5rem;">
                                <div style="color:#94a3b8;font-size:.65rem;text-transform:uppercase;margin-bottom:.1rem;">Nights</div>
                                <div style="font-weight:700;color:#1e293b;">{{ $nights }}</div>
                            </div>
                            <div style="background:#f8fafc;border-radius:.4rem;padding:.35rem .5rem;">
                                <div style="color:#94a3b8;font-size:.65rem;text-transform:uppercase;margin-bottom:.1rem;">Check-in</div>
                                <div style="font-weight:600;color:#1e293b;">{{ $b->check_in->format('M d') }}</div>
                            </div>
                            <div style="background:#f8fafc;border-radius:.4rem;padding:.35rem .5rem;">
                                <div style="color:#94a3b8;font-size:.65rem;text-transform:uppercase;margin-bottom:.1rem;">Check-out</div>
                                <div style="font-weight:600;color:#1e293b;">{{ $b->check_out->format('M d') }}</div>
                            </div>
                        </div>

                        <div style="margin-top:.5rem;">
                            <span style="background:{{ $sbg }};color:{{ $stxt }};font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:20px;text-transform:uppercase;">{{ ucfirst(str_replace('_',' ',$b->status)) }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- Services --}}
        @if($services->isNotEmpty())
        <div class="card mb-3">
            <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
                <h6><i class="fas fa-concierge-bell me-2"></i>Services</h6>
            </div>
            <div class="card-body" style="padding:1.25rem;">
                @php $categoryLabels = \App\Models\Catalog::getServiceCategories(); @endphp
                @foreach($services as $category => $items)
                <div style="margin-bottom:1.25rem;">
                    <p style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;margin:0 0 .6rem;padding-bottom:.4rem;border-bottom:1px solid #f1f5f9;">
                        {{ $categoryLabels[$category] ?? ucwords(str_replace('_',' ',$category)) }}
                    </p>
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:.6rem;">
                        @foreach($items as $item)
                        @include('service-requests._catalog-card', ['item' => $item])
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Amenities --}}
        @if($amenities->isNotEmpty())
        <div class="card mb-3">
            <div class="card-grad-header" style="background:linear-gradient(135deg,#1a5c38,#0d3d22);">
                <h6><i class="fas fa-star me-2"></i>Chargeable Amenities</h6>
            </div>
            <div class="card-body" style="padding:1.25rem;">
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:.6rem;">
                    @foreach($amenities as $item)
                    @include('service-requests._catalog-card', ['item' => $item])
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- RIGHT: Cart --}}
    <div style="position:sticky;top:1.5rem;">
        <div class="card">
            <div class="card-grad-header" style="background:linear-gradient(135deg,#344767,#1e293b);">
                <h6><i class="fas fa-shopping-cart me-2"></i>Order Summary</h6>
            </div>
            <div class="card-body" style="padding:1.25rem;">

                <div id="cartEmpty" style="text-align:center;padding:1.5rem 0;color:#94a3b8;">
                    <i class="fas fa-concierge-bell" style="font-size:2rem;opacity:.2;display:block;margin-bottom:.5rem;"></i>
                    <span style="font-size:.875rem;">No items selected yet</span>
                </div>

                <div id="cartItems" style="display:none;"></div>

                <div id="cartFooter" style="display:none;border-top:2px solid #e2e8f0;margin-top:.75rem;padding-top:.75rem;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                        <span style="font-weight:700;color:#344767;">Total</span>
                        <span style="font-weight:800;color:#2d7a4f;font-size:1.15rem;" id="cartTotal">₱0.00</span>
                    </div>
                    <button type="submit" class="quick-action-btn w-100" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;justify-content:center;">
                        <i class="fas fa-check me-1"></i> <span id="submitLabel">Submit Request</span>
                    </button>
                    <a href="{{ route('service-requests.index') }}" class="quick-action-btn w-100 mt-2" style="background:#f1f5f9;color:#64748b;justify-content:center;">
                        Cancel
                    </a>
                </div>

                {{-- Show cancel when cart empty too --}}
                <div id="cancelBtn" style="margin-top:1rem;">
                    <a href="{{ route('service-requests.index') }}" class="quick-action-btn w-100" style="background:#f1f5f9;color:#64748b;justify-content:center;">
                        Cancel
                    </a>
                </div>

            </div>
        </div>
    </div>

</div>

{{-- Hidden inputs populated by JS --}}
<div id="hiddenInputs"></div>

</form>

<style>
.catalog-card { border:2px solid #e2e8f0;border-radius:.75rem;padding:.875rem;cursor:pointer;transition:all .18s;background:#fff;position:relative;user-select:none; }
.catalog-card:hover { border-color:#2d7a4f;background:#f0fdf4;transform:translateY(-1px);box-shadow:0 3px 10px rgba(45,122,79,.12); }
.catalog-card.selected { border-color:#2d7a4f;background:#f0fdf4;box-shadow:0 0 0 3px rgba(45,122,79,.18); }
.catalog-card .sel-badge { position:absolute;top:.5rem;right:.5rem;width:20px;height:20px;background:#2d7a4f;border-radius:50%;display:none;align-items:center;justify-content:center; }
.catalog-card.selected .sel-badge { display:flex; }
.booking-pick-card:hover { border-color:#1e40af!important; background:#eff6ff!important; transform:translateY(-1px); box-shadow:0 3px 10px rgba(30,64,175,.12); }
.qty-btn { width:28px;height:28px;border-radius:.4rem;border:1.5px solid #e2e8f0;background:#fff;font-size:1rem;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#344767;transition:all .15s;flex-shrink:0; }
.qty-btn:hover { border-color:#2d7a4f;background:#f0fdf4;color:#2d7a4f; }
.cart-item { display:flex;align-items:center;gap:.5rem;padding:.6rem .5rem;border-bottom:1px solid #f1f5f9; }
.cart-item:last-child { border-bottom:none; }
</style>

<script>
// selected: { id: { name, price, unit, qty } }
const selected = {};

function fmt(n) {
    return '₱' + parseFloat(n).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

function toggleCard(id, name, price, unit) {
    if (selected[id]) {
        // deselect
        delete selected[id];
        const card = document.querySelector(`.catalog-card[data-id="${id}"]`);
        if (card) card.classList.remove('selected');
    } else {
        selected[id] = { name, price: parseFloat(price), unit, qty: 1 };
        const card = document.querySelector(`.catalog-card[data-id="${id}"]`);
        if (card) card.classList.add('selected');
    }
    renderCart();
}

function changeQty(id, delta) {
    if (!selected[id]) return;
    selected[id].qty = Math.max(1, selected[id].qty + delta);
    renderCart();
}

function removeItem(id) {
    delete selected[id];
    const card = document.querySelector(`.catalog-card[data-id="${id}"]`);
    if (card) card.classList.remove('selected');
    renderCart();
}

function renderCart() {
    const ids = Object.keys(selected);
    const cartEmpty  = document.getElementById('cartEmpty');
    const cartItems  = document.getElementById('cartItems');
    const cartFooter = document.getElementById('cartFooter');
    const cancelBtn  = document.getElementById('cancelBtn');
    const submitLabel = document.getElementById('submitLabel');

    if (ids.length === 0) {
        cartEmpty.style.display  = 'block';
        cartItems.style.display  = 'none';
        cartFooter.style.display = 'none';
        cancelBtn.style.display  = 'block';
        renderHiddenInputs();
        return;
    }

    cartEmpty.style.display  = 'none';
    cartItems.style.display  = 'block';
    cartFooter.style.display = 'block';
    cancelBtn.style.display  = 'none';
    submitLabel.textContent  = `Submit ${ids.length} Request${ids.length > 1 ? 's' : ''}`;

    let total = 0;
    cartItems.innerHTML = ids.map(id => {
        const s = selected[id];
        const sub = s.price * s.qty;
        total += sub;
        return `<div class="cart-item">
            <div style="flex:1;min-width:0;">
                <div style="font-size:.85rem;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${s.name}</div>
                <div style="font-size:.75rem;color:#64748b;">${fmt(s.price)} / ${s.unit || 'unit'}</div>
            </div>
            <div style="display:flex;align-items:center;gap:.3rem;flex-shrink:0;">
                <button type="button" class="qty-btn" onclick="changeQty('${id}', -1)">−</button>
                <span style="min-width:22px;text-align:center;font-weight:700;font-size:.9rem;color:#1e293b;">${s.qty}</span>
                <button type="button" class="qty-btn" onclick="changeQty('${id}', 1)">+</button>
            </div>
            <div style="min-width:60px;text-align:right;font-weight:700;color:#2d7a4f;font-size:.875rem;">${fmt(sub)}</div>
            <button type="button" onclick="removeItem('${id}')" style="background:none;border:none;color:#ef4444;cursor:pointer;padding:0 .2rem;font-size:.9rem;flex-shrink:0;">
                <i class="fas fa-times"></i>
            </button>
        </div>`;
    }).join('');

    document.getElementById('cartTotal').textContent = fmt(total);
    renderHiddenInputs();
}

function renderHiddenInputs() {
    document.getElementById('hiddenInputs').innerHTML = Object.keys(selected).map((id, i) => {
        const s = selected[id];
        return `<input type="hidden" name="services[${i}][id]" value="${id}">
                <input type="hidden" name="services[${i}][amount]" value="${(s.price * s.qty).toFixed(2)}">`;
    }).join('');
}

function selectBookingCard(card) {
    // Deselect all
    document.querySelectorAll('.booking-pick-card').forEach(c => {
        c.style.border = '2px solid #e2e8f0';
        c.style.background = '#fff';
        c.querySelector('.bpc-check').style.display = 'none';
    });
    // Select clicked
    card.style.border = '2px solid #1e40af';
    card.style.background = '#eff6ff';
    card.querySelector('.bpc-check').style.display = 'flex';
    document.getElementById('bookingId').value = card.dataset.id;
}

function loadBookingInfo(bookingId) {
    const sel    = document.getElementById('bookingSelect');
    const opt    = sel ? sel.options[sel.selectedIndex] : null;
    const panel  = document.getElementById('bookingInfo');
    if (!bookingId || !panel) return;
    document.getElementById('infoGuest').textContent    = opt?.dataset.guest ?? '';
    document.getElementById('infoRoom').textContent     = opt?.dataset.room ?? '';
    document.getElementById('infoCheckin').textContent  = opt?.dataset.checkin ?? '';
    document.getElementById('infoCheckout').textContent = opt?.dataset.checkout ?? '';
    panel.style.display = 'block';
}

document.getElementById('srForm').addEventListener('submit', function(e) {
    renderHiddenInputs();
    if (Object.keys(selected).length === 0) {
        e.preventDefault();
        alert('Please select at least one item before submitting.');
        return;
    }
    if (!document.getElementById('bookingId').value) {
        e.preventDefault();
        alert('Please select a booking.');
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const sel = document.getElementById('bookingSelect');
    if (sel.value) loadBookingInfo(sel.value);
});
</script>
@endsection
