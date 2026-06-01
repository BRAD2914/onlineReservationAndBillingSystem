<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use App\Models\Guest;
use App\Mail\GuestBookingNotificationBrevo;
use App\Services\BookingActionService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RoomingChartController extends Controller
{
    public function __construct(private BookingActionService $bookingService) {}

    public function index(Request $request)
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::today();
        $days      = $request->filled('days') ? (int) $request->days : 14;
        $endDate   = $startDate->copy()->addDays($days - 1);

        $dateRange   = [];
        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            $dateRange[] = $currentDate->copy();
            $currentDate->addDay();
        }

        $roomsQuery = Room::orderBy('room_number');
        if ($request->filled('room_type')) {
            $roomsQuery->where('room_type', $request->room_type);
        }
        if ($request->filled('search')) {
            $roomsQuery->where('room_number', 'like', '%' . $request->search . '%');
        }
        $rooms = $roomsQuery->get();

        $bookingsQuery = Booking::with([
            'bill', 'guest',
            'serviceRequests' => fn($q) => $q->whereIn('status', ['pending', 'approved'])->orderBy('created_at', 'desc'),
        ])->whereNotIn('status', ['cancelled']);

        if ($request->filled('search')) {
            $search = $request->search;
            $bookingsQuery->where(fn($q) => $q
                ->where('id', 'like', "%{$search}%")
                ->orWhere('guest_name', 'like', "%{$search}%")
                ->orWhere('room_number', 'like', "%{$search}%")
            );
        }
        $bookings = $bookingsQuery->get();

        $today      = Carbon::today()->toDateString();
        $totalRooms = Room::count();

        $occupiedRoomNumbers = Booking::where('status', 'checked_in')
            ->where('check_in', '<=', $today)->where('check_out', '>', $today)
            ->pluck('room_number')->unique();

        $unavailableRoomNumbers = Booking::whereIn('status', ['checked_in', 'confirmed'])
            ->where('check_in', '<=', $today)->where('check_out', '>', $today)
            ->pluck('room_number')->unique();

        $occupiedToday  = $occupiedRoomNumbers->count();
        $availableToday = max(0, $totalRooms - $unavailableRoomNumbers->count());
        $occupancyRate  = $totalRooms > 0 ? round(($occupiedToday / $totalRooms) * 100) : 0;
        $isAdmin        = false; // admin now has full rooming chart access

        // Confirmed bookings that haven't been assigned a room yet
        $unassignedBookings = Booking::with(['bill', 'guest'])
            ->where('status', 'confirmed')
            ->whereNull('room_number')
            ->orderBy('check_in')
            ->get();

        // All rooms (unfiltered) for the assign-room dropdown
        $allRooms = Room::orderBy('room_number')->get();

        return view('rooming-chart.index', compact(
            'rooms', 'bookings', 'dateRange', 'startDate', 'days', 'isAdmin',
            'totalRooms', 'occupiedToday', 'availableToday', 'occupancyRate',
            'unassignedBookings', 'allRooms'
        ));
    }

    public function bookingDetails(Request $request, $bookingId)
    {
        $booking = Booking::with(['guest', 'bill', 'serviceRequests.service'])->findOrFail($bookingId);

        $booking->service_requests = $booking->serviceRequests->map(fn($sr) => [
            'id'           => $sr->id,
            'service_name' => $sr->service?->name ?? ucwords(str_replace('_', ' ', $sr->service_type)),
            'description'  => $sr->description,
            'amount'       => $sr->amount,
            'status'       => $sr->status,
        ]);

        return response()->json($booking);
    }

    public function confirmBooking(Request $request, $bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        try {
            $booking->update(['status' => 'confirmed']);
            $this->bookingService->handleConfirm($booking->fresh());

            \App\Models\ActivityLog::log(
                'booking_confirmed',
                "Booking confirmed: {$booking->guest_name} - Room {$booking->room_number}",
                'Booking', $booking->id
            );

            return response()->json(['success' => true, 'message' => 'Booking confirmed successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to confirm booking'], 500);
        }
    }

    public function cancelBooking(Request $request, $bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        try {
            $booking->update(['status' => 'cancelled']);
            $this->bookingService->sendStatusEmail($booking, 'cancelled');

            \App\Models\ActivityLog::log(
                'booking_cancelled',
                "Booking cancelled: {$booking->guest_name} - Room {$booking->room_number}",
                'Booking', $booking->id
            );

            return response()->json(['success' => true, 'message' => 'Booking cancelled successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to cancel booking'], 500);
        }
    }

    public function extendStay(Request $request, $bookingId)
    {
        $request->validate(['extra_nights' => 'required|integer|min:1|max:30']);

        $booking = Booking::findOrFail($bookingId);

        if (in_array($booking->status, ['cancelled', 'checked_out'])) {
            return response()->json(['success' => false, 'message' => 'Cannot extend a cancelled or checked-out booking.'], 422);
        }

        $extraNights     = (int) $request->extra_nights;
        $currentCheckOut = \Carbon\Carbon::parse($booking->check_out);
        $newCheckOut     = $currentCheckOut->copy()->addDays($extraNights);
        $extraCharges    = $extraNights * $booking->room_rate;

        $room = Room::where('room_number', $booking->room_number)->first();
        if (!$room) {
            return response()->json(['success' => false, 'message' => 'Room not found.'], 422);
        }

        // Block if there is ANY booking ahead on this room after the current check-out
        $conflict = Booking::where('room_number', $booking->room_number)
            ->where('id', '!=', $booking->id)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->where('check_in', '>=', $currentCheckOut->toDateString())
            ->orderBy('check_in')
            ->first();

        if ($conflict) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot extend — Room ' . $booking->room_number . ' already has a booking on '
                    . \Carbon\Carbon::parse($conflict->check_in)->format('M d, Y') . '.',
            ], 422);
        }

        $booking->update(['check_out' => $newCheckOut->toDateString()]);

        // Update the bill and re-evaluate payment status
        if ($booking->bill) {
            $bill = $booking->bill;
            $newRoomCharges = $bill->room_charges + $extraCharges;
            $newTotal       = $newRoomCharges + ($bill->additional_charges ?? 0);
            $newTax         = round($newRoomCharges * (12 / 112), 2);

            $charges   = is_array($bill->charges) ? $bill->charges : [];
            $charges[] = [
                'description' => 'Extension — ' . $extraNights . ' extra night' . ($extraNights > 1 ? 's' : '') . ' (until ' . $newCheckOut->format('M d, Y') . ')',
                'amount'      => $extraCharges,
                'category'    => 'room',
            ];

            $paidAmount = (float) $bill->paid_amount;
            $newStatus  = $paidAmount >= $newTotal ? 'paid'
                        : ($paidAmount > 0 ? 'partial' : 'unpaid');

            $bill->update([
                'room_charges'   => $newRoomCharges,
                'tax'            => $newTax,
                'total_amount'   => $newTotal,
                'charges'        => $charges,
                'payment_status' => $newStatus,
            ]);
        }

        \App\Models\ActivityLog::log(
            'booking_extended',
            "Stay extended by {$extraNights} night(s): {$booking->guest_name} - Room {$booking->room_number}, new check-out: {$newCheckOut->format('M d, Y')}",
            'Booking', $booking->id
        );

        // Notify guest via email about the extension and updated bill
        try {
            $guest = $booking->fresh(['guest'])->guest;
            $bill  = $booking->fresh()->bill;
            if ($guest && $guest->email && filter_var($guest->email, FILTER_VALIDATE_EMAIL) && $bill) {
                $balance = max(0, (float)$bill->total_amount - (float)$bill->paid_amount);
                $html = view('emails.bill-updated-with-payment', [
                    'guest'          => $guest,
                    'booking'        => $booking->fresh(),
                    'bill'           => $bill,
                    'balance'        => $balance,
                    'minimumDue'     => $balance,
                    'paymentUrl'     => route('public.payment.show', $bill->id),
                    'paymentSettings'=> \App\Models\PaymentSetting::where('is_active', true)->get(),
                ])->render();

                (new \App\Services\BrevoService())->sendEmail(
                    $guest->email,
                    $guest->first_name . ' ' . $guest->last_name,
                    'Your Stay Has Been Extended — Updated Bill #' . str_pad($bill->id, 6, '0', STR_PAD_LEFT) . ' | Casa Rafael',
                    $html
                );
            }
        } catch (\Exception $e) {
            \Log::error('Stay extension email failed: ' . $e->getMessage());
        }

        return response()->json([
            'success'       => true,
            'message'       => 'Stay extended by ' . $extraNights . ' night' . ($extraNights > 1 ? 's' : '') . '. New check-out: ' . $newCheckOut->format('M d, Y'),
            'new_check_out' => $newCheckOut->format('M d, Y'),
        ]);
    }

    public function assignRoom(Request $request, $bookingId)
    {
        $request->validate(['room_number' => 'required|exists:rooms,room_number']);

        $booking = Booking::findOrFail($bookingId);

        if ($booking->status !== 'confirmed') {
            return response()->json(['success' => false, 'message' => 'Only confirmed bookings can be assigned a room.'], 422);
        }

        $room = Room::where('room_number', $request->room_number)->first();

        // Check the room isn't already taken for these dates
        if (!$room->isAvailableForDates($booking->check_in, $booking->check_out, '14:00', '12:00', $booking->id)) {
            return response()->json(['success' => false, 'message' => 'Room ' . $room->room_number . ' is already booked for those dates.'], 422);
        }

        $booking->update([
            'room_number' => $room->room_number,
            'room_type'   => $room->room_type,
            'room_rate'   => $room->rate_per_night,
        ]);

        // Sync the bill to reflect the new room's rate
        $this->bookingService->syncBillOnConfirm($booking->fresh());

        \App\Models\ActivityLog::log(
            'booking_room_assigned',
            "Room {$room->room_number} assigned to Booking #{$booking->id} ({$booking->guest_name})",
            'Booking', $booking->id
        );

        return response()->json([
            'success' => true,
            'message' => "Room {$room->room_number} assigned to {$booking->guest_name}.",
        ]);
    }

    public function checkIn(Request $request, $bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        $booking->update(['status' => 'checked_in']);

        \App\Models\ActivityLog::log(
            'booking_checked_in',
            "Guest checked in: {$booking->guest_name} - Room {$booking->room_number}, Time: " . now()->format('M d, Y g:i A'),
            'Booking', $booking->id
        );

        $this->bookingService->sendStatusEmail($booking, 'checked_in', true);

        $msg = 'Guest checked in successfully! Check-in time: ' . now()->format('M d, Y g:i A');
        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => $msg])
            : redirect()->back()->with('success', $msg);
    }

    public function checkOut(Request $request, $bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        $booking->update(['status' => 'checked_out', 'check_out_time' => now()->format('H:i:s')]);

        \App\Models\ActivityLog::log(
            'booking_checked_out',
            "Guest checked out: {$booking->guest_name} - Room {$booking->room_number}, Time: " . now()->format('M d, Y g:i A'),
            'Booking', $booking->id
        );

        $this->bookingService->sendStatusEmail($booking, 'checked_out', true);

        $msg = 'Guest checked out successfully! Check-out time: ' . now()->format('M d, Y g:i A');
        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => $msg])
            : redirect()->back()->with('success', $msg);
    }

    public function updateStatus(Request $request, $bookingId)
    {
        $booking   = Booking::findOrFail($bookingId);
        $validated = $request->validate(['status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled']);

        $oldStatus = $booking->status;
        $newStatus = $validated['status'];
        $booking->update(['status' => $newStatus]);

        \App\Models\ActivityLog::log(
            'booking_status_updated',
            "Booking status changed from {$oldStatus} to {$newStatus}: {$booking->guest_name} - Room {$booking->room_number}",
            'Booking', $booking->id
        );

        if ($oldStatus !== $newStatus && in_array($newStatus, ['confirmed', 'checked_in', 'checked_out', 'cancelled'])) {
            $requireVerified = in_array($newStatus, ['checked_in', 'checked_out']);
            $this->bookingService->sendStatusEmail($booking, $newStatus, $requireVerified);
        }

        $msg = 'Booking status updated successfully!';
        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => $msg])
            : redirect()->back()->with('success', $msg);
    }
}
