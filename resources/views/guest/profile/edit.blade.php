@extends('layouts.app')
@section('title', 'Edit Profile')
@section('page-title', 'Edit Profile')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-user-edit"></i> Edit Profile</h3>
        <p>Update your personal information</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('guest.profile.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card">
    <div class="card-grad-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
        <h6><i class="fas fa-edit"></i> Personal Information</h6>
    </div>
    <div class="card-body" style="padding:2rem;">
        <form action="{{ route('guest.profile.update') }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                    <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                           value="{{ old('first_name', $guest->first_name) }}" required>
                    @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                    <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                           value="{{ old('last_name', $guest->last_name) }}" required>
                    @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $guest->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $guest->phone) }}" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Address</label>
                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2">{{ old('address', $guest->address) }}</textarea>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">City</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city', $guest->city) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">State/Province</label>
                    <input type="text" name="state" class="form-control" value="{{ old('state', $guest->state) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Zip Code</label>
                    <input type="text" name="zip_code" class="form-control" value="{{ old('zip_code', $guest->zip_code) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Country</label>
                    <input type="text" name="country" class="form-control" value="{{ old('country', $guest->country) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nationality</label>
                    <input type="text" name="nationality" class="form-control" value="{{ old('nationality', $guest->nationality) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control"
                           value="{{ old('date_of_birth', $guest->date_of_birth ? $guest->date_of_birth->format('Y-m-d') : '') }}">
                </div>
            </div>
            <div style="display:flex;gap:1rem;margin-top:1.5rem;padding-top:1rem;border-top:1px solid #f0f2f5;">
                <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="{{ route('guest.profile.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
