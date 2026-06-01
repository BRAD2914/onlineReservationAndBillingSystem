@extends('layouts.app')

@section('title', 'Bookings')
@section('page-title', 'Bookings Management')

@section('content')
<div class="dash-header" style="background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%);">
    <div>
        <h3><i class="fas fa-calendar-check"></i> Bookings Management</h3>
        <p>Manage all hotel bookings</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('bookings.create') }}" class="quick-action-btn" style="background:#fff; color:#2d7a4f;">
            <i class="fas fa-plus"></i> Create Booking
        </a>
    </div>
</div>

{{-- Cancellation requests alert --}}
@if($cancellationCount > 0)
<div style="background:#fff8e1;border:1.5px solid #ffe082;border-radius:10px;padding:12px 18px;margin-bottom:1.25rem;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:10px;">
        <div style="width:36px;height:36px;background:#ffc107;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;flex-shrink:0;">
            <i class="fas fa-ban"></i>
        </div>
        <div>
            <div style="font-size:13px;font-weight:700;color:#856404;">{{ $cancellationCount }} Cancellation Request{{ $cancellationCount != 1 ? 's' : '' }} Pending</div>
            <div style="font-size:12px;color:#a07000;">Guests have requested to cancel their bookings. Please review and take action.</div>
        </div>
    </div>
    <a href="{{ route('bookings.index', ['filter' => 'cancellation_requests']) }}"
       style="background:#ffc107;color:#fff;padding:7px 16px;border-radius:7px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;">
        <i class="fas fa-eye"></i> View Requests
    </a>
</div>
@endif

<div class="card">
    <div class="card-header" style="padding:1.25rem 1.5rem; border-bottom:1px solid #f0f2f5; display:flex; justify-content:space-between; align-items:center;">
        <h6 class="section-title mb-0">
            <i class="fas fa-list"></i>
            @if(request('filter') === 'cancellation_requests')
                Cancellation Requests
                <a href="{{ route('bookings.index') }}" style="font-size:.75rem;font-weight:600;color:#2d7a4f;margin-left:.75rem;"><i class="fas fa-times"></i> Clear filter</a>
            @else
                All Bookings
            @endif
        </h6>
    </div>
    <div class="card-body" style="padding:1.5rem;">
        <!-- Search -->
        <form method="GET" action="{{ route('bookings.index') }}" style="margin-bottom:1.25rem;">
            <div style="display:flex; gap:.5rem;">
                <div style="position:relative; flex:1;">
                    <input type="text" name="search" class="form-control" style="padding-left:2.5rem;"
                           placeholder="Search by booking ID, guest name, email, phone, or room number..."
                           value="{{ request('search') }}" autocomplete="off">
                    <i class="fas fa-search" style="position:absolute; left:.875rem; top:50%; transform:translateY(-50%); color:#8392ab;"></i>
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Search</button>
                @if(request('search'))
                    <a href="{{ route('bookings.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i> Clear</a>
                @endif
            </div>
        </form>

        @if(request('search'))
        <div style="padding:.75rem 1rem; background:#e3f2fd; border-radius:.625rem; border:1px solid #bbdefb; margin-bottom:1rem; font-size:.875rem; color:#344767;">
            <i class="fas fa-info-circle" style="color:#1976D2;"></i>
            Found <strong>{{ $bookings->total() }}</strong> result(s) for "<strong>{{ request('search') }}</strong>"
        </div>
        @endif

        <div style="overflow-x:auto;">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>ID</th><th>Guest Info</th><th>Room</th><th>Check In</th>
                    <th>Check Out</th><th>Status</th><th>Rate</th><th>Bill / Payment</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td><strong style="color:#1e88e5;">#{{ $booking->id }}</strong></td>
                    <td>
                        @if($booking->guest)
                            <strong style="color:#344767; font-size:.875rem;">{{ $booking->guest->full_name }}</strong>
                            <div style="color:#8392ab; font-size:.75rem;"><i class="fas fa-envelope"></i> {{ $booking->guest->email }}</div>
                            @if($booking->guest->phone)
                                <div style="color:#8392ab; font-size:.75rem;"><i class="fas fa-phone"></i> {{ $booking->guest->phone }}</div>
                            @endif
                        @else
                            <span style="color:#8392ab;">{{ $booking->guest_name }}</span>
                        @endif
                    </td>
                    <td><span class="badge-modern badge-confirmed">{{ $booking->room_number }}</span></td>
                    <td style="color:#67748e;">{{ $booking->check_in->format('M d, Y') }}</td>
                    <td style="color:#67748e;">{{ $booking->check_out->format('M d, Y') }}</td>
                    <td>
                        <span class="badge-modern badge-{{ $booking->status }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span>
                        @if($booking->booking_source)
                        <div style="margin-top:.3rem;">
                            @php $sourceColors = ['walk_in'=>'#2d7a4f','ota'=>'#f59e0b','online'=>'#3b82f6']; $sourceIcons = ['walk_in'=>'fa-walking','ota'=>'fa-globe','online'=>'fa-laptop']; @endphp
                            <span style="background:{{ $sourceColors[$booking->booking_source] ?? '#64748b' }}1a;color:{{ $sourceColors[$booking->booking_source] ?? '#64748b' }};border:1px solid {{ $sourceColors[$booking->booking_source] ?? '#64748b' }}40;font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;">
                                <i class="fas {{ $sourceIcons[$booking->booking_source] ?? 'fa-tag' }}"></i>
                                {{ ucfirst(str_replace('_',' ',$booking->booking_source)) }}
                            </span>
                        </div>
                        @endif
                        @if(str_contains($booking->notes ?? '', '[CANCELLATION REQUESTED'))
                        <div style="margin-top:.3rem;">
                            <span style="background:#fff8e1;color:#856404;border:1px solid #ffe082;font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;">
                                <i class="fas fa-ban"></i> Cancel Requested
                            </span>
                        </div>
                        @endif
                    </td>
                    <td><strong style="color:#344767;">&#8369;{{ number_format($booking->room_rate,2) }}</strong></td>
                    <td>
                        @if($booking->bill)
                            @php
                                $b = $booking->bill;
                                $realStatus = (float)$b->paid_amount >= (float)$b->total_amount && $b->total_amount > 0
                                    ? 'paid'
                                    : ((float)$b->paid_amount > 0 ? 'partial' : 'unpaid');
                                $balance = max(0, (float)$b->total_amount - (float)$b->paid_amount);
                            @endphp
                            <div style="font-size:.8rem;">
                                <div><strong style="color:#344767;">Bill #{{ $b->id }}</strong></div>
                                <div style="color:#8392ab;">Total: <strong style="color:#344767;">&#8369;{{ number_format($b->total_amount,2) }}</strong></div>
                                <span class="badge-modern badge-{{ $realStatus }}" style="margin-top:.25rem; display:inline-block;">
                                    {{ ucfirst($realStatus) }}
                                </span>
                                @if($balance > 0)
                                    <div style="color:#e53e3e; font-size:.7rem; margin-top:.2rem;"><i class="fas fa-exclamation-circle"></i> &#8369;{{ number_format($balance,2) }} due</div>
                                @endif
                                @if($b->payment_method)
                                    <div style="color:#8392ab; font-size:.7rem; margin-top:.2rem;"><i class="fas fa-credit-card"></i> {{ $b->payment_method }}</div>
                                @endif
                            </div>
                        @else
                            <span style="color:#8392ab; font-size:.8rem;"><i class="fas fa-exclamation-circle"></i> No bill</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex; gap:.35rem;">
                            @if(auth()->guard('web')->user()?->isSystemAdmin() || auth()->guard('web')->user()?->isAdmin())
                            <a href="{{ route('bookings.edit',$booking) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                            @endif
                            @if(auth()->guard('web')->user()?->role === 'system_admin')
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $booking->id }}, '{{ addslashes($booking->guest_name) }}')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center; padding:3rem; color:#8392ab;">
                        <i class="fas fa-inbox" style="font-size:3rem; opacity:.2; display:block; margin-bottom:1rem;"></i>
                        <p style="font-size:1rem; font-weight:600; margin:0;">No bookings found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        @if($bookings->hasPages())
        <div style="margin-top:1.5rem;">{{ $bookings->links() }}</div>
        @endif
    </div>
