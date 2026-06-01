@extends('layouts.app')

@section('title', 'Bills Management')
@section('page-title', 'Bills Management')

@section('content')
<div class="dash-header" style="background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%);">
    <div>
        <h3><i class="fas fa-file-invoice-dollar"></i> Bills Management</h3>
        <p>Manage billing, payments, and financial records</p>
    </div>
    <div class="dash-header-actions">
        @if(auth()->guard('web')->user()?->hasFullAccess())
        <a href="{{ route('bills.create') }}" class="quick-action-btn" style="background:#fff; color:#2d7a4f;">
            <i class="fas fa-plus"></i> Create New Bill
        </a>
        @endif
    </div>
</div>

<!-- Stats -->
<div class="stat-grid stat-grid-4">
    @php
        $stats = [
            ['label'=>'Total Bills',   'value'=>$totalCount,   'icon'=>'fa-file-invoice',    'grad'=>'#2d7a4f,#1a5c38'],
            ['label'=>'Unpaid',        'value'=>$unpaidCount,  'icon'=>'fa-exclamation-circle','grad'=>'#e53935,#d32f2f'],
            ['label'=>'Partial',       'value'=>$partialCount, 'icon'=>'fa-clock','grad'=>'#fb8c00,#f57c00'],
            ['label'=>'Paid',          'value'=>$paidCount,    'icon'=>'fa-check-circle',     'grad'=>'#43a047,#2e7d32'],
        ];
    @endphp
    @foreach($stats as $s)
    <div class="stat-card gradient" style="background:linear-gradient(195deg,{{ $s['grad'] }});">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
            <div>
                <div class="stat-label" style="color:rgba(255,255,255,.85);">{{ $s['label'] }}</div>
                <div class="stat-value" style="color:#fff;">{{ $s['value'] }}</div>
            </div>
            <div style="background:rgba(255,255,255,.2); padding:.875rem; border-radius:.75rem;">
                <i class="fas {{ $s['icon'] }}" style="font-size:1.4rem; color:#fff;"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
    <!-- Status Tabs -->
    <div style="display:flex; gap:.25rem; padding:1.25rem 1.5rem 0; border-bottom:2px solid #e9ecef; overflow-x:auto;">
        @php
            $tabs = [
                ['key'=>'all',     'label'=>'All Bills',  'count'=>$totalCount,   'color'=>'#2d7a4f'],
                ['key'=>'unpaid',  'label'=>'Unpaid',     'count'=>$unpaidCount,  'color'=>'#e53935'],
                ['key'=>'partial', 'label'=>'Partial',    'count'=>$partialCount, 'color'=>'#fb8c00'],
                ['key'=>'paid',    'label'=>'Paid',       'count'=>$paidCount,    'color'=>'#43a047'],
            ];
            $cur = request('status','all') ?: 'all';
        @endphp
        @foreach($tabs as $tab)
        @php $active = $cur === $tab['key']; @endphp
        <a href="{{ route('bills.index', array_merge(request()->except('status'), ['status'=>$tab['key']])) }}"
           style="padding:.875rem 1.25rem; text-decoration:none; font-weight:600; font-size:.875rem; white-space:nowrap;
                  color:{{ $active ? $tab['color'] : '#67748e' }};
                  border-bottom:3px solid {{ $active ? $tab['color'] : 'transparent' }};
                  transition:all .2s;">
            {{ $tab['label'] }}
            <span style="background:{{ $active ? $tab['color'] : '#e9ecef' }}; color:{{ $active ? '#fff' : '#344767' }};
                         padding:.2rem .5rem; border-radius:1rem; font-size:.7rem; margin-left:.4rem;">{{ $tab['count'] }}</span>
        </a>
        @endforeach
    </div>

    <div class="card-body" style="padding:1.5rem;">
        <!-- Filters -->
        <form method="GET" action="{{ route('bills.index') }}" style="margin-bottom:1.25rem;">
            <input type="hidden" name="status" value="{{ $cur }}">
            <div style="display:grid; grid-template-columns:1fr 1fr auto auto; gap:.75rem; align-items:end; flex-wrap:wrap;">
                <div>
                    <label class="form-label fw-semibold" style="font-size:.8rem; color:#344767;"><i class="fas fa-calendar-alt"></i> Date From</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div>
                    <label class="form-label fw-semibold" style="font-size:.8rem; color:#344767;"><i class="fas fa-calendar-alt"></i> Date To</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
                @if(request('date_from') || request('date_to'))
                    <a href="{{ route('bills.index',['status'=>$cur]) }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i> Clear</a>
                @endif
            </div>
            <div style="display:flex; gap:.5rem; margin-top:.75rem;">
                <div style="position:relative; flex:1;">
                    <input type="text" name="search" class="form-control search-input" style="width:100%; padding-left:2.5rem;"
                           placeholder="Search by bill ID, booking ID, guest name, email, phone, or room..." value="{{ request('search') }}" autocomplete="off">
                    <i class="fas fa-search" style="position:absolute; left:.875rem; top:50%; transform:translateY(-50%); color:#8392ab;"></i>
                </div>
                <button type="submit" class="btn btn-info btn-sm"><i class="fas fa-search"></i> Search</button>
                @if(request('search'))
                    <a href="{{ route('bills.index', array_merge(request()->except('search'), ['status'=>$cur])) }}" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></a>
                @endif
            </div>
        </form>

        @if(request('search') || request('date_from') || request('date_to'))
        <div style="padding:.75rem 1rem; background:#e3f2fd; border-radius:.625rem; border-left:4px solid #1976D2; margin-bottom:1rem; font-size:.875rem; color:#344767;">
            <i class="fas fa-info-circle" style="color:#1976D2;"></i>
            @if(request('search')) <strong>{{ $bills->total() }}</strong> result(s) for "<strong>{{ request('search') }}</strong>" @endif
            @if(request('date_from') || request('date_to'))
                @if(request('search')) | @endif Date:
                @if(request('date_from')) <strong>{{ \Carbon\Carbon::parse(request('date_from'))->format('M d, Y') }}</strong> @endif
                @if(request('date_from') && request('date_to')) to @endif
                @if(request('date_to')) <strong>{{ \Carbon\Carbon::parse(request('date_to'))->format('M d, Y') }}</strong> @endif
            @endif
        </div>
        @endif

        <div style="overflow-x:auto;">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Bill ID</th><th>Booking</th><th>Guest Info</th><th>Room</th>
                    <th style="text-align:right;">Total</th><th style="text-align:center;">Payment</th>
                    <th style="text-align:center;">Proof</th><th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bills as $bill)
                <tr>
                    <td>
                        <strong style="color:#344767;">#{{ str_pad($bill->id,6,'0',STR_PAD_LEFT) }}</strong>
                        <div style="color:#8392ab; font-size:.75rem; margin-top:.2rem;"><i class="fas fa-calendar"></i> {{ $bill->created_at->format('M d, Y') }}</div>
                    </td>
                    <td><span class="badge-modern badge-confirmed">#{{ str_pad($bill->booking_id,6,'0',STR_PAD_LEFT) }}</span></td>
                    <td>
                        @if($bill->booking->guest)
                            <strong style="color:#344767; font-size:.875rem;">{{ $bill->booking->guest->full_name }}</strong>
                            <div style="color:#8392ab; font-size:.75rem;"><i class="fas fa-envelope"></i> {{ $bill->booking->guest->email }}</div>
                            @if($bill->booking->guest->phone)
                                <div style="color:#8392ab; font-size:.75rem;"><i class="fas fa-phone"></i> {{ $bill->booking->guest->phone }}</div>
                            @endif
                        @else
                            <span style="color:#8392ab;">{{ $bill->booking->guest_name }}</span>
                        @endif
                    </td>
                    <td><span class="badge-modern" style="background:#fff3e0; color:#e65100;"><i class="fas fa-door-open"></i> {{ $bill->booking->room_number }}</span></td>
                    <td style="text-align:right;">
                        <strong style="color:#344767; font-size:1rem;">&#8369;{{ number_format($bill->total_amount,2) }}</strong>
                        <div style="color:#8392ab; font-size:.75rem;">Room: &#8369;{{ number_format($bill->room_charges,2) }}
                            @if($bill->additional_charges > 0)<br>Extra: &#8369;{{ number_format($bill->additional_charges,2) }}@endif
                        </div>
                    </td>
                    <td style="text-align:center;">
                        @php
                            $realStatus = (float)$bill->paid_amount >= (float)$bill->total_amount && $bill->total_amount > 0
                                ? 'paid'
                                : ((float)$bill->paid_amount > 0 ? 'partial' : 'unpaid');
                        @endphp
                        <span class="badge-modern badge-{{ $realStatus }}">
                            @if($realStatus=='paid') <i class="fas fa-check-circle"></i> Paid
                            @elseif($realStatus=='partial') <i class="fas fa-clock"></i> Partial
                            @else <i class="fas fa-exclamation-circle"></i> Unpaid
                            @endif
                        </span>
                        @if($realStatus=='partial')
                            <div style="color:#8392ab; font-size:.7rem; margin-top:.2rem;">&#8369;{{ number_format($bill->paid_amount,2) }} paid</div>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        @if($bill->hasPaymentProof())
                            @if($bill->isPaymentProofPending())
                                <span class="badge-modern badge-partial"><i class="fas fa-clock"></i> Pending</span>
                            @elseif($bill->isPaymentProofVerified())
                                <span class="badge-modern badge-paid"><i class="fas fa-check-circle"></i> Verified</span>
                            @else
                                <span class="badge-modern badge-cancelled"><i class="fas fa-times-circle"></i> Rejected</span>
                            @endif
                        @else
                            <span style="color:#adb5bd; font-size:.75rem;"><i class="fas fa-minus-circle"></i> No proof</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <div style="display:flex; gap:.35rem; justify-content:center;">
                            <a href="{{ route('bills.show',$bill) }}" class="btn btn-info btn-sm" title="View"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('bills.receipt',$bill) }}" class="btn btn-success btn-sm" target="_blank" title="Receipt"><i class="fas fa-receipt"></i></a>
                            @if(auth()->guard('web')->user()?->isSystemAdmin())
                            <a href="{{ route('bills.edit',$bill) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:3rem; color:#8392ab;">
                        <i class="fas fa-inbox" style="font-size:3rem; opacity:.2; display:block; margin-bottom:1rem;"></i>
                        <h6 style="color:#344767; margin-bottom:.5rem;">No bills found</h6>
                        <p style="margin:0; font-size:.875rem;">Try adjusting your filters or search criteria</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        @if($bills->hasPages())
        <div style="margin-top:1.5rem; padding-top:1.25rem; border-top:1px solid #f0f2f5; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
            <div style="color:#8392ab; font-size:.875rem;">
                Showing <strong style="color:#344767;">{{ $bills->firstItem() }}</strong> to
                <strong style="color:#344767;">{{ $bills->lastItem() }}</strong> of
                <strong style="color:#344767;">{{ $bills->total() }}</strong> bills
            </div>
            <div style="display:flex; gap:.4rem; align-items:center; flex-wrap:wrap;">
                @if($bills->onFirstPage())
                    <button disabled class="btn btn-secondary btn-sm" style="opacity:.4;"><i class="fas fa-chevron-left"></i> Prev</button>
                @else
                    <a href="{{ $bills->previousPageUrl() }}" class="btn btn-secondary btn-sm"><i class="fas fa-chevron-left"></i> Prev</a>
                @endif
                @foreach(range(1,$bills->lastPage()) as $page)
                    @if($page==$bills->currentPage())
                        <button class="btn btn-primary btn-sm" style="min-width:36px;">{{ $page }}</button>
                    @elseif($page==1||$page==$bills->lastPage()||abs($page-$bills->currentPage())<=2)
                        <a href="{{ $bills->url($page) }}" class="btn btn-sm" style="background:#f8f9fa; color:#344767; border:1px solid #e9ecef; min-width:36px;">{{ $page }}</a>
                    @elseif(abs($page-$bills->currentPage())==3)
                        <span style="padding:.4rem; color:#8392ab;">…</span>
                    @endif
                @endforeach
                @if($bills->hasMorePages())
                    <a href="{{ $bills->nextPageUrl() }}" class="btn btn-secondary btn-sm">Next <i class="fas fa-chevron-right"></i></a>
                @else
                    <button disabled class="btn btn-secondary btn-sm" style="opacity:.4;">Next <i class="fas fa-chevron-right"></i></button>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
