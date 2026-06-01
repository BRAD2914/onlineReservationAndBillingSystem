@extends('layouts.app')
@section('title', 'Bill #' . $bill->id)
@section('page-title', 'Bill Details')
@section('content')

{{-- Hero --}}
<div class="g-hero">
    <div class="g-hero-left">
        <div class="g-hero-icon"><i class="fas fa-file-invoice-dollar"></i></div>
        <div class="g-hero-text">
            <h3>Bill #{{ str_pad($bill->id,3,'0',STR_PAD_LEFT) }}</h3>
            <p>Room {{ $bill->booking->room_number }} &middot; Booking #{{ $bill->booking_id }}</p>
        </div>
    </div>
    <span class="g-badge g-badge-{{ $bill->payment_status }}" style="font-size:.8rem;padding:.4rem 1rem;">
        @if($bill->payment_status=='paid') <i class="fas fa-check-circle"></i> Paid
        @elseif($bill->payment_status=='partial') <i class="fas fa-adjust"></i> Partial
        @else <i class="fas fa-times-circle"></i> Unpaid
        @endif
    </span>
</div>

{{-- Amount hero --}}
@if($bill->payment_status !== 'paid')
<div class="g-amount-hero">
    <div class="g-amount-label">Amount Due</div>
    <div class="g-amount-value">&#8369;{{ number_format($bill->total_amount - ($bill->paid_amount ?? 0), 2) }}</div>
    <div class="g-amount-sub">Please settle your balance at your earliest convenience</div>
</div>
@else
<div class="g-alert g-alert-success">
    <i class="fas fa-check-circle" style="font-size:1.4rem;"></i>
    <div><strong>Payment Complete</strong> — Thank you! Your bill has been fully paid.</div>
</div>
@endif

