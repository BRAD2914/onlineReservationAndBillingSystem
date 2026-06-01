@extends('layouts.app')
@section('title', 'Edit Bill #'.$bill->id)
@section('page-title', 'Edit Bill')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-edit"></i> Edit Bill #{{ $bill->id }}</h3>
        <p>Update bill information and charges</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('bills.show', $bill) }}" class="quick-action-btn" style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back to Bill
        </a>
    </div>
</div>

{{-- Booking Info --}}
<div class="card mb-4">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-info-circle"></i> Booking Details</h6></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;">
            <div><div class="detail-label">Booking ID</div><div class="detail-value">#{{ $bill->booking->id }}</div></div>
            <div><div class="detail-label">Guest</div><div class="detail-value">{{ $bill->booking->guest_name }}</div></div>
            <div><div class="detail-label">Room</div><div class="detail-value">{{ $bill->booking->room_number }}</div></div>
        </div>
    </div>
</div>

{{-- Service Requests Panel --}}
<div class="card mb-4">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;">
        <h6 class="section-title" style="margin:0;">
            <i class="fas fa-concierge-bell"></i> Service Requests
            <span id="srBadge" style="display:none;margin-left:.5rem;background:#2d7a4f;color:#fff;border-radius:999px;padding:.1rem .55rem;font-size:.75rem;font-weight:700;vertical-align:middle;"></span>
        </h6>
        <div style="display:flex;gap:.5rem;align-items:center;">
            <span id="srLoadingSpinner" style="display:none;color:#64748b;font-size:.85rem;"><i class="fas fa-spinner fa-spin"></i> Loading…</span>
            <button type="button" onclick="refreshServiceRequests()" class="quick-action-btn" style="background:#e0f2fe;color:#0369a1;padding:.4rem .85rem;font-size:.8rem;">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
            <a href="{{ route('service-requests.create', ['booking_id' => $bill->booking_id]) }}" target="_blank"
               class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;padding:.4rem .85rem;font-size:.8rem;">
                <i class="fas fa-plus"></i> Add Service Request
            </a>
        </div>
    </div>
    <div class="card-body" style="padding:1.25rem 1.5rem;">

        {{-- Filter tabs --}}
        <div style="display:flex;gap:.4rem;margin-bottom:1rem;flex-wrap:wrap;" id="srFilterTabs">
            <button type="button" onclick="filterSR('all')"       class="sr-tab sr-tab-active" data-tab="all">All</button>
            <button type="button" onclick="filterSR('pending')"   class="sr-tab" data-tab="pending">Pending</button>
            <button type="button" onclick="filterSR('approved')"  class="sr-tab" data-tab="approved">Approved</button>
            <button type="button" onclick="filterSR('completed')" class="sr-tab" data-tab="completed">Completed</button>
        </div>

        <div id="srList">
            <div style="text-align:center;padding:2rem;color:#94a3b8;">
                <i class="fas fa-spinner fa-spin" style="font-size:1.5rem;display:block;margin-bottom:.5rem;"></i>
                Loading service requests…
            </div>
        </div>
    </div>
</div>

<form action="{{ route('bills.update', $bill) }}" method="POST">
@csrf @method('PUT')

