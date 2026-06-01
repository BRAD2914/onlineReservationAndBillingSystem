@extends('layouts.app')

@section('title', 'Guest Masterlist')
@section('page-title', 'Guest Management')

@section('content')
<div class="dash-header" style="background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%);">
    <div>
        <h3><i class="fas fa-users"></i> Guest Management</h3>
        <p>Manage all guest profiles and information</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('guests.create') }}" class="quick-action-btn" style="background:#fff; color:#2d7a4f;">
            <i class="fas fa-user-plus"></i> Add Guest
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5;">
        <h6 class="section-title mb-0"><i class="fas fa-list"></i> All Guests</h6>
    </div>
    <div class="card-body" style="padding:1.5rem;">
        <form method="GET" action="{{ route('guests.index') }}" style="margin-bottom:1.25rem;">
            <div style="display:flex; gap:.5rem;">
                <div style="position:relative; flex:1;">
                    <input type="text" name="search" class="form-control" style="padding-left:2.5rem;"
                           placeholder="Search by name, email, phone, or ID number..."
                           value="{{ request('search') }}" autocomplete="off">
                    <i class="fas fa-search" style="position:absolute; left:.875rem; top:50%; transform:translateY(-50%); color:#8392ab;"></i>
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Search</button>
                @if(request('search'))
                    <a href="{{ route('guests.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i> Clear</a>
                @endif
            </div>
        </form>

        @if(request('search'))
        <div style="padding:.75rem 1rem; background:#e3f2fd; border-radius:.625rem; border:1px solid #bbdefb; margin-bottom:1rem; font-size:.875rem; color:#344767;">
            <i class="fas fa-info-circle" style="color:#1976D2;"></i>
            Found <strong>{{ $guests->total() }}</strong> result(s) for "<strong>{{ request('search') }}</strong>"
        </div>
        @endif

        <div style="overflow-x:auto;">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Guest Name</th><th>Email</th><th>Phone</th>
                    <th>Type</th><th>Location</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guests as $guest)
                <tr>
                    <td><strong style="color:#344767;">{{ $guest->full_name }}</strong></td>
                    <td style="color:#8392ab;"><i class="fas fa-envelope" style="font-size:.75rem;"></i> {{ $guest->email }}</td>
                    <td style="color:#8392ab;"><i class="fas fa-phone" style="font-size:.75rem;"></i> {{ $guest->phone }}</td>
                    <td>
                        @if($guest->guest_type == 'vip')
                            <span class="badge-modern badge-cancelled">VIP</span>
                        @elseif($guest->guest_type == 'corporate')
                            <span class="badge-modern badge-confirmed">Corporate</span>
                        @else
                            <span class="badge-modern" style="background:#e9ecef; color:#67748e;">Regular</span>
                        @endif
                    </td>
                    <td style="color:#8392ab;">
                        @if($guest->city || $guest->country)
                            <i class="fas fa-map-marker-alt" style="font-size:.75rem;"></i>
                            {{ $guest->city }}{{ $guest->city && $guest->country ? ', ' : '' }}{{ $guest->country }}
                        @else -
                        @endif
                    </td>
                    <td>
                        <div style="display:flex; gap:.35rem;">
                            <a href="{{ route('guests.show',$guest) }}" class="btn btn-info btn-sm" title="View Profile"><i class="fas fa-user"></i></a>
                            <a href="{{ route('guests.folio',$guest) }}" class="btn btn-success btn-sm" title="Folio"><i class="fas fa-file-alt"></i></a>
                            <a href="{{ route('guests.edit',$guest) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                            @if(auth()->user()->role === 'admin')
                            <form action="{{ route('guests.destroy',$guest) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this guest? This cannot be undone.')" title="Delete"><i class="fas fa-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:3rem; color:#8392ab;">
                        <i class="fas fa-users" style="font-size:3rem; opacity:.2; display:block; margin-bottom:1rem;"></i>
                        <p style="font-size:1rem; font-weight:600; margin:0;">No guests found</p>
                        <p style="font-size:.875rem; margin:.5rem 0 0;">Add your first guest to get started!</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        <div style="margin-top:1.5rem;">{{ $guests->links() }}</div>
    </div>
</div>
@endsection
