{{-- Payment Settings Form Partial --}}
{{-- Usage: @include('admin.payment-settings._form', ['setting' => null, 'prefix' => 'add']) --}}

<div class="form-group" style="margin-bottom:1rem;">
    <label class="form-label-sm"><i class="fas fa-credit-card" style="color:#2d7a4f;"></i> Payment Method</label>
    <select name="payment_method" class="form-control" required onchange="toggleFields(this.value,'{{ $prefix }}')">
        <option value="">Select Method</option>
        <option value="bank_transfer" {{ old('payment_method', $setting?->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
        <option value="gcash"         {{ old('payment_method', $setting?->payment_method) == 'gcash'         ? 'selected' : '' }}>GCash</option>
        <option value="paymaya"       {{ old('payment_method', $setting?->payment_method) == 'paymaya'       ? 'selected' : '' }}>PayMaya</option>
    </select>
</div>

<div class="form-group" style="margin-bottom:1rem;">
    <label class="form-label-sm">Account Name</label>
    <input type="text" name="account_name" class="form-control" value="{{ old('account_name', $setting?->account_name) }}" required placeholder="Account holder name">
</div>

<div class="{{ $prefix }}-bank" style="display:{{ old('payment_method', $setting?->payment_method) == 'bank_transfer' ? 'block' : 'none' }};">
    <div class="form-group" style="margin-bottom:1rem;">
        <label class="form-label-sm">Account Number</label>
        <input type="text" name="account_number" class="form-control" value="{{ old('account_number', $setting?->account_number) }}" placeholder="Bank account number">
    </div>
    <div class="form-group" style="margin-bottom:1rem;">
        <label class="form-label-sm">Bank Name</label>
        <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name', $setting?->bank_name) }}" placeholder="e.g. BDO, BPI, Metrobank">
    </div>
</div>

<div class="{{ $prefix }}-mobile" style="display:{{ in_array(old('payment_method', $setting?->payment_method), ['gcash','paymaya']) ? 'block' : 'none' }};">
    <div class="form-group" style="margin-bottom:1rem;">
        <label class="form-label-sm">Mobile Number</label>
        <input type="text" name="mobile_number" class="form-control" value="{{ old('mobile_number', $setting?->mobile_number) }}" placeholder="+63 9XX XXX XXXX">
    </div>
</div>

@if($setting?->qr_code)
<div style="margin-bottom:1rem;">
    <label class="form-label-sm">Current QR Code</label><br>
    <img src="{{ asset('storage/'.$setting->qr_code) }}" style="width:100px;height:100px;border-radius:.5rem;border:2px solid #dee2e6;">
</div>
@endif

<div class="form-group" style="margin-bottom:1rem;">
    <label class="form-label-sm">{{ $setting?->qr_code ? 'Upload New QR Code (Optional)' : 'QR Code (Optional)' }}</label>
    <input type="file" name="qr_code" class="form-control" accept="image/*">
</div>

<div class="form-group">
    <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;font-weight:600;color:#344767;">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $setting?->is_active ?? true) ? 'checked' : '' }}>
        Active (visible to guests)
    </label>
</div>
