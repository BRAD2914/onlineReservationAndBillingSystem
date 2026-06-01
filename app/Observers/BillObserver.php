<?php

namespace App\Observers;

use App\Models\Bill;
use App\Models\Guest;
use App\Mail\GuestBookingNotificationBrevo;

class BillObserver
{
    // fire when a bill is first created
    public function created(Bill $bill)
    {
        // Skip if this bill was created as part of an online booking —
        // the booking confirmation email already contains the full bill details.
        $booking = $bill->booking;
        if ($booking && $booking->booking_source === 'online') {
            return;
        }

        $this->sendBillNotification($bill, 'created');
    }

    // fire when a bill is updated
    public function updated(Bill $bill)
    {
        // Receipt is now sent directly by BillController::verifyPayment — suppress here to avoid duplicate
        if ($bill->isDirty('payment_status') && $bill->payment_status === 'paid') {
            return;
        }

        // Suppress during bulk service request creation — one email sent by controller after loop
        if (\App\Observers\ServiceRequestObserver::$suppressEmail) {
            return;
        }

        // only notify on real charge changes, not every payment sync
        $significantFields = ['room_charges', 'additional_charges', 'total_amount', 'charges'];
        $hasChanges = collect($significantFields)->contains(fn($f) => $bill->isDirty($f));

        if ($hasChanges) {
            $this->sendBillNotification($bill, 'updated');
        }
    }

    // send bill notification email to guest
    private function sendBillNotification(Bill $bill, $action = 'created')
    {
        try {
            $booking = $bill->booking;
            
            if ($booking && $booking->guest_id) {
                $guest = Guest::find($booking->guest_id);
                
                if ($guest && $guest->email && filter_var($guest->email, FILTER_VALIDATE_EMAIL)) {
                    $brevoService = new \App\Services\BrevoService();
                    
                    $subject = $action === 'created' 
                        ? 'Your Bill is Ready - Casa Rafael Business Inn'
                        : 'Your Bill Has Been Updated - Casa Rafael Business Inn';
                    
                    $htmlContent = view('emails.bill-notification', [
                        'bill' => $bill,
                        'booking' => $booking,
                        'guest' => $guest,
                        'isUpdate' => $action === 'updated'
                    ])->render();
                    
                    $result = $brevoService->sendEmail(
                        $guest->email,
                        $guest->full_name,
                        $subject,
                        $htmlContent
                    );
                    
                    if ($result['success']) {
                        \Log::info("Bill {$action} notification sent to: {$guest->email} for bill #{$bill->id}");
                    } else {
                        \Log::error("Failed to send bill {$action} notification: " . $result['error']);
                    }
                } elseif ($guest && $guest->email && !filter_var($guest->email, FILTER_VALIDATE_EMAIL)) {
                    \Log::info("Bill {$action} notification not sent - invalid email format: {$guest->email}");
                }
            }
        } catch (\Exception $e) {
            \Log::error("Failed to send bill {$action} notification email: " . $e->getMessage());
        }
    }

    // send payment receipt when bill is fully paid
    private function sendPaymentReceipt(Bill $bill)
    {
        try {
            $booking = $bill->booking;
            
            if ($booking && $booking->guest_id) {
                $guest = Guest::find($booking->guest_id);
                
                if ($guest && $guest->email && filter_var($guest->email, FILTER_VALIDATE_EMAIL)) {
                    $brevoService = new \App\Services\BrevoService();
                    
                    $htmlContent = view('emails.payment-receipt', [
                        'bill' => $bill,
                        'booking' => $booking,
                        'guest' => $guest
                    ])->render();
                    
                    $result = $brevoService->sendEmail(
                        $guest->email,
                        $guest->full_name,
                        'Payment Receipt - Casa Rafael Business Inn',
                        $htmlContent
                    );
                    
                    if ($result['success']) {
                        \Log::info("Payment receipt sent to: {$guest->email} for bill #{$bill->id}");
                    } else {
                        \Log::error("Failed to send payment receipt: " . $result['error']);
                    }
                } elseif ($guest && $guest->email && !filter_var($guest->email, FILTER_VALIDATE_EMAIL)) {
                    \Log::info("Payment receipt not sent - invalid email format: {$guest->email}");
                }
            }
        } catch (\Exception $e) {
            \Log::error("Failed to send payment receipt email: " . $e->getMessage());
        }
    }
}
