@php $subtitle = 'Payment Proof ' . ucfirst($status); $subject = 'Payment Proof ' . ucfirst($status) . ' — Casa Rafael'; @endphp
@include('emails.partials.header')

                    <!-- Content -->
                    <tr>
                        <td style="padding: 25px;">
                            <p style="color: #333; font-size: 1.25rem; margin: 0 0 10px 0;">Dear <strong>{{ $guest->full_name }}</strong>,</p>
                            
                            @if($status === 'verified')
                            <!-- Verified Status -->
                            <div style="margin-bottom: 30px; padding: 20px; background: #d4edda; border-radius: 10px; border-left: 4px solid #28a745;">
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <div style="font-size: 2.5rem;">✓</div>
                                    <div style="flex: 1;">
                                        <h4 style="color: #155724; margin: 0 0 5px 0; font-size: 1rem; font-weight: 700;">Payment Proof Verified</h4>
                                        <p style="color: #155724; font-size: 0.875rem; margin: 0;">Your payment proof has been reviewed and verified by our staff.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <p style="color: #666; font-size: 1rem; line-height: 1.6; margin: 0 0 20px 0;">
                                We have successfully verified your payment proof for Bill #{{ $bill->id }}. Your payment has been confirmed.
                            </p>
                            @else
                            <!-- Rejected Status -->
                            <div style="margin-bottom: 30px; padding: 20px; background: #f8d7da; border-radius: 10px; border-left: 4px solid #dc3545;">
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <div style="font-size: 2.5rem;">✗</div>
                                    <div style="flex: 1;">
                                        <h4 style="color: #721c24; margin: 0 0 5px 0; font-size: 1rem; font-weight: 700;">Payment Proof Rejected</h4>
                                        <p style="color: #721c24; font-size: 0.875rem; margin: 0;">Your payment proof could not be verified. Please review the notes below.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <p style="color: #666; font-size: 1rem; line-height: 1.6; margin: 0 0 20px 0;">
                                Unfortunately, we were unable to verify your payment proof for Bill #{{ $bill->id }}. Please review the staff notes and submit a new payment proof if needed.
                            </p>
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
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">#{{ $bill->id }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Total Amount:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">₱{{ number_format($bill->total_amount, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Amount Paid:</td>
                                                <td style="color: #28a745; font-weight: 600; text-align: right; font-size: 0.875rem;">₱{{ number_format($bill->paid_amount ?? $bill->paid_amount ?? 0, 2) }}</td>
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
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">#{{ $booking->id }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Room:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ $booking->room_number }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #666; font-size: 0.875rem;">Check-in:</td>
                                                <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ $booking->check_in->format('M d, Y') }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            @if($notes)
                            <!-- Staff Notes -->
                            <div style="margin-bottom: 30px; padding: 20px; background: #fff3cd; border-radius: 10px; border-left: 4px solid #ffc107;">
                                <h4 style="color: #856404; margin: 0 0 10px 0; font-size: 0.875rem; text-transform: uppercase;">
                                    <i class="fas fa-comment"></i> Staff Notes
                                </h4>
                                <p style="color: #856404; font-size: 0.875rem; line-height: 1.6; margin: 0;">
                                    {{ $notes }}
                                </p>
                            </div>
                            @endif

                            <!-- Verification Details -->
                            <div style="background: #f8f9fa; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                                <table width="100%" cellpadding="5" cellspacing="0">
                                    <tr>
                                        <td style="color: #666; font-size: 0.875rem;">Verified By:</td>
                                        <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ $verifiedBy->name }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color: #666; font-size: 0.875rem;">Verification Date:</td>
                                        <td style="color: #333; font-weight: 600; text-align: right; font-size: 0.875rem;">{{ now()->format('M d, Y h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color: #666; font-size: 0.875rem;">Status:</td>
                                        <td style="text-align: right;">
                                            <span style="background: {{ $status === 'verified' ? '#d4edda' : '#f8d7da' }}; color: {{ $status === 'verified' ? '#155724' : '#721c24' }}; padding: 0.25rem 0.75rem; border-radius: 0.5rem; font-weight: 600; font-size: 0.75rem; text-transform: uppercase;">
                                                {{ $status }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            @if($status === 'rejected')
                            <!-- Rejection next steps -->
                            <div style="background:#fff5f5;border:1.5px solid #ffcdd2;border-radius:10px;padding:18px 20px;margin-bottom:20px;">
                                <p style="margin:0 0 6px;font-size:13px;font-weight:700;color:#c62828;text-transform:uppercase;letter-spacing:.5px;">⚠️ Action Required</p>
                                <p style="margin:0 0 12px;font-size:13px;color:#555;line-height:1.6;">
                                    Your payment proof could not be verified. Please submit a new, clear screenshot or receipt that shows:
                                </p>
                                <ul style="margin:0 0 12px;padding-left:18px;font-size:13px;color:#555;line-height:1.8;">
                                    <li>The transaction reference number</li>
                                    <li>The amount transferred</li>
                                    <li>The date and time of the transaction</li>
                                    <li>The recipient account name or number</li>
                                </ul>
                                @if(!empty($notes))
                                <div style="background:#fff;border-left:3px solid #e53e3e;border-radius:4px;padding:10px 14px;font-size:12px;color:#7a1a1a;">
                                    <strong>Staff note:</strong> {{ $notes }}
                                </div>
                                @endif
                            </div>
                            @endif

                            <!-- Payment Trail -->
                            @include('partials.payment-trail', ['bill' => $bill, 'context' => 'email'])

                            <!-- CTA Button -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin:24px 0;">
                                <tr>
                                    <td align="center">
                                        @if($status === 'rejected')
                                        <a href="{{ $paymentUrl ?? route('public.payment.show', $bill->id) }}"
                                           style="display:inline-block;background:linear-gradient(135deg,#e53e3e,#c62828);color:#fff;text-decoration:none;padding:14px 36px;border-radius:8px;font-size:14px;font-weight:700;box-shadow:0 4px 14px rgba(229,57,53,.35);">
                                            📎 Resubmit Payment Proof
                                        </a>
                                        @elseif($status === 'verified' && ($bill->total_amount - ($bill->paid_amount ?? 0)) > 0)
                                        <a href="{{ route('public.payment.show', $bill->id) }}"
                                           style="display:inline-block;background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;text-decoration:none;padding:14px 36px;border-radius:8px;font-size:14px;font-weight:700;box-shadow:0 4px 14px rgba(45,122,79,.35);">
                                            💳 Add Another Payment
                                        </a>
                                        @else
                                        <a href="{{ url('/guest-login') }}"
                                           style="display:inline-block;background:linear-gradient(135deg,#2d7a4f,#1a5c38);color:#fff;text-decoration:none;padding:14px 36px;border-radius:8px;font-size:14px;font-weight:700;box-shadow:0 4px 14px rgba(45,122,79,.35);">
                                            View Bill Details
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @if($status === 'rejected')
                                <tr>
                                    <td align="center" style="padding-top:8px;">
                                        <p style="margin:0;font-size:11px;color:#aaa;">Or log in to your account to upload from the billing page.</p>
                                    </td>
                                </tr>
                                @elseif($status === 'verified' && ($bill->total_amount - ($bill->paid_amount ?? 0)) > 0)
                                <tr>
                                    <td align="center" style="padding-top:8px;">
                                        <p style="margin:0;font-size:11px;color:#aaa;">
                                            Remaining balance: <strong style="color:#856404;">₱{{ number_format($bill->total_amount - ($bill->paid_amount ?? 0), 2) }}</strong> — please settle before check-in.
                                        </p>
                                    </td>
                                </tr>
                                @endif
                            </table>

                            <p style="color: #666; font-size: 0.875rem; line-height: 1.6; margin: 15px 0 0 0;">
                                <strong>Best regards,</strong><br>
                                The Casa Rafael Team
                            </p>
                        </td>
                    </tr>

@include('emails.partials.footer')
