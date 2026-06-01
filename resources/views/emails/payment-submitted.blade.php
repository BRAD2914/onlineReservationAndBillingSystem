@php $subtitle = 'Payment Proof Received'; $subject = 'Payment Received — Casa Rafael'; @endphp
@include('emails.partials.header')

      <tr>
        <td style="background:#f0f9f4;border-bottom:2px solid #c8e6d4;padding:14px 28px;text-align:center;">
          <p style="margin:0;font-size:13px;font-weight:700;color:#1a5c38;text-transform:uppercase;letter-spacing:.8px;">✅ Payment Proof Received</p>
        </td>
      </tr>
      <tr>
        <td style="padding:28px;">
          <p style="margin:0 0 6px;font-size:15px;color:#1a1a2e;">Dear <strong>{{ $guest->first_name }}</strong>,</p>
          <p style="margin:0 0 20px;font-size:13px;color:#666;line-height:1.6;">
            We have received your payment proof for Booking <strong>#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</strong>.
            Our team will verify it within 24 hours and you will receive another email once confirmed.
          </p>
          <table width="100%" cellpadding="6" cellspacing="0" style="font-size:13px;border:1px solid #e0e6ea;border-radius:8px;overflow:hidden;margin-bottom:20px;">
            <tr style="background:#f8fafb;">
              <td style="padding:10px 14px;color:#888;">Booking Reference</td>
              <td style="padding:10px 14px;text-align:right;font-weight:700;color:#1a5c38;">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
              <td style="padding:10px 14px;color:#888;">Amount Submitted</td>
              <td style="padding:10px 14px;text-align:right;font-weight:700;color:#1a1a2e;">₱{{ number_format($amount, 2) }}</td>
            </tr>
            <tr style="background:#f8fafb;">
              <td style="padding:10px 14px;color:#888;">Payment Method</td>
              <td style="padding:10px 14px;text-align:right;font-weight:600;color:#1a1a2e;">{{ $method }}</td>
            </tr>
            <tr>
              <td style="padding:10px 14px;color:#888;">Status</td>
              <td style="padding:10px 14px;text-align:right;"><span style="background:#fff3cd;color:#856404;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">PENDING VERIFICATION</span></td>
            </tr>
          </table>
          <p style="margin:0;font-size:12px;color:#aaa;line-height:1.6;">
            If you have questions, contact us at <strong>0943 063 0512</strong> or email us at <strong>casarafael.gensan@gmail.com</strong>.<br><br>
            Best regards,<br><strong style="color:#1a5c38;">The Casa Rafael Team</strong>
          </p>
        </td>
      </tr>
@include('emails.partials.footer')
