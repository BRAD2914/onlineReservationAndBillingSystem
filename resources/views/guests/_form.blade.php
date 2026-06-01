@php $g = $guest; @endphp

<div class="card mb-4">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-user"></i> Personal Information</h6></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
            <div class="form-group">
                <label class="form-label-sm">First Name <span style="color:#c0392b;">*</span></label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name',$g?->first_name) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label-sm">Last Name <span style="color:#c0392b;">*</span></label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name',$g?->last_name) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label-sm">Email <span style="color:#67748e;font-weight:400;">(Optional)</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email',$g?->email) }}" placeholder="Leave blank if not available">
                <small style="color:#67748e;">Account created only if email is provided</small>
            </div>
            <div class="form-group">
                <label class="form-label-sm">Phone <span style="color:#c0392b;">*</span></label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone',$g?->phone) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label-sm">Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth',$g?->date_of_birth?->format('Y-m-d')) }}">
            </div>
            <div class="form-group">
                <label class="form-label-sm">Nationality</label>
                <input type="text" name="nationality" class="form-control" value="{{ old('nationality',$g?->nationality) }}" placeholder="e.g., Filipino, American">
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-map-marker-alt"></i> Address</h6></div>
    <div class="card-body">
        <div class="form-group" style="margin-bottom:1rem;">
            <label class="form-label-sm">Address</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address',$g?->address) }}</textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
            <div class="form-group">
                <label class="form-label-sm">City</label>
                <input type="text" name="city" class="form-control" value="{{ old('city',$g?->city) }}">
            </div>
            <div class="form-group">
                <label class="form-label-sm">State / Province</label>
                <input type="text" name="state" class="form-control" value="{{ old('state',$g?->state) }}">
            </div>
            <div class="form-group">
                <label class="form-label-sm">Country</label>
                <input type="text" name="country" class="form-control" value="{{ old('country',$g?->country) }}">
            </div>
            <div class="form-group">
                <label class="form-label-sm">Zip Code</label>
                <input type="text" name="zip_code" class="form-control" value="{{ old('zip_code',$g?->zip_code) }}">
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-id-card"></i> Identification & Type</h6></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.5rem;">
            <div class="form-group">
                <label class="form-label-sm">ID Type</label>
                <select name="id_type" class="form-control">
                    <option value="">— Select —</option>
                    @foreach(['Passport','Driver License','National ID','Other'] as $t)
                    <option value="{{ $t }}" {{ old('id_type',$g?->id_type)==$t?'selected':'' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label-sm">ID Number</label>
                <input type="text" name="id_number" class="form-control" value="{{ old('id_number',$g?->id_number) }}">
            </div>
            <div class="form-group">
                <label class="form-label-sm">Guest Type <span style="color:#c0392b;">*</span></label>
                <select name="guest_type" class="form-control" required>
                    @foreach(['regular'=>'Regular','vip'=>'VIP','corporate'=>'Corporate'] as $v=>$l)
                    <option value="{{ $v }}" {{ old('guest_type',$g?->guest_type)==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6 class="section-title" style="margin:0;"><i class="fas fa-clipboard"></i> Preferences & Notes</h6></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
            <div class="form-group">
                <label class="form-label-sm">Preferences</label>
                <textarea name="preferences" class="form-control" rows="3" placeholder="Non-smoking, high floor, extra pillows...">{{ old('preferences',$g?->preferences) }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label-sm">Notes</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Additional notes about the guest...">{{ old('notes',$g?->notes) }}</textarea>
            </div>
        </div>
    </div>
</div>

<style>
.form-label-sm { font-weight:600; color:#344767; margin-bottom:.5rem; display:block; font-size:.875rem; }
</style>
