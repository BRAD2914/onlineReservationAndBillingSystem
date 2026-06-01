@php
  $subtitleMap = [
    'created'    => 'Booking Received',
    'confirmed'  => 'Booking Confirmed',
    'checked_in' => 'Welcome! You\'re Checked In',
    'checked_out'=> 'Thank You for Staying With Us',
    'cancelled'  => 'Booking Cancelled',
  ];
  $subtitle = $subtitleMap[$notificationType] ?? 'Booking Update';
  $subject  = $subtitle . ' — Casa Rafael';
@endphp
@include('emails.partials.header')

                    <!-- Content -->
                    <tr>
                        <td style="padding: 25px;">
                            @if($notificationType === 'created')
                                <p style="color: #333; font-size: 1.25rem; margin: 0 0 10px 0;">Dear <strong>{{ $booking->guest_name }}</strong>,</p>
                                <p style="color: #666; font-size: 1rem; line-height: 1.6; margin: 0 0 20px 0;">Thank you for choosing Casa Rafael Business Inn and Events Place! Your booking has been successfully created and is awaiting confirmation.</p>
                            @elseif($notificationType === 'confirmed')
                                <p style="color: #333; font-size: 1.25rem; margin: 0 0 10px 0;">Dear <strong>{{ $booking->guest_name }}</strong>,</p>
                                <p style="color: #666; font-size: 1rem; line-height: 1.6; margin: 0 0 20px 0;">Great news! Your booking has been confirmed. We look forward to welcoming you!</p>
                            @elseif($notificationType === 'checked_in')
                                <p style="color: #333; font-size: 1.25rem; margin: 0 0 10px 0;">Dear <strong>{{ $booking->guest_name }}</strong>,</p>
                                <p style="color: #666; font-size: 1rem; line-height: 1.6; margin: 0 0 20px 0;">Welcome! You have been successfully checked in. We hope you enjoy your stay with us!</p>
                            @elseif($notificationType === 'checked_out')
                                <p style="color: #333; font-size: 1.25rem; margin: 0 0 10px 0;">Dear <strong>{{ $booking->guest_name }}</strong>,</p>
                                <p style="color: #666; font-size: 1rem; line-height: 1.6; margin: 0 0 20px 0;">Thank you for staying with us! You have been successfully checked out. We hope to see you again soon!</p>
                            @elseif($notificationType === 'cancelled')
                                <p style="color: #333; font-size: 1.25rem; margin: 0 0 10px 0;">Dear <strong>{{ $booking->guest_name }}</strong>,</p>
                                <p style="color: #666; font-size: 1rem; line-height: 1.6; margin: 0 0 20px 0;">Your booking has been cancelled as requested. If this was a mistake, please contact us immediately.</p>
                            @endif

                            <!-- Booking Information -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 2px solid #f0f0f0;">
                                <tr>
                                    <td style="width: 50%; vertical-align: top; padding-right: 10px;">
                                        <h3 style="color: #2d7a4f; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 1px; margin: 0 0 15px 0; font-weight: 700; border-bottom: 2px solid #2d7a4f; padding-bottom: 8px;">
                                            Booking Information
                                        </h3>
                                        <table width="100%" cellpadding="5" cellspacing="0">
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Booking No:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Date Issued:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ $booking->created_at->format('M d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Status:</td>
                                                <td style="text-align: right;">
                                                    <span style="display: inline-block; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; 
                                                        @if($booking->status === 'pending' || $booking->status === 'created') background: #fff3cd; color: #856404;
                                                        @elseif($booking->status === 'confirmed') background: #d4edda; color: #155724;
                                                        @elseif($booking->status === 'checked_in') background: #d1ecf1; color: #0c5460;
                                                        @elseif($booking->status === 'checked_out') background: #e2e3e5; color: #383d41;
                                                        @elseif($booking->status === 'cancelled') background: #f8d7da; color: #721c24;
                                                        @else background: #fff3cd; color: #856404; @endif">
                                                        {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td style="width: 50%; vertical-align: top; padding-left: 10px;">
                                        <h3 style="color: #2d7a4f; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 1px; margin: 0 0 15px 0; font-weight: 700; border-bottom: 2px solid #2d7a4f; padding-bottom: 8px;">
                                            Guest Information
                                        </h3>
                                        <table width="100%" cellpadding="5" cellspacing="0">
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Guest Name:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ $booking->guest_name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Email:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ $booking->guest?->email ?? '' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Room:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ $booking->room_number }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Stay Details -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 20px; padding: 20px; background: linear-gradient(135deg, rgba(45, 122, 79, 0.05) 0%, rgba(26, 92, 56, 0.05) 100%); border-left: 4px solid #2d7a4f;">
                                <tr>
                                    <td>
                                        <h3 style="color: #2d7a4f; margin: 0 0 15px 0; font-size: 0.875rem; text-transform: uppercase; font-weight: 700;">Stay Details</h3>
                                        <table width="100%" cellpadding="5" cellspacing="0">
                                            <tr>
                                                <td style="width: 33.33%; vertical-align: top;">
                                                    <div style="color: #666; font-size: 0.875rem; margin-bottom: 5px;">Check-in Date</div>
                                                    <div style="color: #333; font-weight: 600; font-size: 0.875rem;">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</div>
                                                    <div style="color: #666; font-size: 0.75rem; margin-top: 3px;">{{ $booking->check_in_time ? \Carbon\Carbon::parse($booking->check_in_time)->format('g:i A') : '2:00 PM' }}</div>
                                                </td>
                                                <td style="width: 33.33%; vertical-align: top;">
                                                    <div style="color: #666; font-size: 0.875rem; margin-bottom: 5px;">Check-out Date</div>
                                                    <div style="color: #333; font-weight: 600; font-size: 0.875rem;">{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</div>
                                                    <div style="color: #666; font-size: 0.75rem; margin-top: 3px;">{{ $booking->check_out_time ? \Carbon\Carbon::parse($booking->check_out_time)->format('g:i A') : '12:00 PM' }}</div>
                                                </td>
                                                <td style="width: 33.33%; vertical-align: top;">
                                                    <div style="color: #666; font-size: 0.875rem; margin-bottom: 5px;">Duration</div>
                                                    @php
                                                        $nights = \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out));
                                                    @endphp
                                                    <div style="color: #333; font-weight: 600; font-size: 0.875rem;">{{ $nights }} night(s)</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>



                            <!-- Important Information -->
                            @if($notificationType === 'created' || $notificationType === 'confirmed')
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #fffbf0; border-left: 4px solid #ffc107; margin: 20px 0; border-radius: 4px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <h4 style="color: #856404; margin: 0 0 10px 0; font-size: 0.875rem; text-transform: uppercase;">ℹ️ Important Reminders</h4>
                                        <ul style="color: #666; font-size: 0.875rem; line-height: 1.6; margin: 0; padding-left: 20px;">
                                            <li style="margin-bottom: 8px;">Please bring a valid government-issued ID upon check-in</li>
                                            <li style="margin-bottom: 8px;">Check-in time: 2:00 PM | Check-out time: 12:00 PM</li>
                                            <li style="margin-bottom: 8px;">Early check-in and late check-out are subject to availability</li>
                                            <li style="margin-bottom: 8px;">For cancellations or modifications, please contact us at least 24 hours in advance</li>
                                            <li style="margin-bottom: 8px;">Payment can be made via cash, bank transfer, or GCash</li>
                                            @if($guest && $guest->email)
                                            <li>You can view your booking details by logging into your account</li>
                                            @endif
                                        </ul>
                                    </td>
                                </tr>
                            </table>
                            @endif

                            @if($notificationType === 'cancelled')
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f8d7da; border-left: 4px solid #dc3545; margin: 20px 0; border-radius: 4px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <h4 style="color: #721c24; margin: 0 0 10px 0; font-size: 0.875rem; text-transform: uppercase;">⚠️ Cancellation Notice</h4>
                                        <p style="color: #721c24; font-size: 0.875rem; line-height: 1.6; margin: 0;">This booking has been cancelled. If you did not request this cancellation or have any questions, please contact us immediately.</p>
                                    </td>
                                </tr>
                            </table>
                            @endif

                            <!-- CTA Button -->
                            @if($guest && $guest->email)
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin: 30px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/guest-login') }}" style="display: inline-block; background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%); color: #ffffff; text-decoration: none; padding: 15px 40px; border-radius: 50px; font-size: 1rem; font-weight: 600; box-shadow: 0 4px 15px rgba(45, 122, 79, 0.4);">
                                            View My Bookings
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            @endif

                            <p style="color: #666; font-size: 0.875rem; line-height: 1.6; margin: 20px 0 0 0;">
                                We look forward to welcoming you to Casa Rafael Business Inn and Events Place. If you have any questions or need assistance, please don't hesitate to contact us.
                            </p>

                            <p style="color: #666; font-size: 0.875rem; line-height: 1.6; margin: 15px 0 0 0;">
                                <strong>Best regards,</strong><br>
                                The Casa Rafael Team
                            </p>
                        </td>
                    </tr>

@include('emails.partials.footer')
