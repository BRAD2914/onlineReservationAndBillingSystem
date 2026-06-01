@php $subtitle = 'Booking Received — Pending Payment'; $subject = 'Booking Received — Casa Rafael'; @endphp
@include('emails.partials.header')

      {{-- Status banner --}}
      <tr>
        <td style="background:#f0f9f4;border-bottom:2px solid #c8e6d4;padding:14px 28px;text-align:center;">
          <p style="margin:0;font-size:13px;font-weight:700;color:#1a5c38;text-transform:uppercase;letter-spacing:.8px;">
            📋 Booking Received &nbsp;·&nbsp;
            <span style="background:#fff8e1;color:#856404;padding:2px 10px;border-radius:20px;font-size:11px;">⏳ Pending Payment</span>
          </p>
        </td>
      </tr>

      {{-- Body --}}
      <tr>
        <td style="padding:28px;">

          <p style="margin:0 0 6px;font-size:16px;color:#1a1a2e;">Dear <strong>{{ $guest->first_name }}</strong>,</p>
          <p style="margin:0 0 24px;font-size:14px;color:#666;line-height:1.6;">
            Your booking at Casa Rafael has been received and is currently <strong style="color:#856404;">pending</strong>.
            To confirm your reservation, please complete the minimum payment of
            <strong style="color:#1a5c38;">₱{{ number_format($minimumDue, 2) }}</strong> (20% of total).
            Bookings are confirmed on a <strong>first-pay, first-served basis</strong>.
          </p>

          {{-- Booking reference + status --}}
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafb;border:1px solid #e0e6ea;border-radius:10px;margin-bottom:20px;">
            <tr>
              <td style="padding:14px 20px;border-bottom:1px solid #e0e6ea;">
                <table width="100%" cellpadding="0" cellspacing="0">
                  <tr>
                    <td>
                      <p style="margin:0;font-size:11px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.7px;">Booking Reference</p>
                      <p style="margin:4px 0 0;font-size:20px;font-weight:800;color:#1a5c38;">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</p>
                    </td>
                    <td style="text-align:right;">
                      <span style="background:#fff8e1;color:#856404;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;">⏳ Pending</span>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
            <tr>
              <td style="padding:14px 20px;">
                <table width="100%" cellpadding="5" cellspacing="0" style="font-size:13px;">
                  <tr>
                    <td style="color:#888;width:45%;">Room Type</td>
                    <td style="color:#1a1a2e;font-weight:600;text-align:right;">{{ $booking->room_type }}</td>
                  </tr>
                  <tr>
                    <td style="color:#888;">Check-in</td>
                    <td style="color:#1a1a2e;font-weight:600;text-align:right;">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }} at 2:00 PM</td>
                  </tr>
                  <tr>
                    <td style="color:#888;">Check-out</td>
                    <td style="color:#1a1a2e;font-weight:600;text-align:right;">{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }} at 12:00 PM</td>
                  </tr>
                  <tr>
                    <td style="color:#888;">Duration</td>
                    <td style="color:#1a1a2e;font-weight:600;text-align:right;">{{ $nights }} night{{ $nights != 1 ? 's' : '' }}</td>
                  </tr>
                  <tr>
                    <td style="color:#888;">Room Assignment</td>
                    <td style="color:#856404;font-weight:600;text-align:right;">Assigned after payment</td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>

          {{-- Bill breakdown --}}
          <p style="margin:0 0 8px;font-size:11px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.7px;">Bill Breakdown</p>
          <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e0e6ea;border-radius:8px;overflow:hidden;margin-bottom:20px;font-size:13px;">
            <tr style="background:#f8fafb;">
              <td style="padding:10px 14px;color:#555;">Room Charges ({{ $nights }} night{{ $nights != 1 ? 's' : '' }} × ₱{{ number_format($booking->room_rate, 2) }})</td>
              <td style="padding:10px 14px;text-align:right;color:#1a1a2e;font-weight:600;">₱{{ number_format($bill->room_charges, 2) }}</td>
            </tr>
            <tr>
              <td style="padding:8px 14px;color:#aaa;font-size:12px;font-style:italic;">VAT 12% (included)</td>
              <td style="padding:8px 14px;text-align:right;color:#aaa;font-size:12px;">₱{{ number_format($bill->tax, 2) }}</td>
            </tr>
            @if(isset($addOns) && $addOns->count() > 0)
            @foreach($addOns as $addon)
            <tr style="background:#fafffe;">
              <td style="padding:8px 14px;color:#555;">
                <span style="font-size:10px;background:#e8f5e9;color:#2d7a4f;padding:1px 7px;border-radius:10px;margin-right:5px;">{{ ucfirst($addon['category'] ?? 'extra') }}</span>
                {{ $addon['description'] ?? '' }}
              </td>
              <td style="padding:8px 14px;text-align:right;color:#1a1a2e;font-weight:600;">₱{{ number_format($addon['amount'] ?? 0, 2) }}</td>
            </tr>
            @endforeach
            @endif
            <tr style="background:#f0f9f4;border-top:2px solid #c8e6d4;">
              <td style="padding:12px 14px;color:#1a5c38;font-weight:700;font-size:14px;">Total Amount</td>
              <td style="padding:12px 14px;text-align:right;color:#1a5c38;font-weight:800;font-size:16px;">₱{{ number_format($bill->total_amount, 2) }}</td>
            </tr>
            <tr style="background:#fff8e1;">
              <td style="padding:10px 14px;color:#856404;font-weight:700;">Minimum Due Now (20%)</td>
              <td style="padding:10px 14px;text-align:right;color:#856404;font-weight:800;">₱{{ number_format($minimumDue, 2) }}</td>
            </tr>
          </table>

          {{-- Pay Now button --}}
          <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
            <tr>
              <td align="center">
                <a href="{{ $paymentUrl }}" style="display:inline-block;background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;text-decoration:none;padding:14px 44px;border-radius:8px;font-size:15px;font-weight:700;letter-spacing:.3px;">
                  💳 Pay Now to Confirm Booking
                </a>
              </td>
            </tr>
            <tr>
              <td align="center" style="padding-top:8px;">
                <p style="margin:0;font-size:11px;color:#aaa;">This payment link is valid for 7 days.</p>
              </td>
            </tr>
          </table>

          {{-- New account + email verification (combined, first booking only) --}}
          @if($isNewGuest)
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#e8f5ee;border:1.5px solid #c8e6d4;border-radius:8px;margin-bottom:20px;">
            <tr>
              <td style="padding:16px 20px;">
                <p style="margin:0 0 8px;font-size:13px;font-weight:700;color:#1a5c38;">🎉 Your guest account has been created</p>
                <table cellpadding="3" cellspacing="0" style="font-size:13px;color:#555;">
                  <tr><td style="color:#888;width:120px;">Email</td><td><strong>{{ $guest->email }}</strong></td></tr>
                  <tr><td style="color:#888;">Password</td><td><strong>{{ $password }}</strong></td></tr>
                </table>
                <p style="margin:8px 0 0;font-size:12px;color:#888;">Please change your password after your first login.</p>
                @if(isset($verificationUrl) && $verificationUrl)
                <div style="margin-top:14px;padding-top:14px;border-top:1px solid #c8e6d4;">
                  <p style="margin:0 0 10px;font-size:13px;font-weight:700;color:#1a5c38;">✉️ Verify your email address</p>
                  <p style="margin:0 0 12px;font-size:12px;color:#666;line-height:1.6;">Click the button below to verify your email and activate your account.</p>
                  <a href="{{ $verificationUrl }}" style="display:inline-block;background:#2d7a4f;color:#fff;text-decoration:none;padding:10px 28px;border-radius:6px;font-size:13px;font-weight:700;">
                    ✓ Verify Email Address
                  </a>
                </div>
                @endif
              </td>
            </tr>
          </table>
          @endif

          {{-- Reminders --}}
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#fffbf0;border-left:3px solid #ffc107;border-radius:4px;margin-bottom:20px;">
            <tr>
              <td style="padding:14px 18px;">
                <p style="margin:0 0 8px;font-size:12px;font-weight:700;color:#856404;text-transform:uppercase;">Important Reminders</p>
                <ul style="margin:0;padding-left:18px;font-size:12px;color:#666;line-height:1.9;">
                  <li>Your booking is <strong>pending</strong> until payment is verified</li>
                  <li>Reservations are on a <strong>first-pay, first-served basis</strong></li>
                  <li>Bring a valid government-issued ID upon check-in</li>
                  <li>Check-in: 2:00 PM &nbsp;|&nbsp; Check-out: 12:00 PM</li>
                  <li>Remaining balance must be settled before or upon check-in</li>
                  <li>For cancellations, contact us at least 24 hours in advance</li>
                </ul>
              </td>
            </tr>
          </table>

          <p style="margin:0;font-size:13px;color:#888;line-height:1.6;">
            Questions? Reply to this email or call <strong>0943 063 0512</strong>.<br><br>
            Best regards,<br>
            <strong style="color:#1a5c38;">The Casa Rafael Team</strong>
          </p>
        </td>
      </tr>

@include('emails.partials.footer')