</div>

<!-- Delete Booking Modal -->
<div id="deleteModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:16px;padding:32px;max-width:460px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
            <div style="width:44px;height:44px;background:#fee2e2;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-trash" style="color:#dc3545;font-size:18px;"></i>
            </div>
            <div>
                <h5 style="margin:0;color:#344767;font-size:16px;font-weight:700;">Delete Booking</h5>
                <p style="margin:0;color:#8392ab;font-size:13px;" id="deleteModalSubtitle">This action cannot be undone.</p>
            </div>
        </div>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#344767;margin-bottom:8px;">
                    Reason for Deletion <span style="color:#dc3545;">*</span>
                </label>
                <textarea name="delete_reason" id="deleteReason" rows="3"
                    style="width:100%;padding:12px;border:2px solid #e9ecef;border-radius:10px;font-size:14px;font-family:inherit;resize:vertical;transition:border-color .2s;"
                    placeholder="e.g. Duplicate booking, Guest request, Data entry error..."
                    onfocus="this.style.borderColor='#2d7a4f'" onblur="this.style.borderColor='#e9ecef'"
                    required></textarea>
                <span id="deleteReasonError" style="color:#dc3545;font-size:12px;display:none;">Please provide a reason for deletion.</span>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <button type="button" onclick="closeDeleteModal()"
                    style="padding:10px 20px;border:2px solid #e9ecef;background:#fff;border-radius:9px;font-size:14px;font-weight:600;color:#67748e;cursor:pointer;">
                    Cancel
                </button>
                <button type="submit" id="deleteSubmitBtn"
                    style="padding:10px 20px;background:#dc3545;border:none;border-radius:9px;font-size:14px;font-weight:600;color:#fff;cursor:pointer;">
                    <i class="fas fa-trash"></i> Delete Booking
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function confirmDelete(id, guestName) {
    document.getElementById('deleteModalSubtitle').textContent = 'Booking #' + id + ' — ' + guestName;
    document.getElementById('deleteForm').action = '/bookings/' + id;
    document.getElementById('deleteReason').value = '';
    document.getElementById('deleteReasonError').style.display = 'none';
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

document.getElementById('deleteForm').addEventListener('submit', function(e) {
    const reason = document.getElementById('deleteReason').value.trim();
    if (!reason) {
        e.preventDefault();
        document.getElementById('deleteReasonError').style.display = 'block';
        document.getElementById('deleteReason').style.borderColor = '#dc3545';
    }
});

// Close on backdrop click
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});
</script>
@endsection