<div class="g-layout">
    {{-- LEFT --}}
    <div>
        {{-- Stay info --}}
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;"><i class="fas fa-bed"></i></div>
                    Stay Information
                </div>
            </div>
            <div class="g-card-body">
                <div class="g-info-grid">
                    <div class="g-info-item"><label>Guest Name</label><span>{{ $bill->booking->guest_name }}</span></div>
                    <div class="g-info-item"><label>Room</label><span>{{ $bill->booking->room_number }}</span></div>
                    <div class="g-info-item"><label>Check-In</label><span>{{ $bill->booking->check_in->format('M d, Y') }}</span></div>
                    <div class="g-info-item"><label>Check-Out</label><span>{{ $bill->booking->check_out->format('M d, Y') }}</span></div>
                    <div class="g-info-item"><label>Nights</label><span>{{ $bill->booking->check_in->diffInDays($bill->booking->check_out) }}</span></div>
                    @if($bill->payment_method)
                    <div class="g-info-item"><label>Payment Method</label><span>{{ $bill->payment_method }}</span></div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Charges --}}
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#344767,#1a2332);color:#fff;"><i class="fas fa-calculator"></i></div>
                    Charges Breakdown
                </div>
            </div>
            <div class="g-card-body">
                <div class="g-charge-row">
                    <span style="color:#67748e;">Room Charges</span>
                    <strong>&#8369;{{ number_format($bill->room_charges,2) }}</strong>
                </div>
                @if($bill->tax > 0)
                <div class="g-charge-row" style="font-size:.8rem;">
                    <span style="color:#aaa;font-style:italic;">VAT 12% (included)</span>
                    <span style="color:#aaa;">&#8369;{{ number_format($bill->tax,2) }}</span>
                </div>
                @endif
                <div class="g-charge-row">
                    <span style="color:#67748e;">Additional Charges</span>
                    <strong>&#8369;{{ number_format($bill->additional_charges,2) }}</strong>
                </div>
                <div class="g-charge-row total">
                    <span>Total Amount</span>
                    <span>&#8369;{{ number_format($bill->total_amount,2) }}</span>
                </div>
                @if($bill->paid_amount > 0)
                <div class="g-charge-row" style="color:#2d7a4f;">
                    <span style="font-weight:600;">Amount Paid</span>
                    <strong>&#8369;{{ number_format($bill->paid_amount,2) }}</strong>
                </div>
                <div class="g-charge-row" style="color:{{ $bill->payment_status=='paid' ? '#2d7a4f' : '#e53935' }};">
                    <span style="font-weight:700;">Balance Due</span>
                    <strong style="font-size:1.1rem;">&#8369;{{ number_format($bill->total_amount - $bill->paid_amount,2) }}</strong>
                </div>
                @endif
            </div>
        </div>

        {{-- Payment Trail --}}
        @if(is_array($bill->payments) && count($bill->payments) > 0)
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#1a5c38,#2d7a4f);color:#fff;"><i class="fas fa-history"></i></div>
                    Payment Trail
                </div>
            </div>
            <div class="g-card-body">
                @include('partials.payment-trail', ['bill' => $bill, 'context' => 'guest'])
            </div>
        </div>
        @endif

        {{-- Itemized charges --}}
        @php $chargesArr = is_array($bill->charges) ? $bill->charges : (json_decode($bill->charges ?? '[]', true) ?: []); @endphp
        @if(count($chargesArr) > 0)
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#7b1fa2,#6a1b9a);color:#fff;"><i class="fas fa-list-ul"></i></div>
                    Itemized Charges
                </div>
            </div>
            <div class="g-card-body-flush">
                @foreach($chargesArr as $charge)
                @php if(($charge['category'] ?? '') === 'room') continue; @endphp
                <div style="display:flex;justify-content:space-between;align-items:center;padding:.875rem 1.5rem;border-bottom:1px solid #f0f2f5;">
                    <div>
                        <div style="font-weight:600;color:#344767;font-size:.9rem;">{{ $charge['description'] ?? '' }}</div>
                        @if(!empty($charge['category']))<div style="font-size:.75rem;color:#8392ab;">{{ ucfirst($charge['category']) }}</div>@endif
                    </div>
                    <strong style="color:#344767;">&#8369;{{ number_format($charge['amount'] ?? 0, 2) }}</strong>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Notes --}}
        @if($bill->notes)
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#f57c00,#e65100);color:#fff;"><i class="fas fa-sticky-note"></i></div>
                    Notes
                </div>
            </div>
            <div class="g-card-body">
                <p style="color:#67748e;margin:0;white-space:pre-wrap;font-size:.9rem;">{{ $bill->notes }}</p>
            </div>
        </div>
        @endif

        {{-- Payment methods --}}
        @if($bill->payment_status !== 'paid' && $paymentSettings->count() > 0)
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#1976d2,#1565c0);color:#fff;"><i class="fas fa-credit-card"></i></div>
                    How to Pay
                </div>
            </div>
            <div class="g-card-body">
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;">
                    @foreach($paymentSettings as $pm)
                    @php $pmIcon = $pm->payment_method==='bank_transfer'?'university':($pm->payment_method==='gcash'?'mobile-alt':'wallet'); @endphp
                    <div style="border:2px solid #e9ecef;border-radius:1rem;padding:1.25rem;transition:border-color .2s;"
                         onmouseover="this.style.borderColor='#2d7a4f'" onmouseout="this.style.borderColor='#e9ecef'">
                        <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem;">
                            <div style="width:42px;height:42px;background:linear-gradient(135deg,#2d7a4f,#1a5c38);border-radius:.75rem;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
                                <i class="fas fa-{{ $pmIcon }}"></i>
                            </div>
                            <div style="font-weight:700;color:#344767;">{{ ucwords(str_replace('_',' ',$pm->payment_method)) }}</div>
                        </div>
                        @foreach([['Account Name',$pm->account_name],['Account Number',$pm->account_number],['Mobile Number',$pm->mobile_number]] as [$lbl,$val])
                            @if($val)
                            <div style="background:#f8f9fa;border-radius:.625rem;padding:.625rem .875rem;margin-bottom:.5rem;">
                                <div style="font-size:.68rem;color:#8392ab;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.2rem;">{{ $lbl }}</div>
                                <div style="font-weight:700;color:#344767;font-family:monospace;">{{ $val }}</div>
                            </div>
                            @endif
                        @endforeach
                        @if($pm->qr_code)
                        <div style="text-align:center;padding:.75rem;background:#f8f9fa;border-radius:.625rem;margin-top:.5rem;">
                            <div style="font-size:.68rem;color:#8392ab;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.5rem;">Scan QR Code</div>
                            <img src="{{ asset('storage/'.$pm->qr_code) }}" alt="QR" style="width:140px;height:140px;object-fit:contain;border-radius:.5rem;">
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- Payment / Upload section --}}
        @if($bill->payment_status !== 'paid')
        @php
            $payments   = is_array($bill->payments) ? $bill->payments : [];
            $lastPay    = count($payments) ? end($payments) : null;
            $lastStatus = $lastPay['status'] ?? null;
            $balance    = max(0, $bill->total_amount - ($bill->paid_amount ?? 0));
        @endphp

        {{-- Pending notice --}}
        @if($lastStatus === 'pending')
        <div class="g-card">
            <div class="g-card-body">
                <div class="g-alert g-alert-warning">
                    <i class="fas fa-clock"></i>
                    <div>
                        <strong>Payment Under Review</strong><br>
                        <span style="font-size:.85rem;">Your latest proof is being reviewed. We'll notify you within 24 hours.</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Rejection notice --}}
        @if($lastStatus === 'rejected')
        <div class="g-card">
            <div class="g-card-body">
                <div class="g-alert g-alert-danger" style="margin-bottom:0;">
                    <i class="fas fa-times-circle"></i>
                    <div>
                        <strong>Payment Proof Rejected</strong><br>
                        @if(!empty($lastPay['notes']))
                        <span style="font-size:.85rem;">{{ $lastPay['notes'] }}</span><br>
                        @endif
                        <span style="font-size:.82rem;opacity:.8;">Please submit a new, clear proof showing the reference number, amount, date, and recipient.</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Add Another Payment form --}}
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;"><i class="fas fa-credit-card"></i></div>
                    {{ $lastStatus === 'rejected' ? 'Resubmit Payment Proof' : 'Add Payment' }}
                </div>
            </div>
            <div class="g-card-body">
                <div style="background:#fff8e1;border:1px solid #ffe082;border-radius:8px;padding:10px 14px;font-size:12px;color:#856404;margin-bottom:16px;display:flex;align-items:center;gap:7px;">
                    <i class="fas fa-info-circle"></i>
                    Balance due: <strong>&nbsp;₱{{ number_format($balance, 2) }}</strong>
                    &nbsp;&middot;&nbsp; Minimum: <strong>₱{{ number_format(min(round($balance * 0.20, 2), $balance), 2) }}</strong> (20% of balance)
                </div>

                <form action="{{ route('public.payment.upload', $bill->id) }}" method="POST" enctype="multipart/form-data" id="guestPayForm">
                    @csrf

                    <div class="fgroup" style="margin-bottom:12px;">
                        <label style="font-size:10px;font-weight:700;color:#8392ab;text-transform:uppercase;letter-spacing:.6px;display:block;margin-bottom:5px;">Payment Method</label>
                        <select name="payment_method" class="form-control" id="guestPayMethod" onchange="guestShowPayDetail(this.value)" required>
                            <option value="">Select method...</option>
                            @forelse($paymentSettings as $ps)
                            <option value="{{ $ps->payment_method }}" data-id="{{ $ps->id }}">
                                {{ ucwords(str_replace('_', ' ', $ps->payment_method)) }}
                                @if($ps->account_name) — {{ $ps->account_name }}@endif
                            </option>
                            @empty
                            <option value="GCash">GCash</option>
                            <option value="Maya">Maya</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            @endforelse
                        </select>
                    </div>

                    {{-- Payment account details --}}
                    @if($paymentSettings->count())
                    <div id="guestPayDetailWrap" style="display:none;margin-bottom:12px;">
                        @foreach($paymentSettings as $ps)
                        <div id="gpd_{{ $ps->id }}" style="display:none;background:#f0f9f4;border:1.5px solid #c8e6d4;border-radius:8px;padding:12px 14px;">
                            @php $icon = match($ps->payment_method) { 'gcash'=>'mobile-alt','paymaya'=>'wallet','bank_transfer'=>'university',default=>'credit-card' }; @endphp
                            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                                <div style="width:30px;height:30px;background:linear-gradient(135deg,#2d7a4f,#1a5c38);border-radius:7px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;flex-shrink:0;"><i class="fas fa-{{ $icon }}"></i></div>
                                <span style="font-size:11px;font-weight:700;color:#1a5c38;text-transform:uppercase;">{{ ucwords(str_replace('_',' ',$ps->payment_method)) }}</span>
                            </div>
                            @if($ps->account_name)<div style="display:flex;justify-content:space-between;font-size:12px;padding:3px 0;border-bottom:1px solid rgba(200,230,212,.4);"><span style="color:#888;">Account Name</span><strong style="font-family:monospace;">{{ $ps->account_name }}</strong></div>@endif
                            @if($ps->account_number)<div style="display:flex;justify-content:space-between;font-size:12px;padding:3px 0;border-bottom:1px solid rgba(200,230,212,.4);"><span style="color:#888;">Account Number</span><strong style="font-family:monospace;">{{ $ps->account_number }}</strong></div>@endif
                            @if($ps->mobile_number)<div style="display:flex;justify-content:space-between;font-size:12px;padding:3px 0;"><span style="color:#888;">Mobile</span><strong style="font-family:monospace;">{{ $ps->mobile_number }}</strong></div>@endif
                            @if($ps->qr_code)<div style="text-align:center;margin-top:10px;"><img src="{{ asset('storage/'.$ps->qr_code) }}" style="width:90px;height:90px;object-fit:contain;border-radius:7px;border:1.5px solid #c8e6d4;"><div style="font-size:10px;color:#aaa;margin-top:3px;">Scan to pay</div></div>@endif
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <div class="fgroup" style="margin-bottom:12px;">
                        <label style="font-size:10px;font-weight:700;color:#8392ab;text-transform:uppercase;letter-spacing:.6px;display:block;margin-bottom:5px;">Amount Paid (₱)</label>
                        <input type="number" name="amount_paid" class="form-control"
                               placeholder="e.g. {{ number_format($balance, 2) }}"
                               min="{{ min(round($balance * 0.20, 2), $balance) }}"
                               max="{{ $balance }}"
                               step="0.01" required>
                    </div>

                    <div class="fgroup" style="margin-bottom:16px;">
                        <label style="font-size:10px;font-weight:700;color:#8392ab;text-transform:uppercase;letter-spacing:.6px;display:block;margin-bottom:5px;">Proof of Payment</label>
                        <div class="g-upload-zone" id="guestUploadZone" onclick="document.getElementById('guestProofFile').click()" style="position:relative;">
                            <i class="fas fa-cloud-upload-alt" style="font-size:2rem;color:#2d7a4f;margin-bottom:.75rem;display:block;"></i>
                            <div style="font-weight:600;color:#344767;margin-bottom:.25rem;" id="guestUploadLabel">Click or drag &amp; drop screenshot / receipt</div>
                            <div style="font-size:.8rem;color:#8392ab;">JPG, PNG, GIF — max 5MB</div>
                            <input type="file" id="guestProofFile" name="payment_proof" accept="image/*" required
                                   style="position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;"
                                   onchange="guestPreviewFile(this)">
                        </div>
                        <div id="guestPreview" style="display:none;margin-top:8px;border-radius:8px;overflow:hidden;border:1.5px solid #c8e6d4;">
                            <img id="guestPreviewImg" src="" style="width:100%;max-height:160px;object-fit:cover;display:block;">
                            <div style="padding:6px 10px;font-size:11px;color:#555;background:#f0f9f4;display:flex;align-items:center;gap:5px;"><i class="fas fa-image" style="color:#2d7a4f;"></i><span id="guestPreviewName"></span></div>
                        </div>
                    </div>

                    @if(!auth()->guard('guest')->user()?->terms_accepted_at)
                    <div style="background:#f8f9fa;border:1.5px solid #e2e8f0;border-radius:8px;padding:12px 14px;margin-bottom:12px;">
                        <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;font-size:11px;color:#555;line-height:1.6;">
                            <input type="checkbox" name="agree_terms" id="guestAgreeTerms" value="1" required
                                   style="margin-top:2px;width:15px;height:15px;accent-color:#2d7a4f;flex-shrink:0;">
                            <span>
                                I agree to the <strong>Payment Terms</strong>: payment proof must be clear and show the transaction reference, amount, date, and recipient; <strong>reservations are confirmed on a first-pay, first-served basis</strong>; all payments are non-refundable unless otherwise stated; Casa Rafael reserves the right to reject unclear or invalid proofs.
                            </span>
                        </label>
                    </div>
                    @endif

                    <button type="submit" id="guestPayBtn"
                            style="width:100%;padding:12px;background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;">
                        <i class="fas fa-paper-plane"></i>
                        {{ $lastStatus === 'rejected' ? 'Resubmit Payment Proof' : 'Submit Payment Proof' }}
                    </button>
                </form>
            </div>
        </div>
        @endif

        {{-- Service requests on bill --}}
        @if(isset($serviceRequests) && $serviceRequests->count() > 0)
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#7c3aed,#6d28d9);color:#fff;"><i class="fas fa-concierge-bell"></i></div>
                    Service Requests
                </div>
            </div>
            <div class="g-card-body-flush">
                @foreach($serviceRequests as $req)
                <div style="display:flex;align-items:center;justify-content:space-between;padding:.875rem 1.5rem;border-bottom:1px solid #f0f2f5;gap:1rem;flex-wrap:wrap;">
                    <div>
                        <div style="font-weight:600;color:#344767;font-size:.9rem;">
                            {{ $req->service ? $req->service->name : ucwords(str_replace('_',' ',$req->service_type)) }}
                        </div>
                        @if($req->description)<div style="font-size:.78rem;color:#8392ab;">{{ Str::limit($req->description,60) }}</div>@endif
                    </div>
                    <div style="display:flex;align-items:center;gap:.75rem;">
                        <strong style="color:#344767;">&#8369;{{ number_format($req->amount,2) }}</strong>
                        <span class="g-badge g-badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- RIGHT SIDEBAR --}}
    <div>
        <div class="g-card">
            <div class="g-card-head">
                <div class="g-card-title">
                    <div class="g-card-title-icon" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;"><i class="fas fa-bolt"></i></div>
                    Actions
                </div>
            </div>
            <div class="g-card-body">
                <div class="g-actions">
                    @if($bill->payment_status === 'paid')
                    <a href="{{ route('guest.bills.receipt', $bill->id) }}" class="g-action-link g-action-primary" target="_blank">
                        <div class="g-action-link-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-receipt"></i></div>
                        Download Receipt
                    </a>
                    @else
                    <a href="#guestPayForm" onclick="document.getElementById('guestPayForm').scrollIntoView({behavior:'smooth'});return false;" class="g-action-link g-action-primary">
                        <div class="g-action-link-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-credit-card"></i></div>
                        <div>Add Payment<div style="font-size:.7rem;opacity:.8;">₱{{ number_format(max(0,$bill->total_amount-($bill->paid_amount??0)),2) }} remaining</div></div>
                    </a>
                    @endif
                    <a href="{{ route('guest.bookings.show', $bill->booking) }}" class="g-action-link g-action-info">
                        <div class="g-action-link-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-calendar"></i></div>
                        View Booking
                    </a>
                    <a href="{{ route('guest.bills.index') }}" class="g-action-link g-action-secondary">
                        <div class="g-action-link-icon" style="background:#e9ecef;"><i class="fas fa-arrow-left"></i></div>
                        Back to Bills
                    </a>
                </div>
            </div>
        </div>

        {{-- Help card --}}
        <div class="g-card">
            <div class="g-card-body" style="text-align:center;">
                <div style="width:52px;height:52px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto .875rem;font-size:1.3rem;color:#2d7a4f;">
                    <i class="fas fa-headset"></i>
                </div>
                <div style="font-weight:700;color:#344767;margin-bottom:.5rem;">Need Help?</div>
                <p style="font-size:.8rem;color:#8392ab;margin-bottom:1rem;">Contact our front desk for billing questions.</p>
                <div style="font-size:.85rem;color:#344767;display:flex;flex-direction:column;gap:.4rem;">
                    <div><i class="fas fa-phone" style="color:#2d7a4f;"></i> 0943 063 0512</div>
                    <div><i class="fas fa-envelope" style="color:#2d7a4f;"></i> casarafael.gensan@gmail.com</div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
