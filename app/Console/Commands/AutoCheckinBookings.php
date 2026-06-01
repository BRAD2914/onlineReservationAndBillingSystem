<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class AutoCheckinBookings extends Command
{
    protected $signature   = 'bookings:auto-checkin';
    protected $description = 'Automatically check in confirmed bookings at 2:00 PM on their check-in date';

    public function handle(): int
    {
        $today = now()->toDateString();

        // Target confirmed bookings whose check-in date is today
        $bookings = Booking::where('status', 'confirmed')
            ->whereDate('check_in', $today)
            ->with(['room'])
            ->get();

        if ($bookings->isEmpty()) {
            $this->info('No bookings to auto check-in.');
            return 0;
        }

        $count = 0;

        foreach ($bookings as $booking) {
            try {
                $booking->update(['status' => 'checked_in']);

                // Mark the room as occupied
                Room::where('room_number', $booking->room_number)
                    ->where('status', 'available')
                    ->update(['status' => 'occupied']);

                \App\Models\ActivityLog::log(
                    'booking_auto_checkin',
                    "Booking #{$booking->id} (Room {$booking->room_number}) automatically checked in at 2:00 PM on {$booking->check_in->format('M d, Y')}",
                    'Booking',
                    $booking->id
                );

                $this->info("Checked in Booking #{$booking->id} — Room {$booking->room_number}");
                $count++;

            } catch (\Exception $e) {
                Log::error("Auto check-in failed for Booking #{$booking->id}: " . $e->getMessage());
                $this->error("Failed Booking #{$booking->id}: " . $e->getMessage());
            }
        }

        $this->info("Auto check-in complete: {$count} booking(s) processed.");
        return 0;
    }
}
