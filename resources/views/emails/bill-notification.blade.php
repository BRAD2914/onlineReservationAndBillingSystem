@php $subtitle = isset($isUpdate) && $isUpdate ? 'Your Bill Has Been Updated' : 'Your Bill is Ready'; $subject = 'Bill Notification — Casa Rafael'; @endphp
@include('emails.partials.header')

                    <!-- Content -->
                    <tr>
                        <td style="padding: 25px;">
                            <p style="color: #333; font-size: 1.25rem; margin: 0 0 10px 0;">Dear <strong>{{ $guest->full_name }}</strong>,</p>
                            <p style="color: #666; font-size: 1rem; line-height: 1.6; margin: 0 0 20px 0;">
                                @if(isset($isUpdate) && $isUpdate)
                                    Your bill has been updated with new information. Please review the updated details below.
                                @else
                                    Your bill has been generated and is now available for review. Please find the details below.
                                @endif
                            </p>

                            @if(isset($isUpdate) && $isUpdate)
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #fff3cd; border-left: 4px solid #ffc107; margin: 0 0 20px 0; border-radius: 4px;">
                                <tr>
                                    <td style="padding: 15px;">
                                        <p style="color: #856404; font-size: 0.875rem; margin: 0; font-weight: 600;">
                                            ⚠️ <strong>Bill Updated:</strong> This bill has been modified. Please review the changes carefully.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            @endif

                            <!-- Bill Information -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 2px solid #f0f0f0;">
                                <tr>
                                    <td style="width: 50%; vertical-align: top; padding-right: 10px;">
                                        <h3 style="color: #2d7a4f; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 1px; margin: 0 0 15px 0; font-weight: 700; border-bottom: 2px solid #2d7a4f; padding-bottom: 8px;">
                                            Bill Information
                                        </h3>
                                        <table width="100%" cellpadding="5" cellspacing="0">
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Bill No:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">#{{ str_pad($bill->id, 6, '0', STR_PAD_LEFT) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Date Issued:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ $bill->created_at->format('M d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Payment Status:</td>
                                                <td style="text-align: right;">
                                                    <span style="display: inline-block; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; 
                                                        @if($bill->payment_status === 'paid') background: #d4edda; color: #155724;
                                                        @elseif($bill->payment_status === 'partial') background: #fff3cd; color: #856404;
                                                        @else background: #f8d7da; color: #721c24; @endif">
                                                        {{ ucfirst($bill->payment_status) }}
                                                    </span>
                                                </td>
                                            </tr>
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

                            <!-- Booking Details -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background: #fff8e1; padding: 20px; margin-bottom: 20px; border-radius: 10px; border-left: 4px solid #ffa726;">
                                <tr>
                                    <td>
                                        <h3 style="color: #e65100; margin: 0 0 15px 0; font-size: 0.875rem; text-transform: uppercase; font-weight: 700;">📅 Stay Details</h3>
                                        <table width="100%" cellpadding="8" cellspacing="0">
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem; width: 40%;">Check-in Date:</td>
                                                <td style="color: #333; font-weight: 600; font-size: 0.875rem;">{{ $booking->check_in->format('l, F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Check-out Date:</td>
                                                <td style="color: #333; font-weight: 600; font-size: 0.875rem;">{{ $booking->check_out->format('l, F d, Y') }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Bill Summary -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background: #f8f9fa; padding: 20px; margin-bottom: 20px; border-radius: 10px;">
                                <tr>
                                    <td>
                                        <h3 style="color: #2d7a4f; margin: 0 0 15px 0; font-size: 0.875rem; text-transform: uppercase; font-weight: 700;">💰 Bill Breakdown</h3>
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
                                            
                                            <!-- Additional Charges -->
                                            @if($bill->additional_charges > 0)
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
                                            
                                            <!-- Total Amount -->
                                            <tr style="border-top: 3px solid #2d7a4f;">
                                                <td style="color: #2d7a4f; font-size: 1.25rem; font-weight: 700; padding-top: 15px;">Total Amount:</td>
                                                <td style="color: #2d7a4f; font-weight: 700; text-align: right; font-size: 1.25rem; padding-top: 15px;">₱{{ number_format($bill->total_amount, 2) }}</td>
                                            </tr>
                                            
                                            <!-- Payment Details (if any payment made) -->
                                            @if($bill->paid_amount > 0)
                                            <tr>
                                                <td colspan="2" style="padding-top: 15px;">
                                                    <div style="background: #e8f5e9; padding: 12px; border-radius: 6px; border-left: 4px solid #4caf50;">
                                                        <p style="color: #2e7d32; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; margin: 0 0 8px 0;">💳 Payment Information</p>
                                                        <table width="100%" cellpadding="4" cellspacing="0">
                                                            <tr>
                                                                <td style="color: #1b5e20; font-size: 0.875rem;">Amount Paid:</td>
                                                                <td style="color: #2e7d32; font-weight: 700; text-align: right; font-size: 0.875rem;">₱{{ number_format($bill->paid_amount, 2) }}</td>
                                                            </tr>
                                                            @if($bill->payment_method)
                                                            <tr>
                                                                <td style="color: #1b5e20; font-size: 0.75rem;">Payment Method:</td>
                                                                <td style="color: #2e7d32; font-weight: 600; text-align: right; font-size: 0.75rem;">{{ ucfirst(str_replace('_', ' ', $bill->payment_method)) }}</td>
                                                            </tr>
                                                            @endif
                                                            @if($bill->payment_date)
                                                            <tr>
                                                                <td style="color: #1b5e20; font-size: 0.75rem;">Payment Date:</td>
                                                                <td style="color: #2e7d32; font-weight: 600; text-align: right; font-size: 0.75rem;">{{ \Carbon\Carbon::parse($bill->payment_date)->format('M d, Y') }}</td>
                                                            </tr>
                                                            @endif
                                                        </table>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            <!-- Balance Due -->
                                            <tr style="border-top: 2px solid #dee2e6;">
                                                <td style="color: {{ $bill->payment_status === 'paid' ? '#28a745' : '#dc3545' }}; font-size: 1.1rem; font-weight: 700; padding-top: 15px;">
                                                    {{ $bill->payment_status === 'paid' ? 'Paid in Full ✓' : 'Balance Due:' }}
                                                </td>
                                                <td style="color: {{ $bill->payment_status === 'paid' ? '#28a745' : '#dc3545' }}; font-weight: 700; text-align: right; font-size: 1.1rem; padding-top: 15px;">
                                                    ₱{{ number_format($bill->total_amount - $bill->paid_amount, 2) }}
                                                </td>
                                            </tr>
                                            
                                            <!-- Payment Status Message -->
                                            @if($bill->payment_status === 'partial')
                                            <tr>
                                                <td colspan="2" style="padding-top: 10px;">
                                                    <div style="background: #fff3cd; padding: 10px; border-radius: 6px; border-left: 4px solid #ffc107;">
                                                        <p style="color: #856404; font-size: 0.75rem; margin: 0;">
                                                            ⚠️ <strong>Partial Payment:</strong> You have paid {{ number_format(($bill->paid_amount / $bill->total_amount) * 100, 1) }}% of the total amount. Please settle the remaining balance.
                                                        </p>
                                                    </div>
                                                </td>
                                            </tr>
                                            @elseif($bill->payment_status === 'paid')
                                            <tr>
                                                <td colspan="2" style="padding-top: 10px;">
                                                    <div style="background: #d4edda; padding: 10px; border-radius: 6px; border-left: 4px solid #28a745;">
                                                        <p style="color: #155724; font-size: 0.75rem; margin: 0;">
                                                            ✓ <strong>Fully Paid:</strong> Thank you! Your payment has been received in full.
                                                        </p>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                            @else
                                            <!-- Payment Information (only show if balance due) -->
                                            @if($bill->payment_status !== 'paid')
                                            <tr>
                                                <td colspan="2" style="padding-top: 15px;">
                                                    <div style="background: #f8d7da; padding: 10px; border-radius: 6px; border-left: 4px solid #dc3545;">
                                                        <p style="color: #721c24; font-size: 0.75rem; margin: 0;">
                                                            ⚠️ <strong>Payment Pending:</strong> No payment has been received yet. Please settle your bill at your earliest convenience.
                                                        </p>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Payment Information (only show if balance due) -->
                            @if($bill->payment_status !== 'paid')
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #e8f5e9; border-left: 4px solid #4caf50; margin: 20px 0; border-radius: 4px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <h4 style="color: #2e7d32; margin: 0 0 10px 0; font-size: 0.875rem; text-transform: uppercase;">💳 Payment Methods</h4>
                                        <ul style="color: #1b5e20; font-size: 0.875rem; line-height: 1.6; margin: 0; padding-left: 20px;">
                                            <li style="margin-bottom: 5px;">Cash payment at the front desk</li>
                                            <li style="margin-bottom: 5px;">Bank transfer</li>
                                            <li>GCash payment</li>
                                        </ul>
                                        @if($bill->payment_method)
                                        <p style="color: #2e7d32; font-size: 0.75rem; margin: 10px 0 0 0; font-weight: 600;">
                                            💡 You can make additional payments to settle the remaining balance of ₱{{ number_format($bill->total_amount - $bill->paid_amount, 2) }}.
                                        </p>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                            @endif

                            <!-- Payment Status Summary (Visual Box) -->
                            @if($bill->payment_status === 'paid')
                            <table width="100%" cellpadding="0" cellspacing="0" style="background: #d4edda; border-left: 4px solid #28a745; margin: 20px 0; border-radius: 4px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="width: 50px; vertical-align: top; font-size: 2rem;">✓</td>
                                                <td style="vertical-align: top;">
                                                    <h4 style="color: #155724; margin: 0 0 5px 0; font-size: 1rem; font-weight: 700;">Payment Received in Full</h4>
                                                    <p style="color: #155724; font-size: 0.875rem; margin: 0;">Thank you! Your payment of ₱{{ number_format($bill->paid_amount ?? $bill->total_amount, 2) }} has been received and verified.</p>
                                                </td>
                                            </tr>
                                        </table>
                                        @if($bill->payment_method)
                                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #c3e6cb;">
                                            <tr>
                                                <td style="width: 50%;">
                                                    <div style="font-size: 0.75rem; color: #155724; text-transform: uppercase; font-weight: 600;">Payment Method</div>
                                                    <div style="color: #155724; font-size: 1rem; font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $bill->payment_method)) }}</div>
                                                </td>
                                                @if($bill->verified_at)
                                                <td style="width: 50%; text-align: right;">
                                                    <div style="font-size: 0.75rem; color: #155724;">Verified by</div>
                                                    <div style="font-weight: 600; color: #155724;">{{ $bill->verifiedBy->name ?? 'Staff' }}</div>
                                                    <div style="font-size: 0.75rem; color: #666;">{{ $bill->verified_at->format('M d, Y H:i') }}</div>
                                                </td>
                                                @endif
                                            </tr>
                                        </table>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                            @elseif($bill->payment_status === 'partial')
                            <table width="100%" cellpadding="0" cellspacing="0" style="background: #fff3cd; border-left: 4px solid #ffc107; margin: 20px 0; border-radius: 4px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="width: 50px; vertical-align: top; font-size: 2rem;">⚠️</td>
                                                <td style="vertical-align: top;">
                                                    <h4 style="color: #856404; margin: 0 0 5px 0; font-size: 1rem; font-weight: 700;">Partial Payment Received</h4>
                                                    <p style="color: #856404; font-size: 0.875rem; margin: 0;">You have paid {{ number_format(($bill->paid_amount / $bill->total_amount) * 100, 1) }}% of the total amount. Please settle the remaining balance of ₱{{ number_format($bill->total_amount - $bill->paid_amount, 2) }}.</p>
                                                </td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="10" cellspacing="0" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ffeaa7; text-align: center;">
                                            <tr>
                                                <td style="width: 33.33%;">
                                                    <div style="font-size: 0.75rem; color: #856404; text-transform: uppercase; font-weight: 600;">Total Bill</div>
                                                    <div style="color: #856404; font-size: 1.25rem; font-weight: 700;">₱{{ number_format($bill->total_amount, 2) }}</div>
                                                </td>
                                                <td style="width: 33.33%;">
                                                    <div style="font-size: 0.75rem; color: #28a745; text-transform: uppercase; font-weight: 600;">Paid</div>
                                                    <div style="color: #28a745; font-size: 1.25rem; font-weight: 700;">₱{{ number_format($bill->paid_amount, 2) }}</div>
                                                </td>
                                                <td style="width: 33.33%;">
                                                    <div style="font-size: 0.75rem; color: #dc3545; text-transform: uppercase; font-weight: 600;">Balance</div>
                                                    <div style="color: #dc3545; font-size: 1.25rem; font-weight: 700;">₱{{ number_format($bill->total_amount - $bill->paid_amount, 2) }}</div>
                                                </td>
                                            </tr>
                                        </table>
                                        @if($bill->payment_method)
                                        <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ffeaa7;">
                                            <div style="font-size: 0.75rem; color: #856404; text-transform: uppercase; font-weight: 600;">Payment Method Used</div>
                                            <div style="color: #856404; font-size: 1rem; font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $bill->payment_method)) }}</div>
                                        </div>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                            @else
                            <table width="100%" cellpadding="0" cellspacing="0" style="background: #f8d7da; border-left: 4px solid #dc3545; margin: 20px 0; border-radius: 4px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="width: 50px; vertical-align: top; font-size: 2rem;">⚠️</td>
                                                <td style="vertical-align: top;">
                                                    <h4 style="color: #721c24; margin: 0 0 5px 0; font-size: 1rem; font-weight: 700;">Payment Pending</h4>
                                                    <p style="color: #721c24; font-size: 0.875rem; margin: 0;">No payment has been received yet. Please settle your bill of ₱{{ number_format($bill->total_amount, 2) }} at your earliest convenience.</p>
                                                </td>
                                            </tr>
                                        </table>
                                        <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f5c6cb;">
                                            <div style="font-size: 0.75rem; color: #721c24; text-transform: uppercase; font-weight: 600; margin-bottom: 10px;">Available Payment Methods</div>
                                            <table width="100%" cellpadding="5" cellspacing="5">
                                                <tr>
                                                    <td style="width: 33.33%; background: white; padding: 10px; border-radius: 6px; text-align: center;">
                                                        <div style="font-size: 1.5rem; margin-bottom: 5px;">💵</div>
                                                        <div style="color: #721c24; font-size: 0.875rem; font-weight: 600;">Cash</div>
                                                    </td>
                                                    <td style="width: 33.33%; background: white; padding: 10px; border-radius: 6px; text-align: center;">
                                                        <div style="font-size: 1.5rem; margin-bottom: 5px;">🏦</div>
                                                        <div style="color: #721c24; font-size: 0.875rem; font-weight: 600;">Bank Transfer</div>
                                                    </td>
                                                    <td style="width: 33.33%; background: white; padding: 10px; border-radius: 6px; text-align: center;">
                                                        <div style="font-size: 1.5rem; margin-bottom: 5px;">📱</div>
                                                        <div style="color: #721c24; font-size: 0.875rem; font-weight: 600;">GCash</div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            @endif
                            @endif

                            <!-- CTA Button -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin: 30px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/guest-login') }}" style="display: inline-block; background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%); color: #ffffff; text-decoration: none; padding: 15px 40px; border-radius: 50px; font-size: 1rem; font-weight: 600; box-shadow: 0 4px 15px rgba(45, 122, 79, 0.4);">
                                            View My Bill
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="color: #666; font-size: 0.875rem; line-height: 1.6; margin: 20px 0 0 0;">
                                You can view and pay your bill by logging into your account. If you have any questions about your charges, please contact our front desk.
                            </p>

                            <p style="color: #666; font-size: 0.875rem; line-height: 1.6; margin: 15px 0 0 0;">
                                <strong>Best regards,</strong><br>
                                The Casa Rafael Team
                            </p>
                        </td>
                    </tr>

@include('emails.partials.footer')
