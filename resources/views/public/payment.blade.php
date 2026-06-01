<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Complete Payment — Casa Rafael</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Inter',sans-serif;background:#f5f6f8;color:#1a1a2e;min-height:100vh;}
a{text-decoration:none;}

.topbar{background:#0d3d22;color:rgba(255,255,255,.75);font-size:11px;padding:7px 0;text-align:center;}
.navbar{background:#fff;border-bottom:1px solid #e8ecf0;padding:0 28px;}
.nav-inner{max-width:960px;margin:0 auto;display:flex;align-items:center;height:58px;gap:10px;}
.nav-logo{display:flex;align-items:center;gap:9px;}
.nav-logo-box{width:34px;height:34px;background:linear-gradient(135deg,#2d7a4f,#1a5c38);border-radius:7px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:15px;}
.nav-logo-text{font-size:13px;font-weight:800;color:#1a5c38;line-height:1.2;}
.nav-logo-sub{font-size:10px;color:#999;display:block;font-weight:400;}
.nav-right{margin-left:auto;}
.btn-back-home{color:#2d7a4f;border:1.5px solid #2d7a4f;padding:6px 14px;border-radius:6px;font-size:12px;font-weight:600;transition:all .18s;}
.btn-back-home:hover{background:#2d7a4f;color:#fff;}

.page{max-width:960px;margin:36px auto;padding:0 24px 60px;display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start;}

/* Left — payment form */
.pay-card{background:#fff;border-radius:12px;border:1.5px solid #e8ecf0;overflow:hidden;}
.pay-card-head{background:linear-gradient(135deg,#0d3d22,#2d7a4f);padding:22px 24px;}
.pay-card-head h2{color:#fff;font-size:17px;font-weight:700;margin-bottom:3px;}
.pay-card-head p{color:rgba(255,255,255,.72);font-size:12px;}
.pay-card-body{padding:24px;}

.alert{padding:12px 16px;border-radius:8px;margin-bottom:18px;font-size:13px;display:flex;align-items:flex-start;gap:8px;}
.alert-success{background:#e8f5ee;color:#1a5c38;border-left:3px solid #2d7a4f;}
.alert-danger{background:#fff0f0;color:#7a1a1a;border-left:3px solid #e53e3e;}

.fgroup{display:flex;flex-direction:column;gap:5px;margin-bottom:14px;}
.flabel{font-size:10px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.7px;}
.finput{width:100%;padding:11px 13px;border:1.5px solid #e0e4ea;border-radius:8px;font-size:13px;font-weight:500;color:#1a1a2e;background:#fff;font-family:'Inter',sans-serif;transition:border-color .18s;}
.finput:focus{outline:none;border-color:#2d7a4f;box-shadow:0 0 0 3px rgba(45,122,79,.1);}
.finput::placeholder{color:#c0c4cc;font-weight:400;}
select.finput{cursor:pointer;}

.min-due-note{background:#fff8e1;border:1px solid #ffe082;border-radius:8px;padding:11px 14px;font-size:12px;color:#856404;margin-bottom:16px;display:flex;align-items:center;gap:7px;}
.min-due-note i{font-size:14px;}

.upload-area{border:2px dashed #c8e6d4;border-radius:10px;padding:28px 20px;text-align:center;cursor:pointer;transition:border-color .18s,background .18s;position:relative;margin-bottom:14px;}
.upload-area:hover,.upload-area.dragover{border-color:#2d7a4f;background:#f0f9f4;}
.upload-area i{font-size:32px;color:#c8e6d4;margin-bottom:10px;display:block;}
.upload-area p{font-size:13px;color:#888;margin-bottom:4px;}
.upload-area small{font-size:11px;color:#bbb;}
.upload-area input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;}
.upload-preview{display:none;margin-bottom:14px;border-radius:8px;overflow:hidden;border:1.5px solid #c8e6d4;}
.upload-preview img{width:100%;max-height:200px;object-fit:cover;display:block;}
.upload-preview-name{padding:8px 12px;font-size:12px;color:#555;background:#f0f9f4;display:flex;align-items:center;gap:6px;}

/* Payment detail card */
.pay-detail-card{margin-bottom:12px;}
.pay-detail-inner{display:flex;align-items:flex-start;gap:14px;background:#f0f9f4;border:1.5px solid #c8e6d4;border-radius:10px;padding:14px 16px;}
.pay-detail-icon{width:38px;height:38px;background:linear-gradient(135deg,#2d7a4f,#1a5c38);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;flex-shrink:0;}
.pay-detail-info{flex:1;min-width:0;}
.pay-detail-label{font-size:12px;font-weight:700;color:#1a5c38;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;}
.pay-detail-row{display:flex;justify-content:space-between;align-items:center;font-size:12px;padding:3px 0;border-bottom:1px solid rgba(200,230,212,.5);}
.pay-detail-row:last-child{border-bottom:none;}
.pay-detail-row span{color:#888;}
.pay-detail-row strong{color:#1a1a2e;font-family:monospace;font-size:13px;}
.pay-detail-qr{flex-shrink:0;}
.pay-detail-qr img{width:80px;height:80px;object-fit:contain;border-radius:7px;border:1.5px solid #c8e6d4;}

.btn-pay{width:100%;padding:13px;background:#2d7a4f;color:#fff;border:none;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;transition:background .18s;display:flex;align-items:center;justify-content:center;gap:8px;}
.btn-pay:hover{background:#1a5c38;}
.btn-pay:disabled{opacity:.5;cursor:not-allowed;}

/* Right — booking summary */
.summary-card{background:#fff;border-radius:12px;border:1.5px solid #e8ecf0;overflow:hidden;position:sticky;top:24px;}
.summary-head{background:#f0f9f4;border-bottom:1.5px solid #c8e6d4;padding:16px 20px;}
.summary-head h3{font-size:13px;font-weight:700;color:#1a5c38;text-transform:uppercase;letter-spacing:.6px;}
.summary-body{padding:18px 20px;}
.ref-num{font-size:22px;font-weight:800;color:#1a5c38;margin-bottom:16px;}
.s-row{display:flex;justify-content:space-between;align-items:flex-start;padding:6px 0;font-size:13px;border-bottom:1px solid #f0f2f5;}
.s-row:last-child{border-bottom:none;}
.s-row .label{color:#888;}
.s-row .value{font-weight:600;color:#1a1a2e;text-align:right;max-width:55%;}
.s-total{display:flex;justify-content:space-between;padding:12px 0 0;font-size:15px;font-weight:800;color:#1a5c38;border-top:2px solid #c8e6d4;margin-top:8px;}
.s-min{display:flex;justify-content:space-between;padding:8px 12px;background:#fff8e1;border-radius:7px;font-size:12px;font-weight:700;color:#856404;margin-top:10px;}

.paid-badge{background:#e8f5ee;border:1.5px solid #c8e6d4;border-radius:8px;padding:12px 16px;text-align:center;margin-top:14px;}
.paid-badge i{font-size:24px;color:#2d7a4f;display:block;margin-bottom:6px;}
.paid-badge p{font-size:12px;color:#1a5c38;font-weight:600;margin:0;}

@media(max-width:768px){
  .page{grid-template-columns:1fr;}
  .summary-card{position:static;}
}
</style>
</head>
<body>

<div class="topbar">Best rates guaranteed when you book directly &nbsp;|&nbsp; <a href="{{ route('guest.login') }}" style="color:#7ee8a2;font-weight:600;">Sign in</a> to manage your bookings</div>

<nav class="navbar">
  <div class="nav-inner">
    <a href="{{ route('public.booking.form') }}" class="nav-logo">
      <div class="nav-logo-box"><i class="fas fa-hotel"></i></div>
      <div><div class="nav-logo-text">Casa Rafael</div><span class="nav-logo-sub">Business Inn &amp; Events Place</span></div>
    </a>
    <div class="nav-right">
      <a href="{{ route('public.booking.form') }}" class="btn-back-home"><i class="fas fa-arrow-left"></i> Back to Home</a>
    </div>
  </div>
</nav>

<div class="page">

  <!-- Payment form -->
  <div>
    @if(session('success'))
      <div class="alert alert-success" style="margin-bottom:18px;"><i class="fas fa-check-circle" style="flex-shrink:0;margin-top:1px;"></i><div>{{ session('success') }}</div></div>
    @endif
    @if($errors->any())
      <div class="alert alert-danger" style="margin-bottom:18px;"><i class="fas fa-exclamation-circle" style="flex-shrink:0;margin-top:1px;"></i><div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>
    @endif

    <div class="pay-card">
      <div class="pay-card-head">
        <h2><i class="fas fa-credit-card"></i> &nbsp;{{ isset($isRejected) && $isRejected ? 'Resubmit Payment Proof' : 'Complete Your Payment' }}</h2>
        <p>{{ isset($isRejected) && $isRejected ? 'Your previous proof was rejected — please upload a new one' : 'Upload your proof of payment to confirm your booking' }}</p>
      </div>
      <div class="pay-card-body">

      @php
        $payments    = is_array($bill->payments) ? $bill->payments : [];
        $lastPayment = count($payments) ? end($payments) : null;
        $lastStatus  = $lastPayment['status'] ?? null;
        $isRejected  = $lastStatus === 'rejected';
        $isPending   = $lastStatus === 'pending';
        $isVerified  = collect($payments)->where('status','verified')->count() > 0
                       || $bill->payment_proof_status === 'verified';
        $balance     = max(0, $bill->total_amount - ($bill->paid_amount ?? 0));
      @endphp

      @if($isVerified && $balance <= 0)
        {{-- Fully paid --}}
        <div class="alert alert-success">
          <i class="fas fa-check-circle" style="flex-shrink:0;font-size:1.2rem;"></i>
          <div><strong>Payment Complete</strong><br><span style="font-size:12px;">Your payment has been verified and your booking is confirmed. Thank you!</span></div>
        </div>

      @elseif($isPending)
        {{-- Pending review --}}
        <div class="alert" style="background:#fff8e1;border-left:3px solid #ffc107;color:#856404;margin-bottom:18px;">
          <i class="fas fa-clock" style="flex-shrink:0;font-size:1.1rem;margin-top:1px;"></i>
          <div><strong>Payment Under Review</strong><br><span style="font-size:12px;">Your proof has been submitted and is being reviewed by our team. We'll notify you within 24 hours.</span></div>
        </div>

        {{-- Payment trail --}}
        @if(count($payments))
        <div style="margin-bottom:18px;">
          <div style="font-size:10px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.7px;margin-bottom:10px;">Payment History</div>
          @foreach($payments as $i => $p)
          @php $ps = $p['status'] ?? 'pending'; @endphp
          <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;border:1.5px solid {{ $ps==='verified'?'#c8e6d4':($ps==='rejected'?'#ffcdd2':'#ffe082') }};background:{{ $ps==='verified'?'#f0f9f4':($ps==='rejected'?'#fff5f5':'#fffbf0') }};margin-bottom:8px;">
            <div style="width:28px;height:28px;border-radius:50%;background:{{ $ps==='verified'?'#2d7a4f':($ps==='rejected'?'#e53e3e':'#ffc107') }};display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;flex-shrink:0;">{{ $i+1 }}</div>
            <div style="flex:1;min-width:0;">
              <div style="font-size:13px;font-weight:700;color:#1a1a2e;">₱{{ number_format($p['amount']??0,2) }}</div>
              <div style="font-size:11px;color:#888;">{{ ucfirst($p['payment_method']??'—') }} &middot; {{ $p['created_at'] ? \Carbon\Carbon::parse($p['created_at'])->format('M d, Y g:i A') : '—' }}</div>
            </div>
            <span style="font-size:10px;font-weight:700;padding:2px 9px;border-radius:20px;text-transform:uppercase;background:{{ $ps==='verified'?'#e8f5ee':($ps==='rejected'?'#fff0f0':'#fff8e1') }};color:{{ $ps==='verified'?'#1a5c38':($ps==='rejected'?'#7a1a1a':'#856404') }};">{{ ucfirst($ps) }}</span>
          </div>
          @endforeach
        </div>
        @endif

      @else
        {{-- Rejection notice (if last was rejected) --}}
        @if($isRejected)
        <div style="background:#fff5f5;border:1.5px solid #ffcdd2;border-radius:10px;padding:16px 18px;margin-bottom:18px;">
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
            <i class="fas fa-times-circle" style="color:#e53e3e;font-size:16px;"></i>
            <strong style="font-size:13px;color:#c62828;">Payment Proof Rejected</strong>
          </div>
          @if(!empty($lastPayment['notes']))
          <div style="font-size:12px;color:#7a1a1a;background:#fff;border-left:3px solid #e53e3e;border-radius:4px;padding:8px 12px;margin-bottom:10px;">
            <strong>Staff note:</strong> {{ $lastPayment['notes'] }}
          </div>
          @endif
          <p style="font-size:12px;color:#555;margin:0;line-height:1.6;">Please submit a new proof that clearly shows the <strong>transaction reference number</strong>, <strong>amount</strong>, <strong>date &amp; time</strong>, and <strong>recipient account</strong>.</p>
        </div>

        {{-- Previous attempts --}}
        @if(count($payments) > 1)
        <div style="margin-bottom:18px;">
          <div style="font-size:10px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.7px;margin-bottom:8px;">Previous Attempts</div>
          @foreach($payments as $i => $p)
          @php $ps = $p['status'] ?? 'pending'; @endphp
          <div style="display:flex;align-items:center;gap:10px;padding:9px 13px;border-radius:8px;border:1px solid #f0f2f5;background:#fafbfc;margin-bottom:6px;">
            <div style="width:24px;height:24px;border-radius:50%;background:{{ $ps==='verified'?'#2d7a4f':($ps==='rejected'?'#e53e3e':'#ffc107') }};display:flex;align-items:center;justify-content:center;color:#fff;font-size:10px;flex-shrink:0;">{{ $i+1 }}</div>
            <div style="flex:1;font-size:12px;color:#555;">₱{{ number_format($p['amount']??0,2) }} &middot; {{ ucfirst($p['payment_method']??'—') }}</div>
            <span style="font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;text-transform:uppercase;background:{{ $ps==='verified'?'#e8f5ee':($ps==='rejected'?'#fff0f0':'#fff8e1') }};color:{{ $ps==='verified'?'#1a5c38':($ps==='rejected'?'#7a1a1a':'#856404') }};">{{ ucfirst($ps) }}</span>
          </div>
          @endforeach
        </div>
        @endif
        @endif

        {{-- Minimum due note --}}
        @php
            $balance = max(0, $bill->total_amount - ($bill->paid_amount ?? 0));
            $minimumDue = min(round($balance * 0.20, 2), $balance);
        @endphp
        <div class="min-due-note">
          <i class="fas fa-info-circle"></i>
          @if($isRejected)
            Resubmit at least <strong>&nbsp;₱{{ number_format($minimumDue, 2) }}&nbsp;</strong> (20% of balance due ₱{{ number_format($balance, 2) }})
          @else
            Minimum payment required: <strong>&nbsp;₱{{ number_format($minimumDue, 2) }}&nbsp;</strong> (20% of balance due ₱{{ number_format($balance, 2) }})
          @endif
        </div>

        <form method="POST" action="{{ route('public.payment.upload', $bill->id) }}" enctype="multipart/form-data" id="payForm">
          @csrf

          <div class="fgroup">
            <label class="flabel">Payment Method</label>
            <select name="payment_method" class="finput" id="payMethodSelect" onchange="showPaymentDetails(this.value)" required>
              <option value="">Select payment method</option>
              @forelse($paymentSettings as $ps)
                <option value="{{ $ps->payment_method }}" data-id="{{ $ps->id }}">
                  {{ ucwords(str_replace('_', ' ', $ps->payment_method)) }}
                  @if($ps->account_name) — {{ $ps->account_name }}@endif
                </option>
              @empty
                <option value="GCash">GCash</option>
                <option value="Maya">Maya</option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Cash Deposit">Cash Deposit</option>
              @endforelse
            </select>
          </div>

          {{-- Payment details panel --}}
          @if($paymentSettings->count())
          <div id="payDetailWrap" style="display:none;margin-bottom:14px;">
            @foreach($paymentSettings as $ps)
            <div class="pay-detail-card" id="pd_{{ $ps->id }}" style="display:none;">
              <div class="pay-detail-inner">
                @php
                  $icon = match($ps->payment_method) {
                    'gcash'         => 'mobile-alt',
                    'paymaya'       => 'wallet',
                    'bank_transfer' => 'university',
                    default         => 'credit-card',
                  };
                @endphp
                <div class="pay-detail-icon"><i class="fas fa-{{ $icon }}"></i></div>
                <div class="pay-detail-info">
                  <div class="pay-detail-label">{{ ucwords(str_replace('_', ' ', $ps->payment_method)) }}</div>
                  @if($ps->account_name)
                  <div class="pay-detail-row"><span>Account Name</span><strong>{{ $ps->account_name }}</strong></div>
                  @endif
                  @if($ps->account_number)
                  <div class="pay-detail-row"><span>Account Number</span><strong>{{ $ps->account_number }}</strong></div>
                  @endif
                  @if($ps->bank_name)
                  <div class="pay-detail-row"><span>Bank</span><strong>{{ $ps->bank_name }}</strong></div>
                  @endif
                  @if($ps->mobile_number)
                  <div class="pay-detail-row"><span>Mobile Number</span><strong>{{ $ps->mobile_number }}</strong></div>
                  @endif
                </div>
                @if($ps->qr_code)
                <div class="pay-detail-qr">
                  <img src="{{ asset('storage/' . $ps->qr_code) }}" alt="QR Code">
                  <div style="font-size:10px;color:#aaa;margin-top:4px;text-align:center;">Scan to pay</div>
                </div>
                @endif
              </div>
            </div>
            @endforeach
          </div>
          @endif

          <div class="fgroup">
            <label class="flabel">Amount Paid (₱)</label>
            <input type="number" name="amount_paid" class="finput" id="amountInput"
                   placeholder="e.g. {{ number_format($minimumDue, 2) }}"
                   min="{{ $minimumDue }}" max="{{ $balance }}"
                   step="0.01" required
                   oninput="capAmount(this, {{ $balance }})">
            <div style="font-size:11px;color:#888;margin-top:4px;">
                Min: <strong>₱{{ number_format($minimumDue, 2) }}</strong> &nbsp;·&nbsp; Max: <strong>₱{{ number_format($balance, 2) }}</strong> (balance due)
            </div>
          </div>

          <div class="fgroup">
            <label class="flabel">Proof of Payment</label>
            <div class="upload-area" id="uploadArea">
              <i class="fas fa-cloud-upload-alt"></i>
              <p>Click or drag &amp; drop your screenshot / receipt here</p>
              <small>JPEG, PNG, GIF — max 5MB</small>
              <input type="file" name="payment_proof" accept="image/*" id="proofInput" required>
            </div>
            <div class="upload-preview" id="uploadPreview">
              <img id="previewImg" src="" alt="Payment proof preview">
              <div class="upload-preview-name"><i class="fas fa-image" style="color:#2d7a4f;"></i><span id="previewName"></span></div>
            </div>
          </div>

          @if(!request()->cookie('payment_terms_accepted'))
          <div style="background:#f8f9fa;border:1.5px solid #e2e8f0;border-radius:10px;padding:14px 16px;margin-bottom:14px;">
            <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:12px;color:#555;line-height:1.6;">
              <input type="checkbox" name="agree_terms" id="agreeTerms" value="1" required
                     style="margin-top:2px;width:16px;height:16px;accent-color:#2d7a4f;flex-shrink:0;">
              <span>
                I have read and agree to the <strong>Payment Terms &amp; Conditions</strong>:
                the minimum payment required is 20% of the balance due to confirm the booking;
                <strong>reservations are on a first-pay, first-served basis</strong> — your booking is only confirmed once payment is verified;
                payment proof must be submitted within 3 days before check-in or the booking will be automatically cancelled;
                all payments are non-refundable unless otherwise stated;
                Casa Rafael reserves the right to cancel unverified bookings.
              </span>
            </label>
          </div>
          @endif

          <button type="submit" class="btn-pay" id="submitBtn"
                  style="{{ $isRejected ? 'background:#2d7a4f;' : '' }}">
            <i class="fas fa-paper-plane"></i>
            {{ $isRejected ? 'Resubmit Payment Proof' : 'Submit Payment Proof' }}
          </button>
        </form>

      @endif
      </div>
    </div>
  </div>

  <!-- Booking summary -->
  <div class="summary-card">
    <div class="summary-head"><h3><i class="fas fa-receipt"></i> &nbsp;Booking Summary</h3></div>
    <div class="summary-body">
      <div class="ref-num">#{{ str_pad($bill->booking->id, 6, '0', STR_PAD_LEFT) }}</div>
      <div class="s-row"><span class="label">Guest</span><span class="value">{{ $bill->booking->guest_name }}</span></div>
      <div class="s-row"><span class="label">Room</span><span class="value">Room {{ $bill->booking->room_number }}</span></div>
      <div class="s-row"><span class="label">Check-in</span><span class="value">{{ \Carbon\Carbon::parse($bill->booking->check_in)->format('M d, Y') }}</span></div>
      <div class="s-row"><span class="label">Check-out</span><span class="value">{{ \Carbon\Carbon::parse($bill->booking->check_out)->format('M d, Y') }}</span></div>
      @php $nights = \Carbon\Carbon::parse($bill->booking->check_in)->diffInDays(\Carbon\Carbon::parse($bill->booking->check_out)); @endphp
      <div class="s-row"><span class="label">Duration</span><span class="value">{{ $nights }} night{{ $nights != 1 ? 's' : '' }}</span></div>
      <div class="s-row"><span class="label">Room Rate</span><span class="value">₱{{ number_format($bill->booking->room_rate, 2) }}/night</span></div>

      {{-- Live breakdown --}}
      <div class="s-row"><span class="label">Room Charges</span><span class="value" id="liveRoomCharges">₱{{ number_format($bill->room_charges, 2) }}</span></div>
      <div class="s-row" style="font-size:11px;"><span class="label" style="font-style:italic;color:#bbb;">VAT 12% (included)</span><span class="value" style="color:#bbb;" id="liveTax">₱{{ number_format($bill->tax, 2) }}</span></div>
      <div class="s-total"><span>Total</span><span id="liveTotal">₱{{ number_format($bill->total_amount, 2) }}</span></div>

      {{-- Payment trail (live) --}}
      <div id="liveTrail" style="margin-top:12px;"></div>

      {{-- Balance --}}
      <div id="liveBalanceWrap" style="margin-top:10px;">
        <div class="s-min" id="liveMinDue" style="display:{{ $bill->paid_amount > 0 ? 'none' : 'flex' }};">
          <span>Minimum Due (20%)</span><span>₱{{ number_format($minimumDue, 2) }}</span>
        </div>
        <div id="livePaidRow" style="display:{{ $bill->paid_amount > 0 ? 'flex' : 'none' }};justify-content:space-between;padding:6px 0;font-size:13px;border-bottom:1px solid #f0f2f5;">
          <span style="color:#888;">Total Paid</span>
          <span style="font-weight:700;color:#2d7a4f;" id="livePaid">₱{{ number_format($bill->paid_amount ?? 0, 2) }}</span>
        </div>
        <div id="liveBalanceRow" style="display:{{ $bill->paid_amount > 0 ? 'flex' : 'none' }};justify-content:space-between;padding:10px 0 0;font-size:15px;font-weight:800;">
          <span style="color:#e53e3e;">Balance Due</span>
          <span style="color:#e53e3e;" id="liveBalance">₱{{ number_format(max(0,$bill->total_amount-($bill->paid_amount??0)), 2) }}</span>
        </div>
      </div>

      {{-- Live status badge --}}
      <div id="liveStatusWrap" style="margin-top:12px;text-align:center;">
        <span id="liveStatusBadge" style="display:inline-block;padding:5px 16px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase;
          background:{{ $bill->payment_status==='paid'?'#e8f5ee':($bill->payment_status==='partial'?'#fff8e1':'#fff0f0') }};
          color:{{ $bill->payment_status==='paid'?'#1a5c38':($bill->payment_status==='partial'?'#856404':'#7a1a1a') }};">
          {{ ucfirst($bill->payment_status) }}
        </span>
        <div id="liveLastUpdated" style="font-size:10px;color:#bbb;margin-top:4px;"></div>
      </div>
    </div>
  </div>

</div>

<script>
const input = document.getElementById('proofInput');
const area  = document.getElementById('uploadArea');
const preview = document.getElementById('uploadPreview');
const img   = document.getElementById('previewImg');
const name  = document.getElementById('previewName');

input.addEventListener('change', function () {
  if (this.files && this.files[0]) {
    const file = this.files[0];
    const reader = new FileReader();
    reader.onload = e => { img.src = e.target.result; };
    reader.readAsDataURL(file);
    name.textContent = file.name;
    preview.style.display = 'block';
  }
});

area.addEventListener('dragover', e => { e.preventDefault(); area.classList.add('dragover'); });
area.addEventListener('dragleave', () => area.classList.remove('dragover'));
area.addEventListener('drop', e => {
  e.preventDefault();
  area.classList.remove('dragover');
  if (e.dataTransfer.files.length) {
    input.files = e.dataTransfer.files;
    input.dispatchEvent(new Event('change'));
  }
});

document.getElementById('payForm') && document.getElementById('payForm').addEventListener('submit', function () {
  const btn = document.getElementById('submitBtn');
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
});

function showPaymentDetails(val) {
  document.getElementById('payDetailWrap') && (document.getElementById('payDetailWrap').style.display = 'none');
  document.querySelectorAll('.pay-detail-card').forEach(el => el.style.display = 'none');
  if (!val) return;
  const sel = document.getElementById('payMethodSelect');
  const opt = sel ? sel.options[sel.selectedIndex] : null;
  const id  = opt ? opt.getAttribute('data-id') : null;
  if (id && document.getElementById('pd_' + id)) {
    document.getElementById('payDetailWrap').style.display = 'block';
    document.getElementById('pd_' + id).style.display = 'block';
  }
}

// Cap amount to balance due
function capAmount(input, max) {
    const val = parseFloat(input.value);
    if (!isNaN(val) && val > max) {
        input.value = max.toFixed(2);
    }
}

// Real-time payment status polling 
const STATUS_URL = '{{ route('public.payment.status', $bill->id) }}';
const php = n => '₱' + Number(n).toLocaleString('en-PH', {minimumFractionDigits:2, maximumFractionDigits:2});
const statusColors = {
  paid:    {bg:'#e8f5ee', color:'#1a5c38'},
  partial: {bg:'#fff8e1', color:'#856404'},
  unpaid:  {bg:'#fff0f0', color:'#7a1a1a'},
};

function renderTrail(payments) {
  if (!payments || !payments.length) return '';
  let html = '<div style="font-size:10px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.6px;margin-bottom:8px;">Payment History</div>';
  payments.forEach((p, i) => {
    const s = p.status || 'pending';
    const border = s==='verified'?'#c8e6d4':s==='rejected'?'#ffcdd2':'#ffe082';
    const bg     = s==='verified'?'#f0f9f4':s==='rejected'?'#fff5f5':'#fffbf0';
    const dot    = s==='verified'?'#2d7a4f':s==='rejected'?'#e53e3e':'#ffc107';
    const badge  = s==='verified'?{bg:'#e8f5ee',c:'#1a5c38'}:s==='rejected'?{bg:'#fff0f0',c:'#7a1a1a'}:{bg:'#fff8e1',c:'#856404'};
    const date   = p.created_at ? new Date(p.created_at).toLocaleString('en-PH',{month:'short',day:'numeric',year:'numeric',hour:'numeric',minute:'2-digit'}) : '—';
    html += `<div style="display:flex;align-items:center;gap:8px;padding:9px 12px;border-radius:8px;border:1.5px solid ${border};background:${bg};margin-bottom:6px;">
      <div style="width:24px;height:24px;border-radius:50%;background:${dot};display:flex;align-items:center;justify-content:center;color:#fff;font-size:10px;flex-shrink:0;font-weight:700;">${i+1}</div>
      <div style="flex:1;min-width:0;">
        <div style="font-size:12px;font-weight:700;color:#1a1a2e;">${php(p.amount)}</div>
        <div style="font-size:10px;color:#888;">${p.payment_method} &middot; ${date}</div>
        ${p.notes ? `<div style="font-size:10px;color:#aaa;font-style:italic;">${p.notes}</div>` : ''}
      </div>
      <span style="font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;text-transform:uppercase;background:${badge.bg};color:${badge.c};">${s}</span>
    </div>`;
  });
  return html;
}

function applyStatus(data) {
  // Trail
  document.getElementById('liveTrail').innerHTML = renderTrail(data.payments);

  // Paid / balance rows
  const hasPaid = data.paid_amount > 0;
  document.getElementById('liveMinDue').style.display    = hasPaid ? 'none' : 'flex';
  document.getElementById('livePaidRow').style.display   = hasPaid ? 'flex' : 'none';
  document.getElementById('liveBalanceRow').style.display= hasPaid ? 'flex' : 'none';
  document.getElementById('livePaid').textContent    = php(data.paid_amount);
  document.getElementById('liveBalance').textContent = php(data.balance);

  // Status badge
  const s = data.payment_status;
  const c = statusColors[s] || statusColors.unpaid;
  const badge = document.getElementById('liveStatusBadge');
  badge.textContent = s.charAt(0).toUpperCase() + s.slice(1);
  badge.style.background = c.bg;
  badge.style.color = c.color;

  // Last updated
  document.getElementById('liveLastUpdated').textContent =
    'Updated ' + new Date().toLocaleTimeString('en-PH', {hour:'numeric',minute:'2-digit',second:'2-digit'});

  // If fully paid, reload page to show confirmed state
  if (s === 'paid' && data.balance <= 0) {
    setTimeout(() => location.reload(), 2000);
  }
}

// Poll every 8 seconds
(function poll() {
  fetch(STATUS_URL, {cache:'no-store'})
    .then(r => r.ok ? r.json() : null)
    .then(d => { if (d) applyStatus(d); })
    .catch(() => {})
    .finally(() => setTimeout(poll, 8000));
})();
</script>
</body>
</html>
