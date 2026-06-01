@php $subtitle = 'Your Bill Has Been Updated'; $subject = 'Bill Updated — Casa Rafael'; @endphp
@include('emails.partials.header')

      {{-- Title bar --}}
      <tr>
        <td style="background:#fff8e1;border-bottom:2px solid #ffe082;padding:14px 28px;text-align:center;">
          <p style="margin:0;font-size:13px;font-weight:700;color:#856404;text-transform:uppercase;letter-spacing:.8px;">⚠️ Your Bill Has Been Updated</p>
        </td>
      </tr>

      {{-- Body --}}
      <tr>
        <td style="padding:28px;">
          <p style="margin:0 0 6px;font-size:15px;color:#1a1a2e;">Dear <strong>{{ $guest->first_name }}</strong>,</p>
          <p style="margin:0 0 22px;font-size:13px;color:#666;line-height:1.6;">
            A new service charge has been added to your bill for Booking
            <strong>#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</strong>.
            Please review the updated breakdown below.
          </p>

          {{-- Bill breakdown --}}
          <table width="100%" cellpadding="6" cellspacing="0" style="font-size:13px;border:1px solid #e0e6ea;border-radius:8px;overflow:hidden;margin-bottom:20px;">
            <tr style="background:#f8fafb;">
              <td style="padding:10px 14px;color:#555;">Room Charges</td>
              <td style="padding:10px 14px;text-align:right;font-weight:600;color:#1a1a2e;">₱{{ number_format($bill->room_charges, 2) }}</td>
            </tr>
            @if($bill->tax > 0)
            <tr>
              <td style="padding:8px 14px;color:#aaa;font-style:italic;font-size:11px;">VAT 12% (included)</td>
              <td style="padding:8px 14px;text-align:right;color:#aaa;font-size:11px;">₱{{ number_format($bill->tax, 2) }}</td>
            </tr>
            @endif
            @php $chargesArr = is_array($bill->charges) ? $bill->charges : []; @endphp
            @foreach($chargesArr as $c)
              @if(($c['category'] ?? '') !== 'room' && ($c['category'] ?? '') !== 'tax')
              <tr style="background:#fffbf0;">
                <td style="padding:10px 14px;color:#555;">
                  {{ $c['description'] ?? '' }}
                  <span style="font-size:10px;color:#aaa;margin-left:6px;">{{ ucfirst($c['category'] ?? '') }}</span>
                </td>
                <td style="padding:10px 14px;text-align:right;font-weight:600;color:#856404;">₱{{ number_format($c['amount'] ?? 0, 2) }}</td>
              </tr>
              @endif
            @endforeach
            <tr style="background:#f0f9f4;border-top:2px solid #c8e6d4;">
              <td style="padding:12px 14px;color:#1a5c38;font-weight:700;font-size:14px;">Total Amount</td>
              <td style="padding:12px 14px;text-align:right;color:#1a5c38;font-weight:800;font-size:16px;">₱{{ number_format($bill->total_amount, 2) }}</td>
            </tr>
            @if($bill->paid_amount > 0)
            <tr>
              <td style="padding:10px 14px;color:#555;">Amount Paid (Verified)</td>
              <td style="padding:10px 14px;text-align:right;font-weight:600;color:#2d7a4f;">₱{{ number_format($bill->paid_amount, 2) }}</td>
            </tr>
            @endif
            @if($balance > 0)
            <tr style="background:#fff5f5;">
              <td style="padding:12px 14px;color:#e53e3e;font-weight:700;">Balance Due</td>
              <td style="padding:12px 14px;text-align:right;color:#e53e3e;font-weight:800;font-size:15px;">₱{{ number_format($balance, 2) }}</td>
            </tr>
            @endif
          </table>

          @if($balance > 0)
          {{-- Minimum due note --}}
          @php $emailMinDue = min(round($balance * 0.20, 2), $balance); @endphp
          <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
            <tr>
              <td style="background:#fff8e1;border:1px solid #ffe082;border-radius:8px;padding:11px 14px;font-size:12px;color:#856404;">
                <i>Minimum payment required: <strong>₱{{ number_format($emailMinDue, 2) }}</strong> (20% of balance due ₱{{ number_format($balance, 2) }})</i>
              </td>
            </tr>
          </table>

          {{-- Payment methods --}}
          @if($paymentSettings->count())
          <p style="margin:0 0 10px;font-size:12px;font-weight:700;color:#1a5c38;text-transform:uppercase;letter-spacing:.6px;">How to Pay</p>
          @foreach($paymentSettings as $ps)
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f9f4;border:1.5px solid #c8e6d4;border-radius:8px;margin-bottom:10px;">
            <tr>
              <td style="padding:12px 16px;">
                <p style="margin:0 0 6px;font-size:12px;font-weight:700;color:#1a5c38;text-transform:uppercase;">
                  {{ ucwords(str_replace('_', ' ', $ps->payment_method)) }}
                </p>
                @if($ps->account_name)
                <p style="margin:0 0 2px;font-size:12px;color:#555;">Account Name: <strong>{{ $ps->account_name }}</strong></p>
                @endif
                @if($ps->account_number)
                <p style="margin:0 0 2px;font-size:12px;color:#555;">Account Number: <strong style="font-family:monospace;">{{ $ps->account_number }}</strong></p>
                @endif
                @if($ps->mobile_number)
                <p style="margin:0;font-size:12px;color:#555;">Mobile: <strong style="font-family:monospace;">{{ $ps->mobile_number }}</strong></p>
                @endif
              </td>
              @if($ps->qr_code)
              <td style="padding:12px 16px;text-align:right;width:90px;">
                <img src="{{ asset('storage/' . $ps->qr_code) }}" style="width:70px;height:70px;object-fit:contain;border-radius:6px;border:1px solid #c8e6d4;">
              </td>
              @endif
            </tr>
          </table>
          @endforeach
          @endif

          {{-- Pay Now CTA --}}
          <table width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0;">
            <tr>
              <td align="center">
                <a href="{{ $paymentUrl }}"
                   style="display:inline-block;background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;text-decoration:none;padding:13px 36px;border-radius:8px;font-size:14px;font-weight:700;box-shadow:0 4px 14px rgba(45,122,79,.35);">
                  💳 Pay Now
                </a>
              </td>
            </tr>
            <tr>
              <td align="center" style="padding-top:6px;">
                <p style="margin:0;font-size:11px;color:#aaa;">Upload your proof of payment to confirm your booking.</p>
              </td>
            </tr>
          </table>
          @endif

          <p style="margin:0;font-size:12px;color:#888;line-height:1.6;">
            If you have questions, contact us at <strong>0943 063 0512</strong> or email us at <strong>casarafael.gensan@gmail.com</strong>.<br><br>
            Best regards,<br>
            <strong style="color:#1a5c38;">The Casa Rafael Team</strong>
          </p>
        </td>
      </tr>

@include('emails.partials.footer')
