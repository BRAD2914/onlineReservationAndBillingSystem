@extends('layouts.app')

@section('title', 'Amenities & Service Requests')
@section('page-title', 'Amenities & Service Requests')

@section('content')

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f 0%,#1e5a37 100%);">
    <div>
        <h3><i class="fas fa-concierge-bell"></i> Amenities &amp; Service Requests</h3>
        <p>Manage and track guest amenity and service requests</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('service-requests.create') }}" class="quick-action-btn" style="background:#fff;color:#2d7a4f;">
            <i class="fas fa-plus"></i> New Request
        </a>
    </div>
</div>

{{-- Revenue Stats --}}
@php
    // Auto-detect current shift
    $hour = (int) now()->format('G');
    if ($hour >= 8 && $hour < 16) {
        $shiftLabel = 'Morning Shift (8:00 AM – 4:00 PM)';
        $shiftStart = now()->setTime(8, 0);
        $shiftEnd   = now()->setTime(16, 0);
        $shiftColor = '#f59e0b';
    } elseif ($hour >= 16 && $hour < 24) {
        $shiftLabel = 'Evening Shift (4:00 PM – 12:00 MN)';
        $shiftStart = now()->setTime(16, 0);
        $shiftEnd   = now()->setTime(23, 59, 59);
        $shiftColor = '#3b82f6';
    } else {
        $shiftLabel = 'Night Shift (12:00 MN – 8:00 AM)';
        $shiftStart = now()->startOfDay();
        $shiftEnd   = now()->setTime(8, 0);
        $shiftColor = '#8b5cf6';
    }

    $shiftRequests = $serviceRequests->filter(function($r) use ($shiftStart, $shiftEnd) {
        return $r->created_at->between($shiftStart, $shiftEnd);
    });

    $amenityTypes = ['amenity', 'amenities', 'extras'];
    $amenityRevenue = $shiftRequests->whereIn('status', ['approved','completed'])
        ->filter(fn($r) => in_array($r->service_type, $amenityTypes))
        ->sum('amount');
    $serviceRevenue = $shiftRequests->whereIn('status', ['approved','completed'])
        ->filter(fn($r) => !in_array($r->service_type, $amenityTypes))
        ->sum('amount');
    $statusCounts = [
        'pending'   => $shiftRequests->where('status','pending')->count(),
        'approved'  => $shiftRequests->where('status','approved')->count(),
        'completed' => $shiftRequests->where('status','completed')->count(),
        'rejected'  => $shiftRequests->where('status','rejected')->count(),
    ];
@endphp

