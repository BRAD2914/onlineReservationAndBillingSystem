@php $subtitle = 'Booking Cancelled'; $subject = 'Booking Cancelled — Casa Rafael'; @endphp
@include('emails.partials.header')

      <tr>
        <td style="padding:28px;">
          <p style="color:#344767;font-size:15px;margin:0 0 16px;">Hi <strong>{{ $guest->first_name }}</strong>,</p>
          <p style="color:#67748e;font-size:14px;line-height:1.7;margin:0 0 24px;">
            We regret to inform you that your booking <strong>#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</strong> has been automatically cancelled because the payment was not received within 3 days before your check-in date.
          </p>

          <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8f9fa;border-radius:10px;padding:20px;margin-bottom:24px;">
            <tr>
              <td style="padding:20px;">
                <table width="100%" cellpadding="0" cellspacing="0">
                  <tr>
                    <td style="padding:8px 0;color:#8392ab;font-size:13px;width:40%;">Booking ID</td>
                    <td style="padding:8px 0;color:#344767;font-size:13px;font-weight:600;">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
                  </tr>
                  <tr>
                    <td style="padding:8px 0;color:#8392ab;font-size:13px;">Room</td>
                    <td style="padding:8px 0;color:#344767;font-size:13px;font-weight:600;">Room {{ $booking->room_number }}</td>
                  </tr>
                  <tr>
                    <td style="padding:8px 0;color:#8392ab;font-size:13px;">Check-in</td>
                    <td style="padding:8px 0;color:#344767;font-size:13px;font-weight:600;">{{ $booking->check_in->format('F j, Y') }}</td>
                  </tr>
                  <tr>
                    <td style="padding:8px 0;color:#8392ab;font-size:13px;">Status</td>
                    <td style="padding:8px 0;"><span style="background:#fee2e2;color:#dc3545;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700;">Cancelled</span></td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>

          <p style="color:#67748e;font-size:14px;line-height:1.7;margin:0 0 24px;">
            If you still wish to stay with us, please make a new booking and complete the payment promptly. We'd love to have you.
          </p>

          <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
            <tr>
              <td align="center">
                <a href="{{ route('public.booking.form') }}" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;padding:14px 32px;border-radius:8px;text-decoration:none;font-weight:600;font-size:14px;display:inline-block;">
                  Book Again
                </a>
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
