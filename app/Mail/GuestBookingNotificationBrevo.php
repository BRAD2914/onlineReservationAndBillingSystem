<?php

namespace App\Mail;

use App\Models\Booking;
use App\Services\BrevoService;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;

class GuestBookingNotificationBrevo
{
    use Queueable, SerializesModels;

    public $booking;
    public $guest;
    public $notificationType;

    // set up the booking and notification type
    public function __construct(Booking $booking, $notificationType = 'created')
    {
        $this->booking = $booking;
        $this->guest = $booking->guest;
        $this->notificationType = $notificationType;
    }

    // send the email via brevo api
    public function send($toEmail)
    {
        $subjects = [
            'created' => 'Booking Confirmation',
            'confirmed' => 'Booking Confirmed',
            'checked_in' => 'Check-in Confirmation',
            'checked_out' => 'Check-out Confirmation',
            'cancelled' => 'Booking Cancellation',
        ];

        $subject = $subjects[$this->notificationType] ?? 'Booking Notification';
        $subject .= ' - Booking #' . $this->booking->id;

        // Render the HTML content
        $htmlContent = view('emails.guest-booking-notification', [
            'booking' => $this->booking,
            'guest' => $this->guest,
            'notificationType' => $this->notificationType,
        ])->render();

        // Send via Brevo API
        $brevoService = new BrevoService();
        return $brevoService->sendEmail(
            $toEmail,
            $this->booking->guest_name,
            $subject,
            $htmlContent
        );
    }
}
