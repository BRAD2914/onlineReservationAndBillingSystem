@extends('layouts.app')
@section('title', 'Create User')
@section('page-title', 'Create User')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-user-plus"></i> Create New User</h3>
        <p>Add a new staff member to the system</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('admin.users.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:2rem;">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required placeholder="Enter full name">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required placeholder="user@example.com">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Phone Number</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone') }}" placeholder="+63 XXX XXX XXXX">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                        <option value="">Select a role</option>
                        @foreach($roles as $value => $label)
                            <option value="{{ $value }}" {{ old('role') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                           required placeholder="Minimum 8 characters">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" required placeholder="Re-enter password">
                </div>
            </div>

            <div style="background:#e8f5e9;border-left:4px solid #2d7a4f;padding:1rem;border-radius:.5rem;margin:1.5rem 0;font-size:.875rem;">
                <strong><i class="fas fa-info-circle" style="color:#2d7a4f;"></i> Role Permissions:</strong>
                <ul style="margin:.5rem 0 0;padding-left:1.25rem;">
                    <li><strong>System Administrator:</strong> Full system access including user management</li>
                    <li><strong>Administrator:</strong> Manage bookings, rooms, guests, bills, and reports</li>
                    <li><strong>Front Desk Staff:</strong> Handle bookings, check-ins, check-outs, and guest services</li>
                </ul>
            </div>

            <div style="display:flex;gap:1rem;justify-content:flex-end;padding-top:1rem;border-top:1px solid #f0f2f5;">
                <a href="{{ route('admin.users.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                    <i class="fas fa-save"></i> Create User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
