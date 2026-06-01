@php $subtitle = 'Payment Receipt'; $subject = 'Payment Receipt — Casa Rafael'; @endphp
@include('emails.partials.header')

                    <!-- Content -->
                    <tr>
                        <td style="padding: 25px;">
                            <p style="color: #333; font-size: 1.25rem; margin: 0 0 10px 0;">Dear <strong>{{ $guest->full_name }}</strong>,</p>
                            <p style="color: #666; font-size: 1rem; line-height: 1.6; margin: 0 0 20px 0;">
                                Thank you for your payment! 
                                @if($bill->payment_status === 'paid')
                                Your bill has been fully settled.
                                @else
                                Your partial payment has been received.
                                @endif
                                Please find your official receipt below.
                            </p>

                            <!-- Payment Confirmation Banner -->
                            @if($bill->payment_status === 'paid')
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #d4edda; border-left: 4px solid #28a745; margin: 0 0 20px 0; border-radius: 4px;">
                                <tr>
                                    <td style="padding: 20px; text-align: center;">
                                        <p style="color: #155724; font-size: 1.5rem; margin: 0; font-weight: 700;">
                                            ✓ PAYMENT RECEIVED IN FULL
                                        </p>
                                        <p style="color: #155724; font-size: 0.875rem; margin: 10px 0 0 0;">
                                            Receipt #{{ str_pad($bill->id, 6, '0', STR_PAD_LEFT) }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            @else
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #fff3cd; border-left: 4px solid #ffc107; margin: 0 0 20px 0; border-radius: 4px;">
                                <tr>
                                    <td style="padding: 20px; text-align: center;">
                                        <p style="color: #856404; font-size: 1.5rem; margin: 0; font-weight: 700;">
                                            ⏳ PARTIAL PAYMENT RECEIVED
                                        </p>
                                        <p style="color: #856404; font-size: 0.875rem; margin: 10px 0 0 0;">
                                            Receipt #{{ str_pad($bill->id, 6, '0', STR_PAD_LEFT) }}
                                        </p>
                                        <p style="color: #856404; font-size: 1rem; margin: 10px 0 0 0; font-weight: 600;">
                                            Remaining Balance: ₱{{ number_format($bill->total_amount - $bill->paid_amount, 2) }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            @endif

                            <!-- Receipt Information -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 2px solid #f0f0f0;">
                                <tr>
                                    <td style="width: 50%; vertical-align: top; padding-right: 10px;">
                                        <h3 style="color: #2d7a4f; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 1px; margin: 0 0 15px 0; font-weight: 700; border-bottom: 2px solid #2d7a4f; padding-bottom: 8px;">
                                            Receipt Information
                                        </h3>
                                        <table width="100%" cellpadding="5" cellspacing="0">
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Receipt No:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">#{{ str_pad($bill->id, 6, '0', STR_PAD_LEFT) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Date Issued:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ $bill->created_at->format('M d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Payment Date:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ now()->format('M d, Y') }}</td>
                                            </tr>
                                            @if($bill->payment_method)
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Payment Method:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ ucfirst($bill->payment_method) }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    </td>
                                    <td style="width: 50%; vertical-align: top; padding-left: 10px;">
                                        <h3 style="color: #2d7a4f; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 1px; margin: 0 0 15px 0; font-weight: 700; border-bottom: 2px solid #2d7a4f; padding-bottom: 8px;">
                                            Booking Information
                                        </h3>
                                        <table width="100%" cellpadding="5" cellspacing="0">
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Booking No:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Email:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ $guest->email }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Room:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ $booking->room_number }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Stay Duration:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ $booking->check_in->diffInDays($booking->check_out) }} night(s)</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Charges Breakdown -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background: #f8f9fa; padding: 20px; margin-bottom: 20px; border-radius: 10px;">
                                <tr>
                                    <td>
                                        <h3 style="color: #2d7a4f; margin: 0 0 15px 0; font-size: 0.875rem; text-transform: uppercase; font-weight: 700;">📋 Charges Breakdown</h3>
                                        <table width="100%" cellpadding="8" cellspacing="0">
                                            <!-- Room Charges -->
                                            <tr>
                                                <td style="color: #666; font-size: 1rem;">Room Charges:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 1rem;">₱{{ number_format($bill->room_charges, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="padding-left: 20px; color: #999; font-size: 0.75rem;">
                                                    {{ $booking->check_in->diffInDays($booking->check_out) }} night(s) × ₱{{ number_format($bill->room_charges / max($booking->check_in->diffInDays($booking->check_out), 1), 2) }} per night
                                                </td>
                                            </tr>
                                            
                                            <!-- Itemized Additional Charges -->
                                            @if(!empty($bill->charges) && count(is_array($bill->charges) ? $bill->charges : (json_decode($bill->charges ?? '[]', true) ?: [])) > 0)
                                            <tr>
                                                <td colspan="2" style="padding-top: 15px;">
                                                    <strong style="color: #666; font-size: 0.875rem;">Additional Charges:</strong>
                                                </td>
                                            </tr>
                                            @foreach($bill->charges as $charge)
                                            @php $charge = is_array($charge) ? (object)$charge : $charge; @endphp
                                            <tr>
                                                <td style="padding-left: 20px; color: #666; font-size: 0.875rem;">
                                                    • {{ $charge->description }}
                                                    @if($charge->category)
                                                    <span style="color: #999; font-size: 0.75rem;">({{ ucfirst($charge->category) }})</span>
                                                    @endif
                                                </td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">₱{{ number_format($charge->amount, 2) }}</td>
                                            </tr>
                                            @endforeach
                                            <tr>
                                                <td style="padding-left: 20px; color: #666; font-size: 0.875rem; padding-top: 5px;"><strong>Subtotal Additional:</strong></td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem; padding-top: 5px;">₱{{ number_format($bill->additional_charges, 2) }}</td>
                                            </tr>
                                            @elseif($bill->additional_charges > 0)
                                            <tr>
                                                <td style="color: #666; font-size: 1rem; padding-top: 10px;">Additional Charges:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 1rem; padding-top: 10px;">₱{{ number_format($bill->additional_charges, 2) }}</td>
                                            </tr>
                                            @if($bill->notes)
                                            <tr>
                                                <td colspan="2" style="padding-left: 20px; color: #999; font-size: 0.75rem;">
                                                    {{ $bill->notes }}
                                                </td>
                                            </tr>
                                            @endif
                                            @endif
                                            
                                            <!-- Total -->
                                            <tr style="border-top: 3px solid #2d7a4f;">
                                                <td style="color: #2d7a4f; font-size: 1.25rem; font-weight: 700; padding-top: 15px;">Total Amount:</td>
                                                <td style="color: #2d7a4f; font-weight: 700; text-align: right; font-size: 1.25rem; padding-top: 15px;">₱{{ number_format($bill->total_amount, 2) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Payment Trail -->
                            @include('partials.payment-trail', ['bill' => $bill, 'context' => 'email'])

                            <!-- Thank You Message -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #e8f5e9; border-left: 4px solid #4caf50; margin: 20px 0; border-radius: 4px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <h4 style="color: #2e7d32; margin: 0 0 10px 0; font-size: 0.875rem; text-transform: uppercase;">Thank You!</h4>
                                        <p style="color: #1b5e20; font-size: 0.875rem; line-height: 1.6; margin: 0;">
                                            We appreciate your business and hope you enjoyed your stay at Casa Rafael Business Inn and Events Place. We look forward to welcoming you again soon!
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- CTA Button -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin: 30px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/guest-login') }}" style="display: inline-block; background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%); color: #ffffff; text-decoration: none; padding: 15px 40px; border-radius: 50px; font-size: 1rem; font-weight: 600; box-shadow: 0 4px 15px rgba(45, 122, 79, 0.4);">
                                            View Full Receipt
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="color: #666; font-size: 0.875rem; line-height: 1.6; margin: 20px 0 0 0;">
                                This is an official payment receipt. You can view and download the full receipt by logging into your account.
                            </p>

                            <p style="color: #666; font-size: 0.875rem; line-height: 1.6; margin: 15px 0 0 0;">
                                <strong>Best regards,</strong><br>
                                The Casa Rafael Team
                            </p>
                        </td>
                    </tr>

@include('emails.partials.footer')
