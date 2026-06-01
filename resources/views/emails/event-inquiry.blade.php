@php $subtitle = 'New Event Inquiry'; $subject = 'New Event Inquiry — Casa Rafael'; @endphp
@include('emails.partials.header')

      <tr>
        <td style="padding:28px;">
          <p style="margin:0 0 20px;font-size:14px;color:#555;line-height:1.6;">A new event inquiry has been submitted. Please review the details below.</p>
          <table width="100%" cellpadding="6" cellspacing="0" style="font-size:13px;border:1px solid #e0e6ea;border-radius:8px;overflow:hidden;margin-bottom:20px;">
            <tr style="background:#f8fafb;"><td style="padding:10px 14px;color:#888;width:140px;">Contact Person</td><td style="padding:10px 14px;font-weight:600;color:#1a1a2e;">{{ $data['name'] }}</td></tr>
            <tr><td style="padding:10px 14px;color:#888;">Email</td><td style="padding:10px 14px;color:#1a1a2e;">{{ $data['email'] }}</td></tr>
            <tr style="background:#f8fafb;"><td style="padding:10px 14px;color:#888;">Phone</td><td style="padding:10px 14px;color:#1a1a2e;">{{ $data['phone'] }}</td></tr>
            <tr><td style="padding:10px 14px;color:#888;">Event Type</td><td style="padding:10px 14px;color:#1a1a2e;">{{ $data['event_type'] }}</td></tr>
            <tr style="background:#f8fafb;"><td style="padding:10px 14px;color:#888;">Event Date</td><td style="padding:10px 14px;color:#1a1a2e;">{{ \Carbon\Carbon::parse($data['event_date'])->format('F j, Y') }}</td></tr>
            <tr><td style="padding:10px 14px;color:#888;">Expected Guests</td><td style="padding:10px 14px;color:#1a1a2e;">{{ $data['guests'] }}</td></tr>
            @if(!empty($data['message']))
            <tr style="background:#f8fafb;"><td style="padding:10px 14px;color:#888;vertical-align:top;">Message</td><td style="padding:10px 14px;color:#1a1a2e;">{{ $data['message'] }}</td></tr>
            @endif
          </table>
          <p style="margin:0;font-size:12px;color:#aaa;">Sent from the Casa Rafael online booking page.</p>
        </td>
      </tr>

@include('emails.partials.footer')
