@php $subtitle = 'Cancellation Request — Action Required'; $subject = 'Cancellation Request — Casa Rafael'; @endphp
@include('emails.partials.header')
      <tr>
        <td style="padding:28px;">
          <p style="margin:0 0 20px;font-size:14px;color:#555;line-height:1.6;">
            A guest has requested to cancel their booking. Please review and take action.
          </p>

          <table width="100%" cellpadding="6" cellspacing="0" style="font-size:13px;border:1px solid #e0e6ea;border-radius:8px;overflow:hidden;margin-bottom:20px;">
            <tr style="background:#f8fafb;">
              <td style="padding:10px 14px;color:#888;">Booking Reference</td>
              <td style="padding:10px 14px;text-align:right;font-weight:700;color:#1a1a2e;">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
              <td style="padding:10px 14px;color:#888;">Guest Name</td>
              <td style="padding:10px 14px;text-align:right;font-weight:600;color:#1a1a2e;">{{ $guest->first_name }} {{ $guest->last_name }}</td>
            </tr>
            <tr style="background:#f8fafb;">
              <td style="padding:10px 14px;color:#888;">Email</td>
              <td style="padding:10px 14px;text-align:right;font-weight:600;color:#1a1a2e;">{{ $guest->email }}</td>
            </tr>
            <tr>
              <td style="padding:10px 14px;color:#888;">Phone</td>
              <td style="padding:10px 14px;text-align:right;font-weight:600;color:#1a1a2e;">{{ $guest->phone ?? '—' }}</td>
            </tr>
            <tr style="background:#f8fafb;">
              <td style="padding:10px 14px;color:#888;">Room</td>
              <td style="padding:10px 14px;text-align:right;font-weight:600;color:#1a1a2e;">Room {{ $booking->room_number }}</td>
            </tr>
            <tr>
              <td style="padding:10px 14px;color:#888;">Check-in</td>
              <td style="padding:10px 14px;text-align:right;font-weight:600;color:#1a1a2e;">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</td>
            </tr>
            <tr style="background:#f8fafb;">
              <td style="padding:10px 14px;color:#888;">Check-out</td>
              <td style="padding:10px 14px;text-align:right;font-weight:600;color:#1a1a2e;">{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</td>
            </tr>
            <tr>
              <td style="padding:10px 14px;color:#888;">Current Status</td>
              <td style="padding:10px 14px;text-align:right;">
                <span style="background:#fff3cd;color:#856404;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase;">{{ ucfirst($booking->status) }}</span>
              </td>
            </tr>
            <tr style="background:#fff8e1;">
              <td style="padding:10px 14px;color:#856404;font-weight:700;">Requested At</td>
              <td style="padding:10px 14px;text-align:right;font-weight:700;color:#856404;">{{ now()->format('M d, Y g:i A') }}</td>
            </tr>
          </table>

          <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
            <tr>
              <td align="center">
                <a href="{{ url('/bookings/' . $booking->id) }}"
                   style="display:inline-block;background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;text-decoration:none;padding:12px 32px;border-radius:8px;font-size:13px;font-weight:700;">
                  View Booking &amp; Take Action
                </a>
              </td>
            </tr>
          </table>

          <p style="margin:0;font-size:12px;color:#aaa;line-height:1.6;">
            Please contact the guest to confirm the cancellation or discuss alternatives before processing.<br><br>
            — Casa Rafael System
          </p>
        </td>
      </tr>
@include('emails.partials.footer')
