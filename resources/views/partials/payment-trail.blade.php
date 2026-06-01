{{--
  Payment Trail Partial
  Variables:
    $bill       — Bill model
    $context    — 'admin' | 'guest' | 'email'
--}}
@php
    $payments = is_array($bill->payments) ? $bill->payments : [];
    $hasTrail  = count($payments) > 0;
@endphp

@if($hasTrail)

@if($context === 'email')
{{-- ── EMAIL VERSION ── plain-table, inline styles ────────────────── --}}
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
  <tr>
    <td style="background:#f0f9f4;border:1px solid #c8e6d4;border-radius:10px;padding:18px 20px;">
      <p style="margin:0 0 12px;font-size:11px;font-weight:700;color:#1a5c38;text-transform:uppercase;letter-spacing:.8px;">💳 Payment Trail</p>
      <table width="100%" cellpadding="0" cellspacing="0">
        @foreach($payments as $i => $p)
        @php
            $isVerified = ($p['status'] ?? '') === 'verified';
            $isRejected = ($p['status'] ?? '') === 'rejected';
            $date       = $p['created_at'] ?? null;
            $dateFmt    = $date ? \Carbon\Carbon::parse($date)->format('M d, Y g:i A') : '—';
        @endphp
        <tr style="{{ $i > 0 ? 'border-top:1px solid #c8e6d4;' : '' }}">
          <td style="padding:10px 0;vertical-align:top;">
            <div style="display:flex;align-items:flex-start;gap:10px;">
              <div style="width:28px;height:28px;border-radius:50%;background:{{ $isVerified ? '#2d7a4f' : ($isRejected ? '#e53e3e' : '#ffc107') }};display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;flex-shrink:0;font-weight:700;">{{ $i + 1 }}</div>
              <div style="flex:1;">
                <div style="font-size:13px;font-weight:700;color:#1a1a2e;">
                  ₱{{ number_format($p['amount'] ?? 0, 2) }}
                  <span style="display:inline-block;margin-left:6px;padding:1px 8px;border-radius:20px;font-size:10px;font-weight:700;background:{{ $isVerified ? '#e8f5ee' : ($isRejected ? '#fff0f0' : '#fff8e1') }};color:{{ $isVerified ? '#1a5c38' : ($isRejected ? '#7a1a1a' : '#856404') }};">{{ strtoupper($p['status'] ?? 'pending') }}</span>
                </div>
                <div style="font-size:11px;color:#888;margin-top:2px;">
                  {{ ucfirst($p['payment_method'] ?? '—') }} &nbsp;&middot;&nbsp; {{ $dateFmt }}
                </div>
                @if(!empty($p['notes']))
                <div style="font-size:11px;color:#aaa;margin-top:2px;font-style:italic;">{{ $p['notes'] }}</div>
                @endif
              </div>
              <div style="text-align:right;flex-shrink:0;font-size:12px;color:#888;">
                @if($isVerified && !empty($p['verified_at']))
                  <div>✓ {{ \Carbon\Carbon::parse($p['verified_at'])->format('M d, Y') }}</div>
                @endif
              </div>
            </div>
          </td>
        </tr>
        @endforeach
        <tr style="border-top:2px solid #c8e6d4;">
          <td style="padding:10px 0;">
            <div style="display:flex;justify-content:space-between;font-size:13px;font-weight:700;color:#1a5c38;">
              <span>Total Paid</span>
              <span>₱{{ number_format($bill->paid_amount ?? 0, 2) }}</span>
            </div>
            @if(($bill->total_amount - ($bill->paid_amount ?? 0)) > 0)
            <div style="display:flex;justify-content:space-between;font-size:12px;color:#e53e3e;margin-top:4px;">
              <span>Balance Due</span>
              <span>₱{{ number_format($bill->total_amount - ($bill->paid_amount ?? 0), 2) }}</span>
            </div>
            @endif
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>