{{-- Shift indicator --}}
<div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem;padding:.75rem 1.25rem;background:#fff;border-radius:.75rem;border-left:4px solid {{ $shiftColor }};box-shadow:0 1px 4px rgba(0,0,0,.06);">
    <i class="fas fa-clock" style="color:{{ $shiftColor }};font-size:1.1rem;"></i>
    <div>
        <span style="font-weight:700;color:#1e293b;font-size:.9rem;">{{ $shiftLabel }}</span>
        <span style="font-size:.78rem;color:#64748b;margin-left:.75rem;">Stats reset each shift automatically</span>
    </div>
    <span style="margin-left:auto;font-size:.78rem;color:#94a3b8;">{{ now()->format('M d, Y · h:i A') }}</span>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.5rem;">
    <div class="stat-card" style="background:linear-gradient(135deg,#1a5c38,#0d3d22);color:#fff;border:none;box-shadow:0 4px 20px rgba(26,92,56,.35);padding:1.5rem;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(255,255,255,.7);margin-bottom:.4rem;">Amenity Revenue</div>
                <div style="font-size:1.75rem;font-weight:800;color:#fff;line-height:1;">&#8369;{{ number_format($amenityRevenue, 2) }}</div>
                <div style="margin-top:.5rem;font-size:.78rem;color:rgba(255,255,255,.65);">This shift · approved &amp; completed</div>
            </div>
            <div style="width:48px;height:48px;background:rgba(255,255,255,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-star" style="font-size:1.3rem;color:#fff;"></i>
            </div>
        </div>
        <div style="margin-top:1rem;padding-top:.75rem;border-top:1px solid rgba(255,255,255,.15);font-size:.75rem;color:rgba(255,255,255,.7);">
            <span style="font-weight:700;color:#fff;">{{ $shiftRequests->filter(fn($r)=>in_array($r->service_type,['amenity','extras']))->count() }}</span> requests this shift
        </div>
    </div>
    <div class="stat-card" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;border:none;box-shadow:0 4px 20px rgba(45,122,79,.35);padding:1.5rem;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(255,255,255,.7);margin-bottom:.4rem;">Service Revenue</div>
                <div style="font-size:1.75rem;font-weight:800;color:#fff;line-height:1;">&#8369;{{ number_format($serviceRevenue, 2) }}</div>
                <div style="margin-top:.5rem;font-size:.78rem;color:rgba(255,255,255,.65);">This shift · approved &amp; completed</div>
            </div>
            <div style="width:48px;height:48px;background:rgba(255,255,255,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-concierge-bell" style="font-size:1.3rem;color:#fff;"></i>
            </div>
        </div>
        <div style="margin-top:1rem;padding-top:.75rem;border-top:1px solid rgba(255,255,255,.15);font-size:.75rem;color:rgba(255,255,255,.7);">
            <span style="font-weight:700;color:#fff;">{{ $shiftRequests->filter(fn($r)=>!in_array($r->service_type,['amenity','extras']))->count() }}</span> requests this shift
        </div>
    </div>
</div>

