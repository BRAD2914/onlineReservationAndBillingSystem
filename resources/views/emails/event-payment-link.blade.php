@php $subtitle = 'Function Hall Booking Confirmed'; $subject = 'Complete Your Payment — Casa Rafael'; @endphp
@include('emails.partials.header')

      <tr>
        <td style="padding:32px;">
          <p style="color:#344767;font-size:15px;margin:0 0 16px;">Hi <strong>{{ $guestName }}</strong>,</p>
          <p style="color:#67748e;font-size:13px;line-height:1.7;margin:0 0 24px;">
            Your function hall booking has been <strong style="color:#2d7a4f;">confirmed</strong> by our team.
            To secure your reservation, please complete your payment at your earliest convenience.
          </p>

          <table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f9f4;border:1.5px solid #c8e6d4;border-radius:10px;margin-bottom:24px;">
            <tr>
              <td style="padding:20px;">
                <p style="margin:0 0 14px;font-size:11px;font-weight:700;color:#2d7a4f;text-transform:uppercase;letter-spacing:.8px;">Booking Summary</p>
                <table width="100%" cellpadding="5" cellspacing="0" style="font-size:13px;">
                  <tr>
                    <td style="color:#888;width:140px;">Booking #</td>
                    <td style="font-weight:600;color:#344767;">{{ $booking->id }}</td>
                  </tr>
                  <tr>
                    <td style="color:#888;">Room</td>
                    <td style="font-weight:600;color:#344767;">Function Hall — Room {{ $booking->room_number }}</td>
                  </tr>
                  <tr>
                    <td style="color:#888;">Event Date</td>
                    <td style="font-weight:600;color:#344767;">{{ $eventDate }}</td>
                  </tr>
                  <tr>
                    <td style="color:#888;">Amount Due</td>
                    <td style="font-weight:800;color:#1a5c38;font-size:16px;">{{ $total }}</td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>

          <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
            <tr>
              <td align="center">
                <a href="{{ $payUrl }}" style="display:inline-block;background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;text-decoration:none;padding:14px 36px;border-radius:8px;font-size:15px;font-weight:700;letter-spacing:.3px;">
                  💳 Complete Payment
                </a>
              </td>
            </tr>
            <tr>
              <td align="center" style="padding-top:8px;">
                <p style="margin:0;font-size:11px;color:#aaa;">Or copy this link: <a href="{{ $payUrl }}" style="color:#2d7a4f;word-break:break-all;">{{ $payUrl }}</a></p>
              </td>
            </tr>
          </table>

          <p style="margin:0;font-size:12px;color:#888;line-height:1.6;">
            Best regards,<br>
            <strong style="color:#1a5c38;">The Casa Rafael Team</strong>
          </p>
        </td>
      </tr>

@include('emails.partials.footer')
