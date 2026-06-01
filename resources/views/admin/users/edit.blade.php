@extends('layouts.app')
@section('title', 'Edit User')
@section('page-title', 'Edit User')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-user-edit"></i> Edit User</h3>
        <p>Update user information and permissions</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('admin.users.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

{{-- User info strip --}}
<div style="background:#f8f9fa;border-left:4px solid #2d7a4f;border-radius:.5rem;padding:1.25rem 1.5rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:1rem;">
    <div style="width:52px;height:52px;background:#2d7a4f;border-radius:.625rem;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.4rem;font-weight:700;flex-shrink:0;">
        {{ strtoupper(substr($user->name,0,1)) }}
    </div>
    <div>
        <div style="font-weight:700;color:#344767;font-size:1rem;">{{ $user->name }}</div>
        <div style="color:#67748e;font-size:.875rem;"><i class="fas fa-envelope"></i> {{ $user->email }}
            @if($user->phone) &nbsp;<i class="fas fa-phone"></i> {{ $user->phone }}@endif
        </div>
        <div style="color:#67748e;font-size:.8rem;"><i class="fas fa-calendar"></i> Joined {{ $user->created_at->format('M d, Y') }}</div>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:2rem;">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" id="editForm">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Phone Number</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $user->phone) }}" placeholder="+63 XXX XXX XXXX">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                        @foreach($roles as $value => $label)
                            <option value="{{ $value }}" {{ old('role', $user->role) == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            @if($user->id !== auth()->id())
            <div style="margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid #f0f2f5;">
                <button type="button" id="pwdToggle" onclick="togglePwd()" class="quick-action-btn" style="background:#e8a020;color:#fff;">
                    <i class="fas fa-key"></i> Change Password
                </button>
                <div id="pwdSection" style="display:none;margin-top:1.25rem;background:#fff8e1;border:2px solid #e8a020;border-radius:.75rem;padding:1.5rem;">
                    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.25rem;">
                        <div style="width:40px;height:40px;background:#e8a020;border-radius:.5rem;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;"><i class="fas fa-exclamation-triangle"></i></div>
                        <div>
                            <div style="font-weight:700;color:#856404;">Reset Password for {{ $user->name }}</div>
                            <div style="font-size:.8rem;color:#856404;">Leave blank to keep current password</div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">New Password</label>
                            <input type="password" name="new_password" id="newPwd" class="form-control" placeholder="Minimum 8 characters" oninput="checkPwdStrength()">
                            <div style="height:6px;background:#e9ecef;border-radius:3px;margin-top:.5rem;overflow:hidden;">
                                <div id="pwdBar" style="height:100%;width:0;border-radius:3px;transition:all .3s;"></div>
                            </div>
                            <small id="pwdText" style="font-size:.75rem;color:#67748e;"></small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation" id="newPwdConf" class="form-control" placeholder="Re-enter password" oninput="checkPwdMatch()">
                            <small id="matchText" style="font-size:.75rem;"></small>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div style="display:flex;gap:1rem;justify-content:flex-end;padding-top:1.5rem;margin-top:1rem;border-top:1px solid #f0f2f5;">
                <a href="{{ route('admin.users.index') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                    <i class="fas fa-save"></i> Update User
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function togglePwd() {
    const s = document.getElementById('pwdSection');
    const b = document.getElementById('pwdToggle');
    const show = s.style.display === 'none';
    s.style.display = show ? 'block' : 'none';
    b.innerHTML = show ? '<i class="fas fa-times"></i> Cancel Password Change' : '<i class="fas fa-key"></i> Change Password';
    b.style.background = show ? '#c0392b' : '#e8a020';
    if (!show) { document.getElementById('newPwd').value=''; document.getElementById('newPwdConf').value=''; }
}
function checkPwdStrength() {
    const p = document.getElementById('newPwd').value;
    const bar = document.getElementById('pwdBar');
    const txt = document.getElementById('pwdText');
    if (!p) { bar.style.width='0'; txt.textContent=''; return; }
    let s = 0;
    if (p.length >= 8) s++;
    if (/[a-z]/.test(p) && /[A-Z]/.test(p)) s++;
    if (/[0-9]/.test(p)) s++;
    if (/[^a-zA-Z0-9]/.test(p)) s++;
    const levels = [['#c0392b','33%','Weak'],['#e8a020','66%','Medium'],['#2d7a4f','100%','Strong']];
    const [color,width,label] = s <= 2 ? levels[0] : s <= 3 ? levels[1] : levels[2];
    bar.style.background = color; bar.style.width = width;
    txt.textContent = label; txt.style.color = color;
    checkPwdMatch();
}
function checkPwdMatch() {
    const p = document.getElementById('newPwd').value;
    const c = document.getElementById('newPwdConf').value;
    const t = document.getElementById('matchText');
    if (!c) { t.textContent=''; return; }
    t.textContent = p === c ? '✓ Passwords match' : '✗ Passwords do not match';
    t.style.color = p === c ? '#2d7a4f' : '#c0392b';
}
document.getElementById('editForm').addEventListener('submit', function(e) {
    const p = document.getElementById('newPwd')?.value;
    const c = document.getElementById('newPwdConf')?.value;
    if (p && p.length < 8) { e.preventDefault(); alert('Password must be at least 8 characters.'); return; }
    if (p && p !== c) { e.preventDefault(); alert('Passwords do not match.'); }
});
</script>
@endsection
