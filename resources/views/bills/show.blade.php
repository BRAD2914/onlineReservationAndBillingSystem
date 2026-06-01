@extends('layouts.app')

@section('title', 'Bill Details')
@section('page-title', 'Bill Details')

@section('content')
@php $isAdmin = false; // admin now has full access — no read-only mode @endphp

<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f 0%,#1a5c38 100%);">
    <div>
        <h3><i class="fas fa-file-invoice"></i> Bill #{{ $bill->id }}</h3>
        <p>{{ $isAdmin ? 'View bill details (read-only)' : 'View and manage bill details' }}</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('bills.index') }}" class="quick-action-btn" style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back to Bills
        </a>
        @if(auth()->guard('web')->user()?->isSystemAdmin())
        <a href="{{ route('bills.edit', $bill) }}" class="quick-action-btn" style="background:rgba(255,255,255,.9);color:#1565c0;">
            <i class="fas fa-edit"></i> Edit Bill
        </a>
        @endif
    </div>
</div>

@if($isAdmin)
<div class="alert alert-info" style="background:linear-gradient(195deg,#42424a,#191919);color:#fff;border:none;border-radius:.75rem;padding:1rem 1.5rem;margin-bottom:1.5rem;">
    <i class="fas fa-info-circle"></i> <strong>Administrator View:</strong> Read-only mode. Only Front Desk staff can modify bills and process payments.
