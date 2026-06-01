<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class AutoCheckoutBookings extends Command
{
    protected $signature   = 'bookings:auto-checkout';
    protected $description = 'Automatically check out bookings whose check-out date has passed';

    public function handle(): int
    {
        $today = now()->startOfDay();

        // Target bookings that are still active but check_out date is in the past
        $bookings = Booking::whereIn('status', ['confirmed', 'checked_in'])
            ->whereDate('check_out', '<', $today)
            ->with(['guest', 'bill'])
            ->get();

        if ($bookings->isEmpty()) {
            $this->info('No bookings to auto-checkout.');
            return 0;
        }

        $count = 0;

        foreach ($bookings as $booking) {
            try {
                $booking->update(['status' => 'checked_out']);

                // Free up the room if it was marked occupied
                Room::where('room_number', $booking->room_number)
                    ->where('status', 'occupied')
                    ->update(['status' => 'available']);

                \App\Models\ActivityLog::log(
                    'booking_auto_checkout',
                    "Booking #{$booking->id} (Room {$booking->room_number}) automatically checked out — check-out date was {$booking->check_out->format('M d, Y')}",
                    'Booking',
                    $booking->id
                );

                $this->info("Checked out Booking #{$booking->id} — Room {$booking->room_number}");
                $count++;

            } catch (\Exception $e) {
                Log::error("Auto-checkout failed for Booking #{$booking->id}: " . $e->getMessage());
                $this->error("Failed Booking #{$booking->id}: " . $e->getMessage());
            }
        }

        $this->info("Auto-checkout complete: {$count} booking(s) processed.");
        return 0;
    }
}
