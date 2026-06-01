@extends('layouts.app')
@section('title', 'User Management')
@section('page-title', 'User Management')
@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-users-cog"></i> User Management</h3>
        <p>Manage system users and their access levels</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('admin.users.create') }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#2d7a4f;">
            <i class="fas fa-plus"></i> Add User
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
        <h6 class="section-title" style="margin:0;"><i class="fas fa-list"></i> System Users</h6>
        <span style="color:#67748e;font-size:.875rem;">{{ $users->total() }} total users</span>
    </div>
    <div class="card-body p-0">
        <div style="overflow-x:auto;">
            <table class="table-modern" style="width:100%;">
                <thead><tr>
                    <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($users as $user)
                    @php
                    $roleColors = ['system_admin'=>['#fee2e2','#991b1b'],'admin'=>['#d1fae5','#065f46'],'front_desk'=>['#dbeafe','#1e40af'],'guest'=>['#f1f5f9','#475569']];
                    $roleNames  = ['system_admin'=>'System Admin','admin'=>'Administrator','front_desk'=>'Front Desk','guest'=>'Guest'];
                    [$rbg,$rtxt] = $roleColors[$user->role] ?? ['#f1f5f9','#64748b'];
                    @endphp
                    <tr>
                        <td><strong style="color:#2d7a4f;">#{{ $user->id }}</strong></td>
                        <td>
                            <div style="font-weight:600;color:#344767;">{{ $user->name }}</div>
                            @if($user->phone)<div style="font-size:.75rem;color:#67748e;">{{ $user->phone }}</div>@endif
                        </td>
                        <td style="color:#344767;">{{ $user->email }}</td>
                        <td>
                            <span class="badge-modern" style="background:{{ $rbg }};color:{{ $rtxt }};">
                                {{ $roleNames[$user->role] ?? ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>
                            <div style="font-weight:600;color:#344767;">{{ $user->created_at->format('M d, Y') }}</div>
                            <div style="font-size:.75rem;color:#67748e;">{{ $user->created_at->format('H:i') }}</div>
                        </td>
                        <td>
                            <div style="display:flex;gap:.5rem;">
                                <a href="{{ route('admin.users.edit', $user) }}" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;padding:.4rem .9rem;font-size:.8rem;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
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
                    <tr><td colspan="6" style="text-align:center;padding:3rem;color:#67748e;">
                        <i class="fas fa-users" style="font-size:3rem;opacity:.2;display:block;margin-bottom:1rem;"></i>
                        <p style="margin:0;font-weight:600;">No users found</p>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div style="padding:1.25rem;">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