<div class="card mb-4">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-bed"></i> Room Charges</h6></div>
    <div class="card-body">
        <div style="display:flex;align-items:center;gap:.5rem;">
            <span style="font-weight:700;color:#344767;">&#8369;</span>
            <input type="number" step="0.01" name="room_charges" id="room_charges" class="form-control" value="{{ old('room_charges',$bill->room_charges) }}" required style="max-width:300px;">
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
        <h6 class="section-title" style="margin:0;"><i class="fas fa-plus-circle"></i> Additional Charges</h6>
        <button type="button" onclick="addChargeRow()" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
            <i class="fas fa-plus"></i> Add Charge
        </button>
    </div>
    <div class="card-body">
        <div id="chargesContainer">
            @foreach($bill->charges ?? [] as $i => $charge)
            @php $charge = is_array($charge) ? (object)$charge : $charge; @endphp
            <div class="charge-row" data-index="{{ $i }}" {{ !empty($charge->service_request_id) ? 'data-service-id='.$charge->service_request_id : '' }}>
                <div>
                    <input type="text" name="charges[{{ $i }}][description]" class="form-control" value="{{ $charge->description }}" required {{ !empty($charge->service_request_id) ? 'readonly style=background:#f8f9fa;' : '' }}>
                    @if(!empty($charge->service_request_id))
                        <input type="hidden" name="charges[{{ $i }}][service_request_id]" value="{{ $charge->service_request_id }}">
                        <small style="color:#2d7a4f;"><i class="fas fa-link"></i> SR #{{ $charge->service_request_id }}</small>
                    @endif
                </div>
                <div style="display:flex;align-items:center;gap:.25rem;">
                    <span style="color:#344767;font-weight:700;">&#8369;</span>
                    <input type="number" step="0.01" name="charges[{{ $i }}][amount]" class="form-control charge-amount" value="{{ $charge->amount }}" required oninput="calcCharges()" {{ !empty($charge->service_request_id) ? 'readonly style=background:#f8f9fa;' : '' }}>
                </div>
                <div>
                    <select name="charges[{{ $i }}][category]" class="form-control" {{ !empty($charge->service_request_id) ? 'disabled style=background:#f8f9fa;' : '' }}>
                        @foreach(['room_service'=>'Room Service','minibar'=>'Minibar','laundry'=>'Laundry','restaurant'=>'Restaurant','spa'=>'Spa','other'=>'Other'] as $v=>$l)
                        <option value="{{ $v }}" {{ ($charge->category ?? '') == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                    @if(!empty($charge->service_request_id))
                        <input type="hidden" name="charges[{{ $i }}][category]" value="{{ $charge->category ?? 'other' }}">
                    @endif
                </div>
                <button type="button" class="quick-action-btn" style="background:#dc3545;color:#fff;padding:.5rem .75rem;" onclick="this.closest('.charge-row').remove();calcCharges();">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            @endforeach
        </div>

        <div style="background:#f8f9fa;border-radius:.5rem;padding:1rem;display:flex;justify-content:space-between;align-items:center;margin-top:.75rem;">
            <span style="color:#67748e;font-weight:600;">Additional Charges Total:</span>
            <strong id="additionalTotal" style="color:#344767;font-size:1.1rem;">&#8369;0.00</strong>
        </div>
    </div>
</div>

<div class="card mb-4" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);border:none;">
    <div class="card-body" style="display:flex;justify-content:space-between;align-items:center;padding:1.5rem;">
        <h5 style="color:#fff;margin:0;"><i class="fas fa-calculator"></i> Total Amount</h5>
        <h3 id="totalAmount" style="color:#fff;margin:0;font-weight:700;">&#8369;{{ number_format($bill->total_amount,2) }}</h3>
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
                    <option value="{{ $v }}" {{ $bill->payment_status==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label-sm">Payment Method</label>
                <input type="text" name="payment_method" class="form-control" value="{{ old('payment_method',$bill->payment_method) }}" placeholder="Cash, GCash...">
            </div>
        </div>
        <div class="form-group" style="margin-top:1rem;">
            <label class="form-label-sm">Notes</label>
            <textarea name="notes" class="form-control" rows="3">{{ old('notes',$bill->notes) }}</textarea>
        </div>
    </div>
</div>

<div style="display:flex;gap:1rem;">
    <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
        <i class="fas fa-save"></i> Update Bill
    </button>
    <a href="{{ route('bills.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
        <i class="fas fa-times"></i> Cancel
    </a>
</div>
</form>

<style>
.detail-label { color:#67748e; font-size:.75rem; text-transform:uppercase; font-weight:700; margin-bottom:.3rem; }
.detail-value { color:#344767; font-size:.95rem; font-weight:600; }
.form-label-sm { font-weight:600; color:#344767; margin-bottom:.5rem; display:block; font-size:.875rem; }
.charge-row { display:grid; grid-template-columns:2fr 1fr 1fr auto; gap:.75rem; margin-bottom:.75rem; align-items:start; }
.sr-tab { border:1px solid #e2e8f0; background:#f8fafc; color:#64748b; border-radius:.5rem; padding:.3rem .85rem; font-size:.8rem; font-weight:600; cursor:pointer; transition:all .15s; }
.sr-tab:hover { background:#e0f2fe; color:#0369a1; border-color:#bae6fd; }
.sr-tab-active { background:#2d7a4f; color:#fff; border-color:#2d7a4f; }
.sr-item { display:flex; justify-content:space-between; align-items:center; padding:.85rem 1rem; border-radius:.6rem; margin-bottom:.5rem; border:1px solid #e2e8f0; background:#fff; gap:1rem; }
.sr-item:last-child { margin-bottom:0; }
.sr-item-added { background:#f0fdf4; border-color:#86efac; }
.sr-status-badge { display:inline-block; padding:.15rem .55rem; border-radius:999px; font-size:.7rem; font-weight:700; text-transform:uppercase; }
</style>

<script>
let chargeIdx = {{ count($bill->charges ?? []) }};
const currentBookingId = {{ $bill->booking_id }};
let allServiceRequests = [];
let currentFilter = 'all';

// Already-added SR ids (from existing charges)
const addedSrIds = new Set([
    @foreach(array_filter($bill->charges ?? [], fn($c) => !empty($c['service_request_id'] ?? $c->service_request_id ?? null)) as $c)
    @php $c = is_array($c) ? (object)$c : $c; @endphp
    {{ $c->service_request_id }},
    @endforeach
]);

document.addEventListener('DOMContentLoaded', () => {
    calcCharges();
    loadServiceRequests();
});
document.getElementById('room_charges').addEventListener('input', calcTotal);

/* ── Service Requests ── */
function loadServiceRequests() {
    document.getElementById('srLoadingSpinner').style.display = 'inline';
    fetch(`/bills/service-requests/${currentBookingId}?all=1`)
        .then(r => r.json())
        .then(data => {
            allServiceRequests = data;
            renderSRList();
            const badge = document.getElementById('srBadge');
            if (data.length) { badge.textContent = data.length; badge.style.display = 'inline'; }
        })
        .catch(() => {
            document.getElementById('srList').innerHTML =
                '<div style="color:#ef4444;padding:1rem;"><i class="fas fa-exclamation-circle"></i> Failed to load service requests.</div>';
        })
        .finally(() => { document.getElementById('srLoadingSpinner').style.display = 'none'; });
}

function refreshServiceRequests() { loadServiceRequests(); }

function filterSR(tab) {
    currentFilter = tab;
    document.querySelectorAll('.sr-tab').forEach(t => {
        t.classList.toggle('sr-tab-active', t.dataset.tab === tab);
    });
    renderSRList();
}

function renderSRList() {
    const list = document.getElementById('srList');
    let items = currentFilter === 'all'
        ? allServiceRequests
        : allServiceRequests.filter(s => s.status === currentFilter);

    if (!items.length) {
        list.innerHTML = `<div style="text-align:center;padding:1.5rem;color:#94a3b8;font-size:.875rem;">
            <i class="fas fa-inbox" style="font-size:1.5rem;display:block;margin-bottom:.5rem;opacity:.4;"></i>
            No ${currentFilter === 'all' ? '' : currentFilter + ' '}service requests found.
        </div>`;
        return;
    }

    const statusColors = {
        pending:   { bg:'#fef3c7', color:'#92400e' },
        approved:  { bg:'#dbeafe', color:'#1e40af' },
        completed: { bg:'#d1fae5', color:'#065f46' },
        rejected:  { bg:'#fee2e2', color:'#991b1b' },
    };

    list.innerHTML = items.map(s => {
        const sc = statusColors[s.status] || { bg:'#f1f5f9', color:'#64748b' };
        const isAdded = addedSrIds.has(s.id);
        const canAdd  = !isAdded && s.status !== 'rejected';
        return `<div class="sr-item ${isAdded ? 'sr-item-added' : ''}" id="sr-item-${s.id}">
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.25rem;flex-wrap:wrap;">
                    <strong style="color:#1e293b;font-size:.875rem;">${s.service_name || s.description || '—'}</strong>
                    <span class="sr-status-badge" style="background:${sc.bg};color:${sc.color};">${s.status}</span>
                    <span style="color:#94a3b8;font-size:.75rem;">SR #${s.id}</span>
                </div>
                ${s.description && s.description !== s.service_name
                    ? `<div style="color:#64748b;font-size:.78rem;line-height:1.4;">${s.description}</div>` : ''}
                ${s.staff_notes
                    ? `<div style="margin-top:.3rem;font-size:.75rem;color:#0369a1;"><i class="fas fa-comment-alt"></i> ${s.staff_notes}</div>` : ''}
            </div>
            <div style="display:flex;align-items:center;gap:.75rem;flex-shrink:0;">
                <strong style="color:#2d7a4f;font-size:.95rem;">&#8369;${parseFloat(s.amount).toFixed(2)}</strong>
                ${isAdded
                    ? `<span style="color:#2d7a4f;font-size:.8rem;font-weight:600;"><i class="fas fa-check-circle"></i> Added</span>`
                    : canAdd
                        ? `<button type="button" onclick="addSR(${s.id})"
                               class="quick-action-btn" style="background:#2d7a4f;color:#fff;padding:.35rem .85rem;font-size:.8rem;">
                               <i class="fas fa-plus"></i> Add to Bill
                           </button>`
                        : `<span style="color:#94a3b8;font-size:.8rem;">N/A</span>`
                }
            </div>
        </div>`;
    }).join('');
}

function addSR(id) {
    const s = allServiceRequests.find(x => x.id === id);
    if (!s) return;
    const catMap = { room_service:'room_service', laundry:'laundry', minibar:'minibar', spa:'spa', restaurant:'restaurant' };
    addChargeRow(s.service_name || s.description, s.amount, catMap[s.service_type] || 'other', s.id, true);
    addedSrIds.add(id);
    renderSRList(); // refresh to show "Added" state
}

/* ── Charges ── */
function addChargeRow(desc='', amt='', cat='other', srId=null, readonly=false) {
    const c = document.getElementById('chargesContainer');
    const row = document.createElement('div');
    row.className = 'charge-row'; row.dataset.index = chargeIdx;
    if (srId) row.dataset.serviceId = srId;
    const cats = ['room_service','minibar','laundry','restaurant','spa','other'];
    row.innerHTML = `
        <div>
            <input type="text" name="charges[${chargeIdx}][description]" class="form-control" placeholder="Description" value="${desc}" required ${readonly ? 'readonly style=background:#f8f9fa;' : ''}>
            ${srId ? `<input type="hidden" name="charges[${chargeIdx}][service_request_id]" value="${srId}"><small style="color:#2d7a4f;"><i class="fas fa-link"></i> SR #${srId}</small>` : ''}
        </div>
        <div style="display:flex;align-items:center;gap:.25rem;">
            <span style="color:#344767;font-weight:700;">&#8369;</span>
            <input type="number" step="0.01" name="charges[${chargeIdx}][amount]" class="form-control charge-amount" placeholder="0.00" value="${amt}" required oninput="calcCharges()" ${readonly ? 'readonly style=background:#f8f9fa;' : ''}>
        </div>
        <div>
            <select name="charges[${chargeIdx}][category]" class="form-control" ${readonly ? 'disabled' : ''}>
                ${cats.map(v => `<option value="${v}" ${v === cat ? 'selected' : ''}>${v.replace('_',' ').replace(/\b\w/g, l => l.toUpperCase())}</option>`).join('')}
            </select>
            ${readonly ? `<input type="hidden" name="charges[${chargeIdx}][category]" value="${cat}">` : ''}
        </div>
        <button type="button" class="quick-action-btn" style="background:#dc3545;color:#fff;padding:.5rem .75rem;"
                onclick="removeSRCharge(this, ${srId})">
            <i class="fas fa-trash"></i>
        </button>`;
    c.appendChild(row); chargeIdx++; calcCharges();
}

function removeSRCharge(btn, srId) {
    btn.closest('.charge-row').remove();
    calcCharges();
    if (srId) {
        addedSrIds.delete(srId);
        renderSRList();
    }
}

function calcCharges() {
    let t = 0; document.querySelectorAll('.charge-amount').forEach(i => t += parseFloat(i.value) || 0);
    document.getElementById('additionalTotal').textContent = '₱' + t.toFixed(2); calcTotal();
}
function calcTotal() {
    const r = parseFloat(document.getElementById('room_charges').value) || 0;
    const a = parseFloat(document.getElementById('additionalTotal').textContent.replace('₱','')) || 0;
    document.getElementById('totalAmount').textContent = '₱' + (r + a).toFixed(2);
}
</script>
@endsection