</div>
@endif

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">
    {{-- Booking Info --}}
    <div class="card">
        <div class="card-header"><h6><i class="fas fa-info-circle"></i> Booking Information</h6></div>
        <div class="card-body">
            <div class="detail-item"><div class="detail-label">Guest Name</div><div class="detail-value">{{ $bill->booking->guest_name }}</div></div>
            <div class="detail-item mt-3"><div class="detail-label">Room Number</div>
                <span class="badge-modern badge-confirmed">{{ $bill->booking->room_number }}</span>
            </div>
            <div class="detail-item mt-3"><div class="detail-label">Check In</div><div class="detail-value">{{ $bill->booking->check_in->format('M d, Y') }}</div></div>
            <div class="detail-item mt-3"><div class="detail-label">Check Out</div><div class="detail-value">{{ $bill->booking->check_out->format('M d, Y') }}</div></div>
            <div class="detail-item mt-3"><div class="detail-label">Status</div>
                <span class="badge-modern badge-{{ $bill->booking->status }}">{{ ucfirst(str_replace('_',' ',$bill->booking->status)) }}</span>
            </div>
        </div>
    </div>

    {{-- Bill Breakdown --}}
    <div class="card">
        <div class="card-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
            <h6 style="color:#fff;margin:0;"><i class="fas fa-receipt me-2"></i>Bill Breakdown</h6>
        </div>
        <div class="card-body" style="padding:0;">
            <table style="width:100%;border-collapse:collapse;font-size:.875rem;">

                {{-- Room charges --}}
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:.875rem 1.25rem;color:#344767;">
                        <div style="font-weight:600;">Room Charges</div>
                        @php $nights = $bill->booking ? $bill->booking->check_in->diffInDays($bill->booking->check_out) : 0; @endphp
                        @if($nights > 0 && $bill->booking)
                        <div style="font-size:.75rem;color:#94a3b8;margin-top:.15rem;">
                            {{ $nights }} night{{ $nights != 1 ? 's' : '' }} × ₱{{ number_format($bill->room_charges / max($nights,1), 2) }}/night
                        </div>
                        @endif
                    </td>
                    <td style="padding:.875rem 1.25rem;text-align:right;font-weight:700;color:#1e293b;">₱{{ number_format($bill->room_charges, 2) }}</td>
                </tr>

                @if($bill->tax > 0)
                <tr style="border-bottom:1px solid #f1f5f9;background:#fafafa;">
                    <td style="padding:.5rem 1.25rem .5rem 2rem;color:#94a3b8;font-size:.78rem;font-style:italic;">
                        <i class="fas fa-info-circle" style="margin-right:.3rem;"></i>VAT 12% (included in room charges)
                    </td>
                    <td style="padding:.5rem 1.25rem;text-align:right;color:#94a3b8;font-size:.78rem;">₱{{ number_format($bill->tax, 2) }}</td>
                </tr>
                @endif

                {{-- Itemized additional charges --}}
                @php
                    $chargesArr = is_array($bill->charges) ? $bill->charges : [];
                    $extraCharges = collect($chargesArr)->filter(fn($c) => ($c['category'] ?? '') !== 'room' && ($c['category'] ?? '') !== 'tax');
                @endphp

                @if($extraCharges->isNotEmpty())
                <tr style="background:#f8fafc;">
                    <td colspan="2" style="padding:.625rem 1.25rem;">
                        <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#64748b;">
                            <i class="fas fa-plus-circle" style="color:#2d7a4f;margin-right:.3rem;"></i>Additional Charges
                        </span>
                    </td>
                </tr>
                @foreach($extraCharges as $charge)
                @php $charge = is_array($charge) ? (object)$charge : $charge; @endphp
                @php
                    $catColors = [
                        'service'  => ['#dbeafe','#1e40af'],
                        'amenity'  => ['#f3e8ff','#7c3aed'],
                        'extras'   => ['#fef3c7','#92400e'],
                        'room'     => ['#d1fae5','#065f46'],
                    ];
                    [$catBg,$catTxt] = $catColors[$charge->category ?? 'other'] ?? ['#f1f5f9','#64748b'];
                @endphp
                <tr style="border-bottom:1px solid #f8fafc;{{ !empty($charge->service_request_id) ? 'background:#f0fdf4;' : '' }}">
                    <td style="padding:.625rem 1.25rem .625rem 2rem;">
                        <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;">
                            <span style="background:{{ $catBg }};color:{{ $catTxt }};font-size:.65rem;font-weight:700;padding:2px 7px;border-radius:20px;text-transform:uppercase;">
                                {{ ucfirst(str_replace('_',' ',$charge->category ?? 'other')) }}
                            </span>
                            <span style="color:#344767;font-size:.8rem;">{{ $charge->description }}</span>
                        </div>
                    @if(!empty($charge->service_request_id) || !empty($charge->serviceRequestId))
                        <div style="margin-top:.2rem;">
                            <span style="font-size:.65rem;color:#2d7a4f;"><i class="fas fa-link"></i> Service Request #{{ $charge->service_request_id ?? $charge->serviceRequestId }}</span>
                        </div>
                    @endif
                    </td>
                    <td style="padding:.625rem 1.25rem;text-align:right;font-size:.8rem;font-weight:600;color:#344767;">₱{{ number_format($charge->amount, 2) }}</td>
                </tr>
                @endforeach

                {{-- Subtotal additional --}}
                <tr style="background:#f8fafc;border-top:1px solid #e2e8f0;border-bottom:2px solid #e2e8f0;">
                    <td style="padding:.625rem 1.25rem .625rem 2rem;font-size:.8rem;font-weight:600;color:#64748b;">Subtotal Additional</td>
                    <td style="padding:.625rem 1.25rem;text-align:right;font-size:.8rem;font-weight:700;color:#344767;">₱{{ number_format($bill->additional_charges, 2) }}</td>
                </tr>
                @elseif($bill->additional_charges > 0)
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:.875rem 1.25rem;color:#344767;">Additional Charges</td>
                    <td style="padding:.875rem 1.25rem;text-align:right;font-weight:600;">₱{{ number_format($bill->additional_charges, 2) }}</td>
                </tr>
                @endif

                {{-- Total --}}
                <tr style="background:linear-gradient(135deg,#f0fdf4,#e8f5ee);">
                    <td style="padding:1rem 1.25rem;font-size:1rem;font-weight:800;color:#1a5c38;">Total Amount</td>
                    <td style="padding:1rem 1.25rem;text-align:right;font-size:1.35rem;font-weight:800;color:#1a5c38;">₱{{ number_format($bill->total_amount, 2) }}</td>
                </tr>

                {{-- Paid / Balance --}}
                @if($bill->paid_amount > 0)
                <tr style="border-top:1px solid #e2e8f0;">
                    <td style="padding:.75rem 1.25rem;color:#2d7a4f;font-weight:600;">Amount Paid</td>
                    <td style="padding:.75rem 1.25rem;text-align:right;font-weight:700;color:#2d7a4f;">₱{{ number_format($bill->paid_amount, 2) }}</td>
                </tr>
                @php $balance = max(0, $bill->total_amount - $bill->paid_amount); @endphp
                @if($balance > 0)
                <tr style="background:#fff5f5;">
                    <td style="padding:.75rem 1.25rem;color:#dc2626;font-weight:700;">Balance Due</td>
                    <td style="padding:.75rem 1.25rem;text-align:right;font-weight:800;color:#dc2626;font-size:1.05rem;">₱{{ number_format($balance, 2) }}</td>
                </tr>
                @else
                <tr style="background:#f0fdf4;">
                    <td colspan="2" style="padding:.75rem 1.25rem;text-align:center;color:#2d7a4f;font-weight:700;font-size:.875rem;">
                        <i class="fas fa-check-circle me-1"></i> Fully Paid
                    </td>
                </tr>
                @endif
                @endif

            </table>
        </div>
    </div>
