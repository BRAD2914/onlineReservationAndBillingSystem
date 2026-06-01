@php $r = $room; @endphp

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">
    <div class="form-group">
        <label class="form-label-sm">Room Number <span style="color:#c0392b;">*</span></label>
        <input type="text" name="room_number" class="form-control" value="{{ old('room_number',$r?->room_number) }}" placeholder="e.g., 101, 202" required>
        <small style="color:#67748e;">Must be unique</small>
    </div>
    <div class="form-group">
        <label class="form-label-sm">Room Type <span style="color:#c0392b;">*</span></label>
        <select name="room_type" id="roomTypeSelect" class="form-control" required>
            <option value="">— Select Type —</option>
            @foreach(['Standard','Deluxe','Twin','Single','Function Hall'] as $t)
            <option value="{{ $t }}" {{ old('room_type',$r?->room_type)==$t?'selected':'' }}>{{ $t }}</option>
            @endforeach
        </select>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">
    <div class="form-group">
        <label class="form-label-sm" id="rateLabel"><i class="fas fa-peso-sign"></i> <span id="rateText">Rate per Night</span> (&#8369;) <span style="color:#c0392b;">*</span></label>
        <input type="number" step="0.01" name="rate_per_night" class="form-control" value="{{ old('rate_per_night',$r?->rate_per_night) }}" placeholder="0.00" required>
        <small style="color:#e67e22;"><i class="fas fa-sync-alt"></i> Changing this will update all rooms of the same type</small>
    </div>
    <div class="form-group">
        <label class="form-label-sm">Capacity <span style="color:#c0392b;">*</span></label>
        <input type="number" name="capacity" class="form-control" value="{{ old('capacity',$r?->capacity??2) }}" min="1" required>
        <small style="color:#67748e;">Number of guests</small>
    </div>
    <div class="form-group">
        <label class="form-label-sm">Floor</label>
        <input type="text" name="floor" class="form-control" value="{{ old('floor',$r?->floor) }}" placeholder="e.g., 1st, 2nd, Ground">
    </div>
</div>

<div class="form-group" style="margin-bottom:1.5rem;">
    <label class="form-label-sm">Status <span style="color:#c0392b;">*</span></label>
    <select name="status" class="form-control" required>
        @foreach(['available'=>'Available','occupied'=>'Occupied','maintenance'=>'Maintenance','reserved'=>'Reserved'] as $v=>$l)
        <option value="{{ $v }}" {{ old('status',$r?->status??'available')==$v?'selected':'' }}>{{ $l }}</option>
        @endforeach
    </select>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
    <div class="form-group">
        <label class="form-label-sm">Description</label>
        <textarea name="description" class="form-control" rows="3" placeholder="Brief description of the room">{{ old('description',$r?->description) }}</textarea>
    </div>
    <div class="form-group">
        <label class="form-label-sm">Amenities</label>
        @php $selectedIds = old('amenity_ids', $r?->getAmenities()->pluck('id')->toArray() ?? []); @endphp
        @if($amenities->isEmpty())
            <p style="color:#8392ab;font-size:.85rem;margin:.5rem 0 0;">No amenities defined yet.</p>
        @else
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.4rem .75rem;max-height:160px;overflow-y:auto;padding:.5rem;border:1px solid #d2d6da;border-radius:.5rem;background:#fafafa;">
                @foreach($amenities as $amenity)
                <label style="display:flex;align-items:center;gap:.4rem;font-size:.85rem;color:#344767;cursor:pointer;margin:0;">
                    <input type="checkbox" name="amenity_ids[]" value="{{ $amenity->id }}"
                        {{ in_array($amenity->id, $selectedIds) ? 'checked' : '' }}>
                    @if($amenity->icon)<i class="fas {{ $amenity->icon }}" style="color:#2d7a4f;width:14px;"></i>@endif
                    {{ $amenity->name }}
                </label>
                @endforeach
            </div>
        @endif
    </div>
</div>

<div class="form-group" style="margin-top:1.5rem;">
    <label class="form-label-sm">Room Image</label>
    @if($r?->image)
        <div style="margin-bottom:.75rem;">
            <img src="{{ Storage::url($r->image) }}" alt="Room image" style="max-width:200px;max-height:140px;border-radius:8px;object-fit:cover;border:1px solid #e0e0e0;">
            <small style="display:block;color:#67748e;margin-top:.25rem;">Current image — upload a new one to replace it</small>
        </div>
    @endif
    <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
    <small style="color:#67748e;">JPG, PNG or WebP — max 2MB. Shown to guests when checking room availability.</small>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sel = document.getElementById('roomTypeSelect');
    const txt = document.getElementById('rateText');
    if (sel && txt) {
        const update = () => txt.textContent = sel.value === 'Function Hall' ? 'Rate per Rent' : 'Rate per Night';
        sel.addEventListener('change', update); update();
    }
});
</script>
