@php $subtitle = 'Payment Reminder'; $subject = 'Payment Reminder — Casa Rafael'; @endphp
@include('emails.partials.header')

      <tr>
        <td style="padding:32px;">
          <p style="color:#344767;font-size:15px;margin:0 0 16px;">Hi <strong>{{ $guest->first_name }}</strong>,</p>
          <p style="color:#67748e;font-size:14px;line-height:1.7;margin:0 0 8px;">
            Your check-in is in <strong>{{ $daysUntilCheckin }} day{{ $daysUntilCheckin != 1 ? 's' : '' }}</strong>.
            This is a friendly reminder that your booking has a pending payment.
            Please submit your payment proof as soon as possible to confirm your reservation.
          </p>

          @if($daysUntilCheckin <= 3)
          <table width="100%" cellpadding="0" cellspacing="0" style="margin:16px 0 24px;">
            <tr>
              <td style="background:#fff8e1;border:1.5px solid #ffe082;border-radius:10px;padding:14px 16px;font-size:13px;color:#856404;font-weight:600;">
                ⚠️ Your booking will be automatically cancelled if payment is not received before your check-in date.
              </td>
            </tr>
          </table>
          @endif

          <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8f9fa;border-radius:10px;margin-bottom:24px;">
            <tr>
              <td style="padding:20px;">
                <p style="margin:0 0 14px;font-size:11px;font-weight:700;color:#344767;text-transform:uppercase;letter-spacing:.05em;">Booking Details</p>
                <table width="100%" cellpadding="0" cellspacing="0" style="font-size:13px;">
                  <tr>
                    <td style="padding:8px 0;color:#8392ab;width:40%;">Booking ID</td>
                    <td style="padding:8px 0;color:#344767;font-weight:600;">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
                  </tr>
                  <tr>
                    <td style="padding:8px 0;color:#8392ab;">Room</td>
                    <td style="padding:8px 0;color:#344767;font-weight:600;">Room {{ $booking->room_number }}</td>
                  </tr>
                  <tr>
                    <td style="padding:8px 0;color:#8392ab;">Check-in</td>
                    <td style="padding:8px 0;color:#344767;font-weight:600;">{{ $booking->check_in->format('F j, Y') }}</td>
                  </tr>
                  <tr>
                    <td style="padding:8px 0;color:#8392ab;">Check-out</td>
                    <td style="padding:8px 0;color:#344767;font-weight:600;">{{ $booking->check_out->format('F j, Y') }}</td>
                  </tr>
                  <tr>
                    <td style="padding:8px 0;color:#8392ab;">Amount Due</td>
                    <td style="padding:8px 0;color:#dc3545;font-size:15px;font-weight:700;">&#8369;{{ number_format(max(0, $bill->total_amount - ($bill->paid_amount ?? 0)), 2) }}</td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>

          <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
            <tr>
              <td align="center">
                <a href="{{ $paymentUrl }}" style="background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;padding:16px 40px;border-radius:10px;text-decoration:none;font-weight:700;font-size:15px;display:inline-block;">
                  Pay Now &rarr;
                </a>
              </td>
            </tr>
          </table>

          <p style="color:#8392ab;font-size:12px;line-height:1.6;margin:0;">
            If you have already submitted your payment, please disregard this email.
            For questions, contact us at <strong>casarafael.gensan@gmail.com</strong> or call <strong>0943 063 0512</strong>.
          </p>
        </td>
      </tr>

@include('emails.partials.footer')