</div>

@if($bill->notes)
<div class="card mb-3">
    <div class="card-header"><h6><i class="fas fa-sticky-note"></i> Charge Posting / Notes</h6></div>
    <div class="card-body"><p style="color:#344767;font-size:.875rem;white-space:pre-wrap;margin:0;">{{ $bill->notes }}</p></div>
</div>
@endif

{{-- Payment Trail --}}
@if(is_array($bill->payments) && count($bill->payments) > 0)
<div class="card mb-3">
    <div class="card-header"><h6><i class="fas fa-history"></i> Payment Trail</h6></div>
    <div class="card-body">
        @include('partials.payment-trail', ['bill' => $bill, 'context' => 'admin'])
    </div>
</div>
@endif

{{-- Payment Proof --}}
<div class="card mb-3">
    <div class="card-header"><h6><i class="fas fa-receipt"></i> Payment Proof Management</h6></div>
    <div class="card-body">

        @php
            $payments    = is_array($bill->payments) ? $bill->payments : [];
            $verifiedPay = collect($payments)->where('status', 'verified');
            $pendingPay  = collect($payments)->where('status', 'pending');
            $rejectedPay = collect($payments)->where('status', 'rejected');
        @endphp

        {{-- Existing payment entries --}}
        @if(count($payments) > 0)
        <div style="margin-bottom:1.5rem;">
            @foreach($payments as $idx => $p)
            @php
                $pStatus  = $p['status'] ?? 'pending';
                $pProof   = $p['payment_proof'] ?? null;
                $pDate    = $p['created_at'] ?? null;
                $borderColor = $pStatus === 'verified' ? '#c8e6d4' : ($pStatus === 'rejected' ? '#ffcdd2' : '#ffe082');
                $bgColor     = $pStatus === 'verified' ? '#f0f9f4' : ($pStatus === 'rejected' ? '#fff5f5' : '#fffbf0');
            @endphp
            <div style="border:1.5px solid {{ $borderColor }};background:{{ $bgColor }};border-radius:10px;padding:1rem 1.25rem;margin-bottom:.75rem;">
                <div style="display:flex;align-items:flex-start;gap:1rem;flex-wrap:wrap;">
                    {{-- Proof thumbnail --}}
                    @if($pProof)
                    <img src="{{ asset('storage/payment_proofs/' . $pProof) }}"
                         style="width:80px;height:80px;object-fit:cover;border-radius:7px;cursor:pointer;flex-shrink:0;border:1.5px solid {{ $borderColor }};"
                         onclick="window.open('{{ asset('storage/payment_proofs/' . $pProof) }}','_blank')"
                         title="Click to view full size">
                    @endif
                    {{-- Info --}}
                    <div style="flex:1;min-width:0;">
                        <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;margin-bottom:.35rem;">
                            <span style="font-size:.95rem;font-weight:700;color:#344767;">₱{{ number_format($p['amount'] ?? 0, 2) }}</span>
                            <span style="padding:2px 10px;border-radius:20px;font-size:.7rem;font-weight:700;text-transform:uppercase;
                                background:{{ $pStatus==='verified'?'#e8f5ee':($pStatus==='rejected'?'#fff0f0':'#fff8e1') }};
                                color:{{ $pStatus==='verified'?'#1a5c38':($pStatus==='rejected'?'#7a1a1a':'#856404') }};">
                                @if($pStatus==='verified')<i class="fas fa-check-circle"></i>
                                @elseif($pStatus==='rejected')<i class="fas fa-times-circle"></i>
                                @else<i class="fas fa-clock"></i>@endif
                                {{ ucfirst($pStatus) }}
                            </span>
                            <span style="font-size:.72rem;color:#aaa;background:#f5f5f5;padding:2px 8px;border-radius:20px;">{{ ucfirst($p['payment_method'] ?? '—') }}</span>
                            <span style="font-size:.72rem;color:#aaa;">Payment #{{ $idx + 1 }}</span>
                        </div>
                        <div style="font-size:.76rem;color:#8392ab;">
                            <i class="fas fa-calendar-alt" style="color:#2d7a4f;width:12px;"></i>
                            Submitted: {{ $pDate ? \Carbon\Carbon::parse($pDate)->format('M d, Y g:i A') : '—' }}
                        </div>
                        @if(!empty($p['verified_at']))
                        <div style="font-size:.76rem;color:#8392ab;margin-top:.15rem;">
                            <i class="fas fa-user-check" style="color:#2d7a4f;width:12px;"></i>
                            Verified: {{ \Carbon\Carbon::parse($p['verified_at'])->format('M d, Y g:i A') }}
                        </div>
                        @endif
                        @if(!empty($p['notes']))
                        <div style="font-size:.76rem;color:#aaa;margin-top:.15rem;font-style:italic;">
                            <i class="fas fa-comment" style="width:12px;"></i> {{ $p['notes'] }}
                        </div>
                        @endif
                    </div>
                    {{-- Verify / Reject actions for pending entries --}}
                    @if($pStatus === 'pending' && !$isAdmin)
                    <div style="flex-shrink:0;display:flex;flex-direction:column;gap:.4rem;">
                        <button type="button"
                            onclick="openVerifyModal({{ $idx }}, '{{ addslashes($p['payment_method'] ?? '') }}', {{ $p['amount'] ?? 0 }}, 'verified')"
                            class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;font-size:.75rem;padding:.4rem .9rem;white-space:nowrap;">
                            <i class="fas fa-check"></i> Approve
                        </button>
                        <button type="button"
                            onclick="openVerifyModal({{ $idx }}, '{{ addslashes($p['payment_method'] ?? '') }}', {{ $p['amount'] ?? 0 }}, 'rejected')"
                            class="quick-action-btn" style="background:linear-gradient(135deg,#e53e3e,#c62828);color:#fff;font-size:.75rem;padding:.4rem .9rem;white-space:nowrap;">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Legacy single proof (if no payments array but proof exists) --}}
        @if($bill->hasPaymentProof() && count($payments) === 0)
        <div style="display:grid;grid-template-columns:200px 1fr;gap:1.5rem;margin-bottom:1.5rem;">
            <div>
                <img src="{{ asset('storage/payment_proofs/' . $bill->payment_proof) }}"
                     style="width:100%;border-radius:.5rem;cursor:pointer;"
                     onclick="window.open(this.src,'_blank')">
                <div style="margin-top:.5rem;font-size:.75rem;color:#67748e;">
                    <i class="fas fa-clock"></i> {{ $bill->payment_proof_uploaded_at?->format('M d, Y g:i A') }}
                </div>
            </div>
            <div>
                <div class="detail-label">Status</div>
                <div style="margin:.4rem 0 1rem;">
                    @if($bill->isPaymentProofPending())
                        <span class="badge-modern badge-pending"><i class="fas fa-clock"></i> Pending</span>
                    @elseif($bill->isPaymentProofVerified())
                        <span class="badge-modern badge-paid"><i class="fas fa-check-circle"></i> Verified</span>
                    @elseif($bill->isPaymentProofRejected())
                        <span class="badge-modern badge-cancelled"><i class="fas fa-times-circle"></i> Rejected</span>
                    @endif
                </div>
                @if(!$bill->isPaymentProofVerified() && !$isAdmin)
                <form action="{{ route('bills.verify-payment-proof', $bill) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Decision</label>
                        <select name="status" class="form-control" required>
                            <option value="">Select...</option>
                            <option value="verified">✓ Verify</option>
                            <option value="rejected">✗ Reject</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <textarea name="notes" class="form-control" rows="2" placeholder="Notes (visible to guest)"></textarea>
                    </div>
                    <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                        <i class="fas fa-check"></i> Update
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endif

        {{-- Add Another Payment --}}
        @if($bill->payment_status !== 'paid' && !$isAdmin)
        <div style="border-top:2px dashed #dee2e6;padding-top:1.25rem;margin-top:.5rem;">
            <h6 style="color:#344767;margin-bottom:1rem;"><i class="fas fa-plus-circle" style="color:#2d7a4f;"></i> Add Another Payment</h6>
            <form action="{{ route('bills.payments.add', $bill) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
                    <div class="form-group">
                        <label>Amount (₱) <span style="color:#e91e63;">*</span></label>
                        <input type="number" name="amount" class="form-control" step="0.01"
                               min="{{ round($bill->total_amount * 0.01, 2) }}"
                               max="{{ $bill->total_amount - ($bill->paid_amount ?? 0) }}"
                               placeholder="e.g. {{ number_format(round(($bill->total_amount - ($bill->paid_amount ?? 0)), 2), 2) }}"
                               required>
                        <small class="text-muted">Balance: ₱{{ number_format($bill->total_amount - ($bill->paid_amount ?? 0), 2) }}</small>
                    </div>
                    <div class="form-group">
                        <label>Payment Method <span style="color:#e91e63;">*</span></label>
                        <select name="payment_method" class="form-control" required>
                            <option value="">Select method...</option>
                            @foreach(['GCash','Maya','Bank Transfer','Cash Deposit','Cash'] as $m)
                                <option value="{{ $m }}">{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:1rem;">
                    <label>Proof of Payment <span style="color:#e91e63;">*</span></label>
                    <input type="file" name="payment_proof" class="form-control" accept="image/*" required>
                    <small class="text-muted">JPG, PNG, GIF — max 5MB</small>
                </div>
                <div class="form-group" style="margin-bottom:1rem;">
                    <label>Notes <span style="font-weight:400;color:#aaa;">(optional)</span></label>
                    <input type="text" name="notes" class="form-control" placeholder="e.g. GCash ref #12345">
                </div>
                <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                    <i class="fas fa-upload"></i> Submit Payment
                </button>
            </form>
        </div>
        @endif

    </div>
</div>

{{-- Verify Payment Modal --}}
@if(!$isAdmin)
<div id="verifyModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:14px;padding:2rem;width:100%;max-width:440px;margin:1rem;box-shadow:0 20px 60px rgba(0,0,0,.2);">
        <h5 style="color:#344767;margin-bottom:1.25rem;"><i class="fas fa-check-double" style="color:#2d7a4f;"></i> Verify Payment</h5>
        <div id="verifyModalInfo" style="background:#f0f9f4;border:1px solid #c8e6d4;border-radius:8px;padding:.75rem 1rem;margin-bottom:1.25rem;font-size:.875rem;color:#1a5c38;"></div>
        <form action="{{ route('bills.payments.add', $bill) }}" method="POST" id="verifyForm">
            @csrf
            <input type="hidden" name="_verify_index" id="verifyIndex">
            <input type="hidden" name="_method_override" value="verify">
        </form>
        <form action="" method="POST" id="verifyProofForm">
            @csrf
            <div class="form-group" style="margin-bottom:1rem;">
                <label style="font-size:.8rem;font-weight:700;color:#67748e;text-transform:uppercase;">Decision <span style="color:#e91e63;">*</span></label>
                <select name="status" id="verifyStatus" class="form-control" required onchange="onDecisionChange(this.value)">
                    <option value="">Select...</option>
                    <option value="verified">✓ Approve Payment</option>
                    <option value="rejected">✗ Reject Payment</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:1.25rem;">
                <label style="font-size:.8rem;font-weight:700;color:#67748e;text-transform:uppercase;">Notes <span style="font-weight:400;color:#aaa;">(visible to guest)</span></label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Reason for rejection, or confirmation note..."></textarea>
            </div>
            <div style="display:flex;gap:.75rem;">
                <button type="submit" id="verifyConfirmBtn" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;flex:1;">
                    <i class="fas fa-check"></i> Confirm
                </button>
                <button type="button" onclick="closeVerifyModal()" class="quick-action-btn" style="background:#f0f2f5;color:#555;">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openVerifyModal(idx, method, amount, decision) {
    document.getElementById('verifyModalInfo').innerHTML =
        '<strong>Payment #' + (idx+1) + '</strong> &mdash; ₱' + Number(amount).toLocaleString('en-PH', {minimumFractionDigits:2}) + ' via ' + method;
    document.getElementById('verifyProofForm').action = '/bills/{{ $bill->id }}/payments/' + idx + '/verify';
    // Pre-select the decision if provided
    const sel = document.getElementById('verifyStatus');
    if (decision) sel.value = decision;
    // Update modal header color
    const modal = document.getElementById('verifyModal').querySelector('div');
    if (decision === 'rejected') {
        modal.style.borderTop = '4px solid #e53e3e';
    } else {
        modal.style.borderTop = '4px solid #2d7a4f';
    }
    document.getElementById('verifyModal').style.display = 'flex';
}
function closeVerifyModal() {
    document.getElementById('verifyModal').style.display = 'none';
}
function onDecisionChange(val) {
    const btn = document.getElementById('verifyConfirmBtn');
    if (val === 'rejected') {
        btn.style.background = 'linear-gradient(135deg,#e53e3e,#c62828)';
        btn.innerHTML = '<i class="fas fa-times"></i> Confirm Rejection';
    } else {
        btn.style.background = 'linear-gradient(135deg,#2d7a4f,#1a5c38)';
        btn.innerHTML = '<i class="fas fa-check"></i> Confirm Approval';
    }
}
document.getElementById('verifyModal').addEventListener('click', function(e) {
    if (e.target === this) closeVerifyModal();
});
</script>
@endif

{{-- Payment Information --}}
<div class="card">
    <div class="card-header"><h6><i class="fas fa-credit-card"></i> Payment Information</h6></div>
    <div class="card-body">
        @php
            $totalBill   = (float) $bill->total_amount;
            $paidAmount  = (float) ($bill->paid_amount ?? 0);
            $balanceDue  = max(0, $totalBill - $paidAmount);
            // Always derive status from actual numbers — never trust the stored field alone
            $realStatus  = $paidAmount >= $totalBill && $totalBill > 0 ? 'paid'
                         : ($paidAmount > 0 ? 'partial' : 'unpaid');
        @endphp

        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;text-align:center;">
            <div style="padding:1.25rem;background:#f0f9f4;border:1.5px solid #c8e6d4;border-radius:10px;">
                <div class="detail-label">Total Bill</div>
                <p style="color:#344767;font-size:1.5rem;font-weight:800;margin:.4rem 0 0;">&#8369;{{ number_format($totalBill, 2) }}</p>
            </div>
            <div style="padding:1.25rem;background:#f0f9f4;border:1.5px solid #c8e6d4;border-radius:10px;">
                <div class="detail-label">Amount Paid (Verified)</div>
                <p style="color:#2d7a4f;font-size:1.5rem;font-weight:800;margin:.4rem 0 0;">&#8369;{{ number_format($paidAmount, 2) }}</p>
            </div>
            <div style="padding:1.25rem;background:{{ $balanceDue > 0 ? '#fff5f5' : '#f0f9f4' }};border:1.5px solid {{ $balanceDue > 0 ? '#ffcdd2' : '#c8e6d4' }};border-radius:10px;">
                <div class="detail-label">Balance Due</div>
                <p style="color:{{ $balanceDue > 0 ? '#e53e3e' : '#2d7a4f' }};font-size:1.5rem;font-weight:800;margin:.4rem 0 0;">
                    &#8369;{{ number_format($balanceDue, 2) }}
                </p>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
            <div>
                <div class="detail-label">Payment Status</div>
                <span class="badge-modern badge-{{ $realStatus }}" style="font-size:.875rem;padding:.5rem 1rem;margin-top:.4rem;display:inline-block;">
                    {{ ucfirst($realStatus) }}
                </span>
                @if($realStatus !== $bill->payment_status)
                {{-- Status was stale — show a note --}}
                <div style="font-size:.72rem;color:#fb8c00;margin-top:.3rem;"><i class="fas fa-exclamation-triangle"></i> Status updated after extension</div>
                @endif
            </div>
            <div>
                <div class="detail-label">Last Updated</div>
                <div class="detail-value">{{ $bill->updated_at->format('M d, Y g:i A') }}</div>
            </div>
        </div>

        <div style="padding:.875rem 1rem;background:#e3f2fd;border-radius:8px;border-left:4px solid #2196f3;margin-bottom:1.5rem;font-size:.8rem;color:#1565c0;">
            <i class="fas fa-info-circle"></i>
            <strong>Amount Paid</strong> is automatically calculated from verified payment proofs in the Payment Trail above.
            Pending or rejected proofs are not counted.
        </div>

        {{-- Balance due — allow staff to record additional payment --}}
        @if($balanceDue > 0)
        <div style="background:#fff8e1;border:1.5px solid #ffe082;border-radius:10px;padding:1.25rem;margin-bottom:1.5rem;">
            <div style="font-weight:700;color:#856404;margin-bottom:1rem;"><i class="fas fa-exclamation-circle"></i> Balance Due: &#8369;{{ number_format($balanceDue, 2) }}</div>
            <form action="{{ route('bills.payments.add', $bill) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
                    <div>
                        <label style="font-size:.8rem;font-weight:600;color:#344767;display:block;margin-bottom:.35rem;">Amount <span style="color:#e91e63;">*</span></label>
                        <input type="number" name="amount" step="0.01" min="0.01" max="{{ $balanceDue }}"
                               value="{{ $balanceDue }}" class="form-control" required>
                    </div>
                    <div>
                        <label style="font-size:.8rem;font-weight:600;color:#344767;display:block;margin-bottom:.35rem;">Payment Method <span style="color:#e91e63;">*</span></label>
                        <select name="payment_method" class="form-control" required>
                            @foreach(['GCash','Cash','Bank Transfer','Credit Card','Maya','Check','Other'] as $m)
                            <option value="{{ $m }}" {{ ($bill->payment_method === $m) ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div style="margin-bottom:1rem;">
                    <label style="font-size:.8rem;font-weight:600;color:#344767;display:block;margin-bottom:.35rem;">Proof of Payment <span style="color:#e91e63;">*</span></label>
                    <input type="file" name="payment_proof" class="form-control" accept="image/*" required>
                    <small class="text-muted">JPG, PNG, GIF — max 5MB</small>
                </div>
                <div style="margin-bottom:1rem;">
                    <label style="font-size:.8rem;font-weight:600;color:#344767;display:block;margin-bottom:.35rem;">Notes</label>
                    <input type="text" name="notes" class="form-control" placeholder="e.g. Extended stay payment">
                </div>
                <button type="submit" class="quick-action-btn" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;">
                    <i class="fas fa-upload"></i> Submit Payment for Balance
                </button>
            </form>
        </div>
        @endif

        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
            @if($realStatus === 'paid')
            <a href="{{ route('bills.receipt', $bill) }}" class="quick-action-btn" style="background:linear-gradient(195deg,#49a3f1,#1A73E8);color:#fff;" target="_blank">
                <i class="fas fa-receipt"></i> View Receipt
            </a>
            @else
            <button type="button" class="quick-action-btn" style="background:#e9ecef;color:#6c757d;cursor:not-allowed;" disabled>
                <i class="fas fa-receipt"></i> Receipt (Paid Only)
            </button>
            @endif
            @if(auth()->guard('web')->user()?->isSystemAdmin())
            <a href="{{ route('bills.edit', $bill) }}" class="quick-action-btn" style="background:linear-gradient(195deg,#FFA726,#FB8C00);color:#fff;">
                <i class="fas fa-edit"></i> Edit Bill
            </a>
            @endif
        </div>
    </div>
</div>
@endsection