@else
{{-- ── SCREEN VERSION (admin + guest) ────────────────────────────── --}}
<div style="margin-bottom:1.5rem;">
  <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:1rem;">
    <div style="width:30px;height:30px;background:linear-gradient(135deg,#2d7a4f,#1a5c38);border-radius:7px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;"><i class="fas fa-history"></i></div>
    <div style="font-size:.8rem;font-weight:700;color:#344767;text-transform:uppercase;letter-spacing:.6px;">Payment Trail</div>
  </div>

  <div style="position:relative;padding-left:24px;">
    {{-- vertical line --}}
    <div style="position:absolute;left:8px;top:0;bottom:0;width:2px;background:#e9ecef;border-radius:2px;"></div>

    @foreach($payments as $i => $p)
    @php
        $isVerified = ($p['status'] ?? '') === 'verified';
        $isRejected = ($p['status'] ?? '') === 'rejected';
        $isPending  = !$isVerified && !$isRejected;
        $dotColor   = $isVerified ? '#2d7a4f' : ($isRejected ? '#e53e3e' : '#ffc107');
        $date       = $p['created_at'] ?? null;
        $dateFmt    = $date ? \Carbon\Carbon::parse($date)->format('M d, Y \a\t g:i A') : '—';
        $verifiedAt = !empty($p['verified_at']) ? \Carbon\Carbon::parse($p['verified_at'])->format('M d, Y \a\t g:i A') : null;
    @endphp
    <div style="position:relative;margin-bottom:{{ $loop->last ? '0' : '1rem' }};padding:1rem 1.25rem;background:#fff;border:1.5px solid {{ $isVerified ? '#c8e6d4' : ($isRejected ? '#ffcdd2' : '#ffe082') }};border-radius:10px;">
      {{-- dot on timeline --}}
      <div style="position:absolute;left:-20px;top:1.1rem;width:12px;height:12px;border-radius:50%;background:{{ $dotColor }};border:2px solid #fff;box-shadow:0 0 0 2px {{ $dotColor }};"></div>

      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
        <div style="flex:1;min-width:0;">
          <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;margin-bottom:.35rem;">
            <span style="font-size:.95rem;font-weight:700;color:#344767;">₱{{ number_format($p['amount'] ?? 0, 2) }}</span>
            <span style="padding:2px 10px;border-radius:20px;font-size:.68rem;font-weight:700;text-transform:uppercase;background:{{ $isVerified ? '#e8f5ee' : ($isRejected ? '#fff0f0' : '#fff8e1') }};color:{{ $isVerified ? '#1a5c38' : ($isRejected ? '#7a1a1a' : '#856404') }};">
              @if($isVerified)<i class="fas fa-check-circle"></i>@elseif($isRejected)<i class="fas fa-times-circle"></i>@else<i class="fas fa-clock"></i>@endif
              {{ ucfirst($p['status'] ?? 'pending') }}
            </span>
            <span style="font-size:.72rem;color:#aaa;font-weight:600;background:#f5f5f5;padding:2px 8px;border-radius:20px;">{{ ucfirst($p['payment_method'] ?? '—') }}</span>
          </div>
          <div style="font-size:.76rem;color:#8392ab;">
            <i class="fas fa-calendar-alt" style="color:#2d7a4f;width:12px;"></i> Submitted: {{ $dateFmt }}
          </div>
          @if($verifiedAt)
          <div style="font-size:.76rem;color:#8392ab;margin-top:.2rem;">
            <i class="fas fa-user-check" style="color:#2d7a4f;width:12px;"></i> Verified: {{ $verifiedAt }}
          </div>
          @endif
          @if(!empty($p['notes']))
          <div style="font-size:.76rem;color:#aaa;margin-top:.25rem;font-style:italic;">
            <i class="fas fa-comment" style="width:12px;"></i> {{ $p['notes'] }}
          </div>
          @endif
        </div>
        <div style="text-align:right;flex-shrink:0;">
          <div style="font-size:.7rem;color:#aaa;font-weight:700;">Payment #{{ $i + 1 }}</div>
          @if($p['payment_proof'] ?? null)
          <a href="{{ asset('storage/payment_proofs/' . $p['payment_proof']) }}" target="_blank" style="display:inline-block;margin-top:.35rem;font-size:.7rem;color:#2d7a4f;font-weight:600;border:1px solid #c8e6d4;border-radius:5px;padding:2px 8px;text-decoration:none;"><i class="fas fa-image"></i> Proof</a>
          @endif
        </div>
      </div>
    </div>
    @endforeach

    {{-- summary row --}}
    <div style="margin-top:1rem;padding:.75rem 1rem;background:#f0f9f4;border:1.5px solid #c8e6d4;border-radius:8px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;">
      <div style="font-size:.8rem;color:#1a5c38;font-weight:700;"><i class="fas fa-coins"></i> Total Paid: ₱{{ number_format($bill->paid_amount ?? 0, 2) }}</div>
      @if(($bill->total_amount - ($bill->paid_amount ?? 0)) > 0.009)
      <div style="font-size:.8rem;color:#e53e3e;font-weight:700;"><i class="fas fa-exclamation-circle"></i> Balance: ₱{{ number_format($bill->total_amount - ($bill->paid_amount ?? 0), 2) }}</div>
      @else
      <div style="font-size:.8rem;color:#2d7a4f;font-weight:700;"><i class="fas fa-check-circle"></i> Fully Paid</div>
      @endif
    </div>
  </div>
</div>
@endif

@endif {{-- hasTrail --}}