{{-- Status counts row — Completed & Rejected only --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.5rem;">
    @foreach([
        ['completed', 'Completed', 'fa-check-double', 'linear-gradient(135deg,#2d7a4f,#1e5a37)', 'rgba(45,122,79,.3)'],
        ['rejected',  'Rejected',  'fa-times-circle', 'linear-gradient(135deg,#ef4444,#dc2626)', 'rgba(239,68,68,.3)'],
    ] as [$st, $label, $icon, $bg, $shadow])
    <div class="stat-card gradient" style="background:{{ $bg }};color:#fff;border:none;box-shadow:0 4px 20px {{ $shadow }};">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div class="stat-label" style="color:rgba(255,255,255,.85);">{{ $label }}</div>
                <div class="stat-value lg" style="color:#fff;">{{ $statusCounts[$st] }}</div>
            </div>
            <div class="stat-icon" style="background:rgba(255,255,255,.2);margin:0;color:#fff;"><i class="fas {{ $icon }}"></i></div>
        </div>
    </div>
    @endforeach
</div>

{{-- Requests List --}}
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
        <h6 class="section-title mb-0"><i class="fas fa-list"></i> Service Requests
            <span style="background:#e2e8f0;color:#64748b;font-size:.7rem;font-weight:700;padding:2px 10px;border-radius:20px;margin-left:.5rem;">
                {{ $serviceRequests->count() }} total
            </span>
        </h6>
    </div>

    @if($serviceRequests->count() > 0)
    <div class="card-body" style="padding:1.5rem;">
        @foreach($groupedRequests as $groupKey => $dateRequests)
        @php
            list($date, $bookingId) = explode('|', $groupKey);
            $booking = $dateRequests->first()->booking;
            $guest   = $booking?->guest;
            $statusCounts = $dateRequests->groupBy('status')->map->count();
            $groupTotal = $dateRequests->sum('amount');
        @endphp

        <div style="margin-bottom:1.25rem;border:1.5px solid #e2e8f0;border-radius:12px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.04);">
            {{-- Group header --}}
            <div onclick="toggleGroup('grp-{{ $loop->index }}')"
                 style="background:linear-gradient(135deg,#f8fafc,#f1f5f9);padding:1rem 1.25rem;cursor:pointer;display:flex;justify-content:space-between;align-items:center;border-bottom:1.5px solid #e2e8f0;">
                <div style="display:flex;align-items:center;gap:.875rem;">
                    <div style="width:40px;height:40px;background:linear-gradient(135deg,#2d7a4f,#1e5a37);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;color:#1e293b;font-size:.9rem;">{{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</div>
                        <div style="font-size:.75rem;color:#64748b;margin-top:2px;">
                            @if($guest)<i class="fas fa-user" style="color:#2d7a4f;"></i> {{ $guest->full_name }} &nbsp;&middot;&nbsp;@endif
                            @if($booking)<i class="fas fa-bed" style="color:#2d7a4f;"></i> Booking #{{ $booking->id }}
                                @if($booking->room_number) &ndash; Room {{ $booking->room_number }}@endif
                                ({{ $booking->check_in->format('M d') }} &ndash; {{ $booking->check_out->format('M d') }}) &nbsp;&middot;&nbsp;
                            @endif
                            {{ $dateRequests->count() }} {{ Str::plural('request',$dateRequests->count()) }}
                            &nbsp;&middot;&nbsp; <strong style="color:#2d7a4f;">&#8369;{{ number_format($groupTotal,2) }}</strong>
                        </div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <div style="display:flex;gap:.3rem;flex-wrap:wrap;">
                        @if($statusCounts->get('pending',0)>0)
                            <span style="background:#fff8e1;color:#856404;border:1px solid #ffe082;font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:20px;">
                                {{ $statusCounts->get('pending') }} Pending
                            </span>
                        @endif
                        @if($statusCounts->get('approved',0)>0)
                            <span style="background:#e8f5e9;color:#1a5c38;border:1px solid #c8e6c9;font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:20px;">
                                {{ $statusCounts->get('approved') }} Approved
                            </span>
                        @endif
                        @if($statusCounts->get('completed',0)>0)
                            <span style="background:#e3f2fd;color:#1565c0;border:1px solid #bbdefb;font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:20px;">
                                {{ $statusCounts->get('completed') }} Done
                            </span>
                        @endif
                        @if($statusCounts->get('rejected',0)>0)
                            <span style="background:#fce4ec;color:#c62828;border:1px solid #f48fb1;font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:20px;">
                                {{ $statusCounts->get('rejected') }} Rejected
                            </span>
                        @endif
                    </div>
                    <i class="fas fa-chevron-down" id="icon-grp-{{ $loop->index }}"
                       style="color:#94a3b8;transition:transform .25s;{{ $loop->first ? 'transform:rotate(180deg)' : '' }}"></i>
                </div>
            </div>

            {{-- Requests table --}}
            <div id="grp-{{ $loop->index }}" style="display:{{ $loop->first ? 'block' : 'none' }};overflow-x:auto;">
                <table class="table-modern" style="margin:0;">
                    <thead>
                        <tr>
                            <th style="width:60px;">ID</th>
                            <th>Service</th>
                            <th>Details</th>
                            <th style="text-align:right;">Amount</th>
                            <th style="text-align:center;">Status</th>
                            <th>Time</th>
                            <th style="text-align:center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dateRequests as $req)
                        <tr>
                            <td><span style="font-family:monospace;font-weight:700;color:#3b82f6;font-size:.8rem;">#{{ $req->id }}</span></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:.625rem;">
                                    <div style="width:32px;height:32px;background:linear-gradient(135deg,#2d7a4f,#1e5a37);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;font-size:.75rem;">
                                        <i class="fas {{ $req->service?->icon ?? 'fa-concierge-bell' }}"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:700;color:#1e293b;font-size:.85rem;">{{ $req->service?->name ?? ucwords(str_replace('_',' ',$req->service_type)) }}</div>
                                        <div style="font-size:.7rem;color:#94a3b8;">{{ ucwords(str_replace('_',' ',$req->service_type)) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="max-width:260px;">
                                <div style="color:#64748b;font-size:.8rem;line-height:1.5;">{{ Str::limit($req->description,80) }}</div>
                                @if($req->staff_notes)
                                <div style="margin-top:.35rem;padding:.3rem .6rem;background:#eff6ff;border-left:3px solid #3b82f6;border-radius:4px;">
                                    <div style="font-size:.7rem;color:#1d4ed8;font-weight:600;"><i class="fas fa-comment-alt"></i> {{ Str::limit($req->staff_notes,60) }}</div>
                                </div>
                                @endif
                            </td>
                            <td style="text-align:right;font-weight:700;color:#2d7a4f;font-size:.875rem;">&#8369;{{ number_format($req->amount,2) }}</td>
                            <td style="text-align:center;">
                                @php $sc=['pending'=>['#fff8e1','#856404'],'approved'=>['#e8f5e9','#1a5c38'],'completed'=>['#e3f2fd','#1565c0'],'rejected'=>['#fce4ec','#c62828']]; $c=$sc[$req->status]??['#f1f5f9','#64748b']; @endphp
                                <span style="background:{{ $c[0] }};color:{{ $c[1] }};font-size:.7rem;font-weight:700;padding:3px 10px;border-radius:20px;text-transform:uppercase;letter-spacing:.4px;">
                                    {{ ucfirst($req->status) }}
                                </span>
                            </td>
                            <td style="color:#64748b;font-size:.8rem;white-space:nowrap;">{{ $req->created_at->format('g:i A') }}</td>
                            <td style="text-align:center;">
                                <div style="display:flex;gap:.3rem;justify-content:center;flex-wrap:wrap;">
                                    @if($req->status === 'pending')
                                        <form action="{{ route('service-requests.update-status',$req) }}" method="POST" style="display:inline;">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="approved">
                                            <input type="hidden" name="silent" value="1">
                                            <button type="submit" class="btn btn-success btn-sm" title="Approve"><i class="fas fa-check"></i></button>
                                        </form>
                                        <form action="{{ route('service-requests.update-status',$req) }}" method="POST" style="display:inline;">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="rejected">
                                            <input type="hidden" name="silent" value="1">
                                            <button type="submit" class="btn btn-danger btn-sm" title="Reject"><i class="fas fa-times"></i></button>
                                        </form>
                                    @elseif($req->status === 'approved')
                                        <form action="{{ route('service-requests.update-status',$req) }}" method="POST" style="display:inline;">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="completed">
                                            <input type="hidden" name="silent" value="1">
                                            <button type="submit" class="btn btn-primary btn-sm" title="Mark Complete"><i class="fas fa-check-double"></i></button>
                                        </form>
                                    @endif
                                    <a href="{{ route('service-requests.show',$req) }}" class="btn btn-info btn-sm" title="View"><i class="fas fa-eye"></i></a>
                                    @if(auth()->guard('web')->user()?->isSystemAdmin())
                                    <form action="{{ route('service-requests.destroy',$req) }}" method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this request?')" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endforeach

        @if($paginatedGroups->hasPages())
        <div style="margin-top:1.5rem;display:flex;justify-content:center;">{{ $paginatedGroups->links() }}</div>
        @endif
    </div>
    @else
    <div style="text-align:center;padding:4rem 2rem;color:#94a3b8;">
        <i class="fas fa-concierge-bell" style="font-size:3rem;opacity:.15;display:block;margin-bottom:1rem;"></i>
        <div style="font-size:1rem;font-weight:600;color:#64748b;margin-bottom:.5rem;">No service requests found</div>
        <div style="font-size:.875rem;">Requests will appear here once guests or staff create them.</div>
    </div>
    @endif
</div>

<script>
function toggleGroup(id) {
    const el   = document.getElementById(id);
    const icon = document.getElementById('icon-' + id);
    const open = el.style.display !== 'none';
    el.style.display    = open ? 'none' : 'block';
    icon.style.transform = open ? 'rotate(0deg)' : 'rotate(180deg)';
}
</script>
@endsection
