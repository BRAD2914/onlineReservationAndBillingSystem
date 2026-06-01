@extends('layouts.app')
@section('title', 'Guest User Accounts')
@section('page-title', 'Guest User Management')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-user-lock"></i> Guest User Accounts</h3>
        <p>Manage guest login credentials and access</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('guests.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-arrow-left"></i> Back to Guests
        </a>
    </div>
</div>

<div class="card">
    <div class="filter-bar">
        <form method="GET" action="{{ route('guests.users') }}" style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;">
            <input type="text" name="search" class="search-input" placeholder="Search by name, email, or phone..."
                   value="{{ request('search') }}" autocomplete="off">
            <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                <i class="fas fa-search"></i> Search
            </button>
            @if(request('search'))
            <a href="{{ route('guests.users') }}" class="quick-action-btn" style="background:#6c757d;color:#fff;">
                <i class="fas fa-times"></i> Clear
            </a>
            @endif
        </form>
        @if(request('search'))
        <div style="margin-top:.75rem;font-size:.875rem;color:#67748e;">
            Found <strong>{{ $guestUsers->total() }}</strong> result(s) for "<strong>{{ request('search') }}</strong>"
        </div>
        @endif
    </div>
    <div class="card-body p-0">
        <div style="overflow-x:auto;">
            <table class="table-modern" style="width:100%;">
                <thead><tr>
                    <th>Name</th><th>Email</th><th>Phone</th><th>Created</th><th>Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($guestUsers as $user)
                    <tr>
                        <td><strong style="color:#344767;">{{ $user->name }}</strong></td>
                        <td style="color:#344767;">{{ $user->email }}</td>
                        <td style="color:#67748e;">{{ $user->phone ?? '—' }}</td>
                        <td>
                            <div style="font-weight:600;color:#344767;">{{ $user->created_at->format('M d, Y') }}</div>
                            <div style="font-size:.75rem;color:#67748e;">{{ $user->created_at->format('H:i') }}</div>
                        </td>
                        <td>
                            <div style="display:flex;gap:.5rem;">
                                <button type="button" class="quick-action-btn" style="background:#e8a020;color:#fff;padding:.4rem .9rem;font-size:.8rem;"
                                        onclick="openEditModal({{ $user->id }})">
                                    <i class="fas fa-key"></i> Update
                                </button>
                                @if(in_array(auth()->user()->role,['system_admin','admin']))
                                <form action="{{ route('guests.delete-user', $user) }}" method="POST" style="display:inline;"
                                      onsubmit="return confirm('Delete this user account? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="quick-action-btn" style="background:#c0392b;color:#fff;padding:.4rem .9rem;font-size:.8rem;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;padding:3rem;color:#67748e;">
                        <i class="fas fa-user-lock" style="font-size:3rem;opacity:.2;display:block;margin-bottom:1rem;"></i>
                        <p style="margin:0;font-weight:600;">No guest user accounts found</p>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($guestUsers->hasPages())
        <div style="padding:1.25rem;">{{ $guestUsers->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>

{{-- Edit Modal --}}
<div id="editModal" class="modal-overlay">
    <div class="modal-box" style="max-width:480px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
            <h3><i class="fas fa-key"></i> Update Credentials</h3>
            <button onclick="closeModal('editModal')" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button>
        </div>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" id="editEmail" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Phone</label>
                    <input type="text" name="phone" id="editPhone" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">New Password</label>
                    <input type="text" name="password" class="form-control" placeholder="Leave blank to keep current" minlength="6">
                    <small class="text-muted">Minimum 6 characters. Leave blank to keep current password.</small>
                </div>
                <div class="col-12" style="background:#e8f5e9;border-left:4px solid #2d7a4f;padding:.75rem;border-radius:.5rem;font-size:.8rem;">
                    <i class="fas fa-info-circle" style="color:#2d7a4f;"></i> If you change the password, inform the guest of their new credentials.
                </div>
            </div>
            <div style="display:flex;gap:1rem;margin-top:1.5rem;">
                <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;flex:1;">
                    <i class="fas fa-save"></i> Update Credentials
                </button>
                <button type="button" onclick="closeModal('editModal')" class="quick-action-btn" style="background:#6c757d;color:#fff;">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const guestUsers = @json($guestUsers->items());
function openEditModal(id) {
    const u = guestUsers.find(x => x.id === id); if (!u) return;
    document.getElementById('editForm').action = `/guest-users/${id}/credentials`;
    document.getElementById('editName').value = u.name;
    document.getElementById('editEmail').value = u.email;
    document.getElementById('editPhone').value = u.phone || '';
    openModal('editModal');
}
</script>
@endsection
