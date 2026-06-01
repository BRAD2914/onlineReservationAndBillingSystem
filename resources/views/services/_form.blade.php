@php $item = $item ?? null; $isAmenity = $item && $item->isAmenity(); @endphp

@if($errors->any())
<div class="alert alert-danger mb-3">
    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

{{-- Type selector --}}
<div style="margin-bottom:1.5rem;">
    <label style="font-weight:600;color:#344767;display:block;margin-bottom:.5rem;">Type</label>
    <div style="display:flex;gap:.75rem;">
        <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;padding:.6rem 1.2rem;border:2px solid #e2e8f0;border-radius:.5rem;transition:all .2s;" id="type-service-label">
            <input type="radio" name="type" value="service" id="type-service"
                   {{ old('type', $item?->type ?? 'service') === 'service' ? 'checked' : '' }}
                   onchange="toggleTypeFields(this.value)">
            <i class="fas fa-concierge-bell" style="color:#2d7a4f;"></i> Service
        </label>
        <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;padding:.6rem 1.2rem;border:2px solid #e2e8f0;border-radius:.5rem;transition:all .2s;" id="type-amenity-label">
            <input type="radio" name="type" value="amenity" id="type-amenity"
                   {{ old('type', $item?->type ?? 'service') === 'amenity' ? 'checked' : '' }}
                   onchange="toggleTypeFields(this.value)">
            <i class="fas fa-star" style="color:#43a047;"></i> Amenity
        </label>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">

    {{-- Name --}}
    <div>
        <label style="font-weight:600;color:#344767;">Name <span style="color:#e53e3e;">*</span></label>
        <input type="text" name="name" value="{{ old('name', $item?->name) }}"
               class="form-control mt-1" placeholder="e.g. Room Service, Extra Pillow" required>
    </div>

    {{-- Category (services only) --}}
    <div id="category-field">
        <label style="font-weight:600;color:#344767;">Category <span style="color:#e53e3e;">*</span></label>
        <select name="category" class="form-select mt-1">
            <option value="">— Select Category —</option>
            @foreach($categories as $key => $label)
            <option value="{{ $key }}" {{ old('category', $item?->category) === $key ? 'selected' : '' }}>
                {{ $label }}
            </option>
            @endforeach
        </select>
    </div>

    {{-- Price --}}
    <div>
        <label style="font-weight:600;color:#344767;">Price (₱) <span style="color:#e53e3e;">*</span></label>
        <input type="number" name="price" value="{{ old('price', $item?->price ?? 0) }}"
               class="form-control mt-1" min="0" step="0.01" required>
        <small class="text-muted" id="price-hint">Set to 0 for included amenities.</small>
    </div>

    {{-- Unit --}}
    <div>
        <label style="font-weight:600;color:#344767;">Unit <span style="color:#e53e3e;">*</span></label>
        <input type="text" name="unit" value="{{ old('unit', $item?->unit) }}"
               class="form-control mt-1" placeholder="e.g. per night, per piece, per request" required>
    </div>

    {{-- Sort Order --}}
    <div>
        <label style="font-weight:600;color:#344767;">Sort Order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $item?->sort_order ?? 0) }}"
               class="form-control mt-1" min="0">
    </div>

    {{-- Description --}}
    <div style="grid-column:1/-1;">
        <label style="font-weight:600;color:#344767;">Description</label>
        <textarea name="description" class="form-control mt-1" rows="3"
                  placeholder="Optional description visible to guests">{{ old('description', $item?->description) }}</textarea>
    </div>

    {{-- Active toggle --}}
    <div style="grid-column:1/-1;display:flex;align-items:center;gap:.75rem;">
        <input type="checkbox" name="is_active" id="is_active" value="1"
               {{ old('is_active', $item?->is_active ?? true) ? 'checked' : '' }}
               style="width:1.1rem;height:1.1rem;cursor:pointer;">
        <label for="is_active" style="font-weight:600;color:#344767;cursor:pointer;margin:0;">Active (visible to guests)</label>
    </div>

</div>

<script>
function toggleTypeFields(type) {
    const catField   = document.getElementById('category-field');
    const priceHint  = document.getElementById('price-hint');
    const sLabel     = document.getElementById('type-service-label');
    const aLabel     = document.getElementById('type-amenity-label');

    if (type === 'amenity') {
        catField.style.display = 'none';
        priceHint.textContent  = 'Set to 0 for included amenities, or enter a price for chargeable extras.';
        aLabel.style.borderColor = '#2d7a4f';
        aLabel.style.background  = '#f0fdf4';
        sLabel.style.borderColor = '#e2e8f0';
        sLabel.style.background  = '';
    } else {
        catField.style.display = '';
        priceHint.textContent  = 'Price charged per unit.';
        sLabel.style.borderColor = '#2d7a4f';
        sLabel.style.background  = '#f0fdf4';
        aLabel.style.borderColor = '#e2e8f0';
        aLabel.style.background  = '';
    }
}
// Run on load
document.addEventListener('DOMContentLoaded', function () {
    const checked = document.querySelector('input[name="type"]:checked');
    if (checked) toggleTypeFields(checked.value);
});
</script>
