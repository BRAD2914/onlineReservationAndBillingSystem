<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Bill;
use App\Services\BrevoService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CancelUnpaidBookings extends Command
{
    protected $signature   = 'bookings:cancel-unpaid';
    protected $description = 'cancel pending bookings with unpaid bills 3 days before check-in (no-show prevention)';

    public function handle(): void
    {
        // find bookings checking in within 3 days that still have unpaid bills
        $cutoff = Carbon::today()->addDays(3)->toDateString();

        $bookings = Booking::whereIn('status', ['pending', 'confirmed'])
            ->whereDate('check_in', '<=', $cutoff)
            ->whereDate('check_in', '>=', Carbon::today()->toDateString())
            ->whereHas('bill', fn($q) => $q->whereRaw('paid_amount = 0'))
            ->with(['bill', 'guest'])
            ->get();

        if ($bookings->isEmpty()) {
            $this->info('No unpaid bookings to cancel.');
            return;
        }

        foreach ($bookings as $booking) {
            // mark booking as cancelled
            $booking->update(['status' => 'cancelled']);

            // log it
            \App\Models\ActivityLog::log(
                'booking_auto_cancelled',
                "Booking #{$booking->id} auto-cancelled (no-show) — unpaid bill 3 days before check-in on {$booking->check_in->format('M d, Y')}"
            );

            // notify guest by email
            try {
                $guest = $booking->guest;
                if ($guest && $guest->email) {
                    $html = view('emails.booking-cancelled-unpaid', [
                        'booking' => $booking,
                        'guest'   => $guest,
                    ])->render();

                    (new BrevoService())->sendEmail(
                        $guest->email,
                        $guest->full_name,
                        'Booking Cancelled — Unpaid Balance | Casa Rafael',
                        $html
                    );
                }
            } catch (\Exception $e) {
                \Log::error("Failed to send no-show cancellation email for booking #{$booking->id}: " . $e->getMessage());
            }

            $this->info("Cancelled booking #{$booking->id} for {$booking->guest_name} (check-in: {$booking->check_in->format('M d, Y')})");
        }

        $this->info("Done. Cancelled {$bookings->count()} unpaid booking(s).");
    }
}
