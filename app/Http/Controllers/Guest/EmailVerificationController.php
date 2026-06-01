<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    public function notice()
    {
        $guest = auth()->guard('guest')->user();
        
        if ($guest->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }
        
        return view('guest.verify-email-notice');
    }

    public function verify(Request $request, $token)
    {
        $guest = Guest::where('email_verification_token', $token)->first();
        
        if (!$guest) {
            return redirect()->route('guest.login')
                ->with('error', 'Invalid verification link.');
        }
        
        if ($guest->hasVerifiedEmail()) {
            return redirect()->route('guest.login')
                ->with('info', 'Email already verified. Please login.');
        }
        
        $guest->markEmailAsVerified();
        
        \App\Models\ActivityLog::log(
            'email_verified',
            "Guest {$guest->full_name} verified their email address",
            null,
            $guest->id
        );
        
        // Send booking confirmation emails for all pending/active bookings
        $bookings = $guest->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->get();
        
        $emailsSent = 0;
        foreach ($bookings as $booking) {
            try {
                $brevoMail = new \App\Mail\GuestBookingNotificationBrevo($booking, 'created');
                $result = $brevoMail->send($guest->email);
                
                if ($result['success']) {
                    $emailsSent++;
                    \Log::info("Booking confirmation sent after email verification to: {$guest->email} for booking #{$booking->id}");
                }
            } catch (\Exception $e) {
                \Log::error("Failed to send booking confirmation after verification: " . $e->getMessage());
            }
        }
        
        $message = 'Email verified successfully! You can now login.';
        if ($emailsSent > 0) {
            $message .= " We've sent confirmation email(s) for your booking(s).";
        }
        
        return redirect()->route('guest.login')
            ->with('success', $message);
    }

    public function resend(Request $request)
    {
        $guest = auth()->guard('guest')->user();
        
        if ($guest->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }
        
        $guest->sendEmailVerificationNotification();
        
        return back()->with('success', 'Verification email sent! Please check your inbox.');
    }
}
