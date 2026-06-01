<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Bill;
use App\Models\Room;
use App\Models\Guest;
use App\Mail\GuestBookingNotificationBrevo;
use Carbon\Carbon;

class BookingActionService
{
    // recalculate and update the bill when a booking is confirmed
    // handles regular rooms (nights x rate) and function halls (1 day flat)
    public function syncBillOnConfirm(Booking $booking): void
    {
        $bill = $booking->bill;
        if (!$bill) return;

        $room = Room::where('room_number', $booking->room_number)->first();
        if (!$room) return;

        $isFH        = stripos($room->room_type, 'function hall') !== false;
        $checkIn     = Carbon::parse($booking->check_in);
        $checkOut    = Carbon::parse($booking->check_out);
        $nights      = $isFH ? 1 : max(1, $checkIn->diffInDays($checkOut));
        $rate        = (float) $booking->room_rate;
        $roomCharges = $nights * $rate;
        $tax         = round($roomCharges * (12 / 112), 2);

        $label = $isFH
            ? ucwords(str_replace('_', ' ', $room->room_type)) . ' — Room ' . $room->room_number . ' (' . $checkIn->format('M j, Y') . ')'
            : ucwords(str_replace('_', ' ', $room->room_type)) . ' — Room ' . $room->room_number . ' (' . $nights . ' night' . ($nights != 1 ? 's' : '') . ')';

        $bill->update([
            'room_charges' => $roomCharges,
            'tax'          => $tax,
            'total_amount' => $roomCharges,
            'charges'      => [
                ['description' => $label, 'amount' => $roomCharges, 'category' => 'room'],
            ],
        ]);

        $bill->syncPaidAmount();
    }

    // send payment link email for function hall bookings after confirmation
    public function sendPaymentLinkEmail(Booking $booking): void
    {
        try {
            $bill  = $booking->bill;
            $guest = $booking->guest_id ? Guest::find($booking->guest_id) : null;
            $email = $guest?->email ?? null;

            if (!$bill || !$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) return;

            $payUrl    = route('public.payment.show', $bill);
            $guestName = $booking->guest_name;
            $eventDate = Carbon::parse($booking->check_in)->format('F j, Y');
            $total     = '₱' . number_format($bill->total_amount, 2);

            $html = view('emails.event-payment-link', compact(
                'booking', 'bill', 'guestName', 'eventDate', 'total', 'payUrl'
            ))->render();

            (new BrevoService())->sendEmail(
                $email,
                $guestName,
                'Your Function Hall Booking is Confirmed — Complete Your Payment',
                $html
            );
        } catch (\Exception $e) {
            \Log::error('Failed to send payment link email: ' . $e->getMessage());
        }
    }

    // send status change email to guest when booking status updates
    public function sendStatusEmail(Booking $booking, string $type, bool $requireVerified = false): void
    {
        try {
            $booking = $booking->fresh(['guest']);
            $guest   = $booking->guest_id ? Guest::find($booking->guest_id) : null;

            if (!$guest || !$guest->email || !filter_var($guest->email, FILTER_VALIDATE_EMAIL)) return;
            if ($requireVerified && !$guest->hasVerifiedEmail()) return;

            (new GuestBookingNotificationBrevo($booking, $type))->send($guest->email);
        } catch (\Exception $e) {
            \Log::error("Failed to send {$type} email for booking #{$booking->id}: " . $e->getMessage());
        }
    }

    // run all confirm logic: sync bill and send emails
    public function handleConfirm(Booking $booking): void
    {
        $fresh = $booking->fresh();
        $this->syncBillOnConfirm($fresh);

        $room = Room::where('room_number', $fresh->room_number)->first();
        if ($room && stripos($room->room_type, 'function hall') !== false) {
            $this->sendPaymentLinkEmail($fresh);
        }

        $this->sendStatusEmail($fresh, 'confirmed');
    }
}
