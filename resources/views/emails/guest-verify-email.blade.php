@php $subtitle = 'Verify Your Email Address'; $subject = 'Verify Your Email — Casa Rafael'; @endphp
@include('emails.partials.header')
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="color: #344767; margin: 0 0 20px 0; font-size: 24px;">Hello {{ $guest->first_name }}!</h2>
                            
                            <p style="color: #67748e; line-height: 1.6; margin: 0 0 20px 0; font-size: 16px;">
                                Thank you for booking with Casa Rafael Business Inn and Events Place! To receive booking updates and access your account, please verify your email address.
                            </p>
                            
                            <p style="color: #67748e; line-height: 1.6; margin: 0 0 30px 0; font-size: 16px;">
                                Click the button below to verify your email:
                            </p>
                            
                            <!-- Button -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" style="padding: 0 0 30px 0;">
                                        <a href="{{ $verificationUrl }}" style="display: inline-block; padding: 16px 40px; background: linear-gradient(180deg, #2d7a4f 0%, #1a5c38 100%); color: #ffffff; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 16px; box-shadow: 0 4px 12px rgba(45,122,79,0.3);">
                                            Verify Email Address
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Alternative Link -->
                            <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin: 0 0 20px 0;">
                                <p style="color: #67748e; margin: 0 0 10px 0; font-size: 14px; font-weight: 600;">
                                    If the button doesn't work, copy and paste this link into your browser:
                                </p>
                                <p style="color: #2d7a4f; margin: 0; font-size: 13px; word-break: break-all;">
                                    {{ $verificationUrl }}
                                </p>
                            </div>
                            
                            <!-- Security Notice -->
                            <div style="background-color: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107;">
                                <p style="color: #856404; margin: 0; font-size: 14px; line-height: 1.6;">
                                    <strong>Security Notice:</strong> This verification link will expire in 24 hours. If you didn't make a booking with Casa Rafael Business Inn and Events Place, please ignore this email.
                                </p>
                            </div>
                        </td>
                    </tr>
                    
@include('emails.partials.footer')
