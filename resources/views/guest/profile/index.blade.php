@extends('layouts.app')
@section('title', 'My Profile')
@section('page-title', 'My Profile')
@section('content')
@php $guest = auth()->guard('guest')->user(); @endphp

{{-- Hero --}}
<div class="g-hero">
    <div class="g-hero-left">
        <div style="width:60px;height:60px;border-radius:50%;background:rgba(255,255,255,.2);border:3px solid rgba(255,255,255,.4);display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;color:#fff;flex-shrink:0;">
            {{ strtoupper(substr($guest->first_name,0,1)) }}
        </div>
        <div class="g-hero-text">
            <h3>{{ $guest->first_name }} {{ $guest->last_name }}</h3>
            <p>{{ $guest->email }} &middot; Guest Account</p>
        </div>
    </div>
</div>

@if(session('success'))
<div class="g-alert g-alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="g-alert g-alert-danger"><i class="fas fa-times-circle"></i> {{ session('error') }}</div>
@endif

<div class="g-layout">
    <div>
        {{-- Profile form --}}
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;"><i class="fas fa-user-edit"></i></div>
                    Profile Information
                </div>
            </div>
            <div class="g-card-body">
                <form action="{{ route('guest.profile.update') }}" method="POST">
                    @csrf @method('PUT')
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
                        <div class="g-form-group" style="margin-bottom:0;">
                            <label>First Name</label>
                            <input type="text" name="first_name" class="g-form-control @error('first_name') is-invalid @enderror"
                                   value="{{ old('first_name', $guest->first_name) }}" required>
                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="g-form-group" style="margin-bottom:0;">
                            <label>Last Name</label>
                            <input type="text" name="last_name" class="g-form-control @error('last_name') is-invalid @enderror"
                                   value="{{ old('last_name', $guest->last_name) }}" required>
                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="g-form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="g-form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $guest->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="g-form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="g-form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $guest->phone) }}">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="g-form-group">
                        <label>Address</label>
                        <textarea name="address" class="g-form-control" rows="2">{{ old('address', $guest->address) }}</textarea>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.25rem;">
                        <div class="g-form-group" style="margin-bottom:0;">
                            <label>City</label>
                            <input type="text" name="city" class="g-form-control" value="{{ old('city', $guest->city) }}">
                        </div>
                        <div class="g-form-group" style="margin-bottom:0;">
                            <label>Country</label>
                            <input type="text" name="country" class="g-form-control" value="{{ old('country', $guest->country) }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                </form>
            </div>
        </div>

        {{-- Password form --}}
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#344767,#1a2332);color:#fff;"><i class="fas fa-lock"></i></div>
                    Change Password
                </div>
            </div>
            <div class="g-card-body">
                <form action="{{ route('guest.profile.password') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="g-form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="g-form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="g-form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" class="g-form-control" required>
                        <div style="font-size:.75rem;color:#8392ab;margin-top:.35rem;">Minimum 6 characters</div>
                    </div>
                    <div class="g-form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" class="g-form-control" required>
                    </div>
                    <button type="submit" class="btn btn-secondary"><i class="fas fa-key"></i> Update Password</button>
                </form>
            </div>
        </div>
    </div>

    {{-- RIGHT --}}
    <div>
        {{-- Account info --}}
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;"><i class="fas fa-id-card"></i></div>
                    Account Info
                </div>
            </div>
            <div class="g-card-body">
                <div style="display:flex;flex-direction:column;gap:1rem;">
                    <div>
                        <div style="font-size:.7rem;color:#8392ab;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;">Account Type</div>
                        <span class="g-badge" style="background:#dbeafe;color:#1e40af;"><i class="fas fa-user"></i> Guest Account</span>
                    </div>
                    <div>
                        <div style="font-size:.7rem;color:#8392ab;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;">Member Since</div>
                        <div style="font-weight:600;color:#344767;">{{ $guest->created_at->format('F d, Y') }}</div>
                    </div>
                    <div>
                        <div style="font-size:.7rem;color:#8392ab;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;">Last Updated</div>
                        <div style="font-weight:600;color:#344767;">{{ $guest->updated_at->format('M d, Y h:i A') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick links --}}
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#fb8c00,#f57c00);color:#fff;"><i class="fas fa-link"></i></div>
                    Quick Links
                </div>
            </div>
            <div class="g-card-body">
                <div class="g-actions">
                    <a href="{{ route('dashboard') }}" class="g-action-link g-action-primary">
                        <div class="g-action-link-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-home"></i></div>
                        Dashboard
                    </a>
                    <a href="{{ route('guest.bills.index') }}" class="g-action-link g-action-info">
                        <div class="g-action-link-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-file-invoice-dollar"></i></div>
                        My Bills
                    </a>
                    <a href="{{ route('guest.service-requests.index') }}" class="g-action-link g-action-secondary">
                        <div class="g-action-link-icon" style="background:#e9ecef;"><i class="fas fa-concierge-bell"></i></div>
                        Service Requests
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
