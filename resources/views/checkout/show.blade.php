@extends('layouts.app')

@section('title', 'Complete Checkout')
@section('page-title', 'Complete Checkout')

@section('content')
<div class="dash-header" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);">
    <div>
        <h3><i class="fas fa-sign-out-alt"></i> Complete Checkout</h3>
        <p>Room {{ $booking->room_number }} &mdash; {{ $booking->guest_name }}</p>
    </div>
    <div>
        <a href="{{ route('checkout.index') }}" class="quick-action-btn"
           style="background:rgba(255,255,255,.2);color:#fff;border:2px solid rgba(255,255,255,.3);">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

{{-- Bill Summary --}}
<div class="card mb-4" style="border-radius:.75rem;box-shadow:0 2px 12px rgba(0,0,0,.08);">
    <div class="card-body p-4">
        <h5 class="section-title"><i class="fas fa-file-invoice-dollar"></i> Bill Summary</h5>

        <div style="background:#f8f9fa;border-radius:.75rem;padding:1.5rem;">
            <div style="display:flex;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid #dee2e6;">
                <span style="color:#67748e;font-weight:600;">
                    Room Charges ({{ $booking->check_in->diffInDays($booking->check_out) }} nights &times; &#8369;{{ number_format($booking->room_rate, 2) }})
                </span>
                <span style="color:#344767;font-weight:700;">&#8369;{{ number_format($roomCharges, 2) }}</span>
            </div>

            @if($serviceRequests->isNotEmpty())
            <div style="padding:.75rem 0;border-bottom:1px solid #dee2e6;">
                <div style="display:flex;justify-content:space-between;margin-bottom:.5rem;">
                    <span style="color:#67748e;font-weight:600;">Service Charges</span>
                    <span style="color:#344767;font-weight:700;">&#8369;{{ number_format($serviceCharges, 2) }}</span>
                </div>
                @foreach($serviceRequests as $service)
                <div style="display:flex;justify-content:space-between;padding:.4rem 0 .4rem 1rem;">
                    <span style="color:#344767;font-size:.875rem;">{{ $service->service_name }}</span>
                    <span style="color:#344767;font-weight:600;font-size:.875rem;">&#8369;{{ number_format($service->amount, 2) }}</span>
                </div>
                @endforeach
            </div>
            @endif

            <div style="display:flex;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid #dee2e6;">
                <span style="color:#67748e;font-weight:600;">Subtotal</span>
                <span style="color:#344767;font-weight:700;">&#8369;{{ number_format($subtotal, 2) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid #dee2e6;">
                <span style="color:#67748e;font-weight:600;">Tax (12%)</span>
                <span style="color:#344767;font-weight:700;">&#8369;{{ number_format($tax, 2) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:1rem 0;font-size:1.25rem;font-weight:700;color:#2d7a4f;border-top:2px solid #2d7a4f;margin-top:.5rem;">
                <span>Total Amount</span>
                <span>&#8369;{{ number_format($total, 2) }}</span>
            </div>
            @if($amountPaid > 0)
            <div style="display:flex;justify-content:space-between;padding:.75rem 0;color:#43a047;">
                <span style="font-weight:600;">Amount Paid</span>
                <span style="font-weight:700;">&#8369;{{ number_format($amountPaid, 2) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:.75rem 0;color:#dc3545;font-weight:700;">
                <span>Balance Due</span>
                <span>&#8369;{{ number_format($balance, 2) }}</span>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Checkout Form --}}
<div class="card" style="border-radius:.75rem;box-shadow:0 2px 12px rgba(0,0,0,.08);">
    <div class="card-body p-4">
        <h5 class="section-title"><i class="fas fa-credit-card"></i> Payment &amp; Feedback</h5>

        <form action="{{ route('checkout.process', $booking->id) }}" method="POST" id="checkoutForm">
            @csrf

            <div class="form-group mb-4">
                <label class="fw-bold" style="color:#344767;font-size:.875rem;">
                    <i class="fas fa-money-bill-wave"></i> Amount to Pay
                </label>
                <input type="number" class="form-control" id="amount_paid" name="amount_paid"
                       step="0.01" min="0" value="{{ $balance }}" required
                       style="padding:.75rem;border:2px solid #e2e8f0;border-radius:.5rem;">
                <small style="color:#67748e;margin-top:.25rem;display:block;">
                    Balance due: &#8369;{{ number_format($balance, 2) }}
                </small>
            </div>

            <div class="form-group mb-4">
                <label class="fw-bold" style="color:#344767;font-size:.875rem;">
                    <i class="fas fa-wallet"></i> Payment Method
                </label>
                <select class="form-control" id="payment_method" name="payment_method"
                    style="padding:.75rem;border:2px solid #e2e8f0;border-radius:.5rem;">
                    <option value="">Select payment method</option>
                    <option value="Cash">Cash</option>
                    <option value="Credit Card">Credit Card</option>
                    <option value="Debit Card">Debit Card</option>
                    <option value="GCash">GCash</option>
                    <option value="PayMaya">PayMaya</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>
            </div>

            <div class="form-group mb-4">
                <label class="fw-bold" style="color:#344767;font-size:.875rem;">
                    <i class="fas fa-comment"></i> Feedback (Optional)
                </label>
                <textarea class="form-control" id="feedback" name="feedback" rows="4"
                          placeholder="Please share your experience with us..."
                          style="padding:.75rem;border:2px solid #e2e8f0;border-radius:.5rem;resize:vertical;"></textarea>
            </div>

            <div style="background:#fff3cd;border:1px solid #ffc107;border-radius:.5rem;padding:1rem;margin-bottom:1.5rem;">
                <div style="display:flex;gap:.75rem;align-items:start;">
                    <i class="fas fa-info-circle" style="color:#856404;font-size:1.25rem;margin-top:.125rem;"></i>
                    <div style="color:#856404;">
                        <strong>Important:</strong> By completing this checkout, your booking status will be updated to
                        "Checked Out" and the check-out time will be recorded as {{ now()->format('M d, Y g:i A') }}.
                    </div>
                </div>
            </div>

            <button type="submit" id="submitBtn" class="quick-action-btn w-100 justify-content-center"
                style="background:#2d7a4f;color:#fff;padding:1rem;font-size:1.125rem;">
                <i class="fas fa-check-circle"></i> Complete Checkout
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form   = document.getElementById('checkoutForm');
    const amount = document.getElementById('amount_paid');
    const balance = {{ $balance }};

    form.addEventListener('submit', function(e) {
        const val = parseFloat(amount.value);
        if (val < 0) { e.preventDefault(); alert('Amount cannot be negative.'); return; }
        if (val < balance) {
            if (!confirm(`You are paying &#8369;${val.toFixed(2)} which is less than the balance of &#8369;${balance.toFixed(2)}. This will mark the payment as partial. Continue?`)) {
                e.preventDefault(); return;
            }
        }
        const btn = form.querySelector('#submitBtn');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        btn.disabled = true;
    });
});
</script>
@endsection
