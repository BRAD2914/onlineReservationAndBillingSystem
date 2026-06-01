@extends('layouts.app')
@section('title', 'Block Room ' . $room->room_number)
@section('page-title', 'Block Room')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#c0392b,#922b21);">
    <div>
        <h3><i class="fas fa-ban"></i> Block Room {{ $room->room_number }}</h3>
        <p>Temporarily make this room unavailable for bookings</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('rooms.blocking.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#c0392b;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">
    <div class="stat-card" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;border:none;">
        <div style="font-size:.8rem;opacity:.85;margin-bottom:.5rem;">Room Information</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div><div style="opacity:.8;font-size:.75rem;">Room Number</div><div style="font-size:1.5rem;font-weight:700;">{{ $room->room_number }}</div></div>
            <div><div style="opacity:.8;font-size:.75rem;">Type</div><div style="font-weight:600;">{{ $room->room_type }}</div></div>
            <div><div style="opacity:.8;font-size:.75rem;">Rate/Night</div><div style="font-weight:700;">&#8369;{{ number_format($room->rate_per_night,2) }}</div></div>
            <div><div style="opacity:.8;font-size:.75rem;">Capacity</div><div style="font-weight:600;">{{ $room->capacity }} guests</div></div>
        </div>
    </div>
    <div class="stat-card" style="background:linear-gradient(135deg,#e8a020,#c87f10);color:#fff;border:none;text-align:center;">
        <div style="font-size:.8rem;opacity:.85;margin-bottom:.75rem;">Current Status</div>
        @php $icons=['available'=>'check-circle','occupied'=>'user','maintenance'=>'tools','blocked'=>'ban']; @endphp
        <i class="fas fa-{{ $icons[$room->status] ?? 'question' }}" style="font-size:2.5rem;margin-bottom:.75rem;display:block;"></i>
        <div style="font-size:1.1rem;font-weight:700;">{{ ucfirst($room->status) }}</div>
    </div>
</div>

@if($room->status == 'blocked')
<div style="background:#fee2e2;border-left:4px solid #c0392b;padding:1.25rem;border-radius:.75rem;margin-bottom:1.5rem;">
    <div style="display:flex;align-items:center;gap:.75rem;">
        <i class="fas fa-exclamation-triangle" style="color:#c0392b;font-size:1.25rem;"></i>
        <div>
            <div style="font-weight:700;color:#991b1b;">Room Already Blocked</div>
            <div style="color:#991b1b;font-size:.875rem;">Unblock it first if you need to change the blocking details.</div>
        </div>
    </div>
</div>
<div style="display:flex;gap:1rem;">
    <form action="{{ route('rooms.unblock', $room) }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="quick-action-btn" style="background:#2d7a4f;color:#fff;"
                onclick="return confirm('Unblock Room {{ $room->room_number }}?')">
            <i class="fas fa-check-circle"></i> Unblock Room First
        </button>
    </form>
    <a href="{{ route('rooms.blocking.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>
@else
<div class="card">
    <div class="card-grad-header" style="background:linear-gradient(135deg,#c0392b,#922b21);">
        <h6><i class="fas fa-ban"></i> Block Room {{ $room->room_number }}</h6>
    </div>
    <div class="card-body" style="padding:2rem;">
        <form action="{{ route('rooms.block', $room) }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Reason for Blocking <span class="text-danger">*</span></label>
                    <textarea name="block_reason" class="form-control" rows="3" required
                              placeholder="e.g., AC Maintenance, Bathroom Renovation...">{{ old('block_reason') }}</textarea>
                    @error('block_reason')<div class="text-danger mt-1 small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Block From Date</label>
                    <input type="date" name="blocked_from" class="form-control" value="{{ old('blocked_from', date('Y-m-d')) }}" id="fromDate">
                    <small class="text-muted">Leave empty to start immediately</small>
                    @error('blocked_from')<div class="text-danger mt-1 small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Block Until Date</label>
                    <input type="date" name="blocked_until" class="form-control" value="{{ old('blocked_until') }}" id="untilDate">
                    <small class="text-muted">Leave empty for indefinite blocking</small>
                    @error('blocked_until')<div class="text-danger mt-1 small">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;">
                        <input type="checkbox" name="auto_unblock" id="autoUnblock" value="1" {{ old('auto_unblock') ? 'checked' : '' }} disabled>
                        <span class="fw-semibold"><i class="fas fa-clock" style="color:#2d7a4f;"></i> Enable Auto-Unblock</span>
                    </label>
                    <small class="text-muted d-block mt-1">Automatically unblock when end date is reached (requires end date)</small>
                </div>
            </div>

            <div style="background:#e8f5e9;border-left:4px solid #2d7a4f;padding:1rem;border-radius:.5rem;margin:1.5rem 0;">
                <strong><i class="fas fa-eye" style="color:#2d7a4f;"></i> Preview:</strong>
                <div id="preview" style="margin-top:.35rem;font-size:.875rem;color:#344767;">
                    Room {{ $room->room_number }} will be blocked starting from today.
                </div>
            </div>

            <div style="display:flex;gap:1rem;">
                <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#c0392b,#922b21);color:#fff;">
                    <i class="fas fa-ban"></i> Block Room
                </button>
                <a href="{{ route('rooms.blocking.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endif

<script>
const roomNum = '{{ $room->room_number }}';
const today = '{{ date("Y-m-d") }}';
const fromEl = document.getElementById('fromDate');
const untilEl = document.getElementById('untilDate');
const autoEl = document.getElementById('autoUnblock');
const preview = document.getElementById('preview');

function updatePreview() {
    if (!preview) return;
    const from = fromEl?.value || today;
    const until = untilEl?.value;
    let txt = `Room ${roomNum} will be blocked`;
    txt += from === today ? ' starting from today' : ` from ${new Date(from+'T00:00').toLocaleDateString()}`;
    if (until) {
        txt += ` until ${new Date(until+'T00:00').toLocaleDateString()}`;
        const days = Math.ceil((new Date(until) - new Date(from)) / 86400000);
        if (days > 0) txt += ` (${days} day${days>1?'s':''})`;
        txt += autoEl?.checked ? '. <strong>Auto-unblock enabled.</strong>' : '. Manual unblocking required.';
    } else {
        txt += ' indefinitely. Manual unblocking required.';
    }
    preview.innerHTML = txt;
}
function toggleAuto() {
    if (autoEl) { autoEl.disabled = !untilEl?.value; if (!untilEl?.value) autoEl.checked = false; }
}
fromEl?.addEventListener('change', updatePreview);
untilEl?.addEventListener('change', () => { toggleAuto(); updatePreview(); });
autoEl?.addEventListener('change', updatePreview);
toggleAuto(); updatePreview();
</script>
<style>@media(max-width:768px){div[style*="grid-template-columns:1fr 1fr"]{grid-template-columns:1fr!important;}}</style>
@endsection