function guestShowPayDetail(val) {
    const wrap = document.getElementById('guestPayDetailWrap');
    if (!wrap) return;
    wrap.style.display = 'none';
    document.querySelectorAll('[id^="gpd_"]').forEach(el => el.style.display = 'none');
    if (!val) return;
    const sel = document.getElementById('guestPayMethod');
    const opt = sel ? sel.options[sel.selectedIndex] : null;
    const id  = opt ? opt.getAttribute('data-id') : null;
    if (id && document.getElementById('gpd_' + id)) {
        wrap.style.display = 'block';
        document.getElementById('gpd_' + id).style.display = 'block';
    }
}
function guestPreviewFile(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('guestPreviewImg').src = e.target.result;
            document.getElementById('guestPreviewName').textContent = file.name;
            document.getElementById('guestPreview').style.display = 'block';
            document.getElementById('guestUploadLabel').textContent = 'File selected — click to change';
        };
        reader.readAsDataURL(file);
    }
}

// Handle guest payment form submit — validate terms checkbox first
const guestPayForm = document.querySelector('form[action*="upload-payment-proof"]');
if (guestPayForm) {
    guestPayForm.addEventListener('submit', function(e) {
        const terms = document.getElementById('guestAgreeTerms');
        if (terms && !terms.checked) {
            e.preventDefault();
            terms.closest('div').style.borderColor = '#dc2626';
            terms.closest('label').style.color = '#dc2626';
            return;
        }
        const btn = document.getElementById('guestPayBtn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
        }
    });
}
</script>
@endpush
@endsection
