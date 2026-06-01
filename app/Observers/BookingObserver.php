<?php

namespace App\Observers;

use App\Models\Booking;
use App\Models\Bill;
use App\Models\Room;

class BookingObserver
{
    // auto-generate a bill when a booking is confirmed
    public function updated(Booking $booking)
    {
        if ($booking->isDirty('status') && $booking->status === 'confirmed') {
            // skip if bill already exists
            if ($booking->bill) {
                return;
            }

            $this->generateBill($booking);
        }
    }

    private function generateBill(Booking $booking)
    {
        $room = Room::where('room_number', $booking->room_number)->first();
        $ratePerNight = $booking->room_rate ?? ($room?->rate_per_night ?? 0);

        $nights      = max(1, $booking->check_in->diffInDays($booking->check_out));
        $roomCharges = $ratePerNight * $nights;
        $tax         = round($roomCharges * (12 / 112), 2); // vat is already included in the rate

        Bill::create([
            'booking_id'         => $booking->id,
            'guest_id'           => $booking->guest_id,
            'room_charges'       => $roomCharges,
            'additional_charges' => 0,
            'tax'                => $tax,
            'total_amount'       => $roomCharges,
            'paid_amount'        => 0,
            'payment_status'     => 'unpaid',
            'payment_method'     => null,
            'notes'              => 'Auto-generated on booking confirmation',
            'charges'            => [
                [
                    'description' => 'Room ' . $booking->room_number . ' (' . $nights . ' night' . ($nights != 1 ? 's' : '') . ')',
                    'amount'      => $roomCharges,
                    'category'    => 'room',
                ],
            ],
        ]);

        \App\Models\ActivityLog::log(
            'bill_auto_generated',
            "Bill auto-generated for Booking #{$booking->id} upon confirmation"
        );
    }
}
