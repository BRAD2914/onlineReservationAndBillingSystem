<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\BrevoService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendPaymentReminders extends Command
{
    protected $signature   = 'bookings:send-payment-reminders';
    protected $description = 'send daily payment reminder emails to guests with unpaid bills before check-in';

    public function handle(): void
    {
        // find pending/confirmed bookings with no payment proof and check-in is in the future
        $bookings = Booking::whereIn('status', ['pending', 'confirmed'])
            ->whereDate('check_in', '>', Carbon::today()->toDateString())
            ->whereHas('bill', fn($q) => $q->whereRaw('paid_amount = 0')
                ->whereNull('payment_proof'))
            ->with(['bill', 'guest'])
            ->get();

        if ($bookings->isEmpty()) {
            $this->info('No payment reminders to send.');
            return;
        }

        $brevo = new BrevoService();
        $sent  = 0;

        foreach ($bookings as $booking) {
            $guest = $booking->guest;
            if (!$guest || !$guest->email) continue;

            $daysUntilCheckin = Carbon::today()->diffInDays($booking->check_in);
            $paymentUrl       = route('public.payment.show', $booking->bill->id);

            try {
                $html = view('emails.payment-reminder', [
                    'booking'          => $booking,
                    'guest'            => $guest,
                    'bill'             => $booking->bill,
                    'daysUntilCheckin' => $daysUntilCheckin,
                    'paymentUrl'       => $paymentUrl,
                ])->render();

                $result = $brevo->sendEmail(
                    $guest->email,
                    $guest->full_name,
                    "Payment Reminder — Booking #" . str_pad($booking->id, 6, '0', STR_PAD_LEFT) . " | Casa Rafael",
                    $html
                );

                if ($result['success']) {
                    $sent++;
                    $this->info("Reminder sent to {$guest->email} for booking #{$booking->id} (check-in in {$daysUntilCheckin} day(s))");
                } else {
                    $this->warn("Failed to send reminder for booking #{$booking->id}: " . $result['error']);
                }
            } catch (\Exception $e) {
                \Log::error("Payment reminder failed for booking #{$booking->id}: " . $e->getMessage());
                $this->warn("Error for booking #{$booking->id}: " . $e->getMessage());
            }
        }

        $this->info("Done. Sent {$sent} reminder(s).");
    }
}
