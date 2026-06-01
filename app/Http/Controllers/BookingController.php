<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Bill;
use App\Models\Room;
use App\Models\Guest;
use App\Mail\GuestBookingNotificationBrevo;
use App\Services\BookingActionService;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function __construct(private BookingActionService $bookingService) {}

    public function index(Request $request)
    {
        $query = Booking::with(['guest', 'bill']);

        // filter by cancellation requests if needed
        if ($request->get('filter') === 'cancellation_requests') {
            $query->where('notes', 'like', '%[CANCELLATION REQUESTED%');
        }

        // search by id, name, room, email or phone
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('guest_name', 'like', "%{$search}%")
                  ->orWhere('room_number', 'like', "%{$search}%")
                  ->orWhereHas('guest', fn($gq) => $gq->where('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%"));
            });
        }

        // count pending cancellation requests for the alert banner
        $cancellationCount = Booking::where('notes', 'like', '%[CANCELLATION REQUESTED%')
            ->whereNotIn('status', ['cancelled', 'checked_out'])
            ->count();

        $bookings = $query->latest()->paginate(10)->withQueryString();
        return view('bookings.index', compact('bookings', 'cancellationCount'));
    }

    public function create()
    {
        $rooms  = Room::whereIn('status', ['available'])->orderBy('room_number')->get();
        $guests = Guest::orderBy('first_name')->orderBy('last_name')->get();
        return view('bookings.create', compact('rooms', 'guests'));
    }

    public function store(StoreBookingRequest $request)
    {
        $validated = $request->validated();

        try {
            return \DB::transaction(function () use ($validated) {
                // lock the room row so no one else can grab it at the same time
                $room = Room::where('room_number', $validated['room_number'])->lockForUpdate()->first();

                if (!$room) {
                    return back()->withErrors(['room_number' => 'Room not found.'])->withInput();
                }

                // function hall can only be booked for a single day
                if (stripos($room->room_type, 'function hall') !== false && $validated['check_in'] !== $validated['check_out']) {
                    return back()->withErrors(['check_out' => 'Function Hall bookings must be for a single date only.'])->withInput();
                }

                // check if room is available before creating the booking
                if (!$room->isAvailableForDates($validated['check_in'], $validated['check_out'], '14:00', '12:00')) {
                    return back()->withErrors(['room_number' => 'Room ' . $validated['room_number'] . ' is not available for the selected dates.'])->withInput();
                }

                $validated['created_by_user_id'] = auth()->id();
                $validated['check_in_time']      = '14:00';
                $validated['check_out_time']     = '12:00';

                $booking = Booking::create($validated);

                // calculate total based on number of nights
                $nights      = max(1, Carbon::parse($validated['check_in'])->diffInDays($validated['check_out']));
                $roomCharges = $validated['room_rate'] * $nights;

                Bill::create([
                    'booking_id'   => $booking->id,
                    'guest_id'     => $booking->guest_id,
                    'room_charges' => $roomCharges,
                    'tax'          => 0,
                    'total_amount' => $roomCharges,
                ]);

                // try to send confirmation email to guest
                $msg = '(No guest email found)';
                try {
                    $fresh = $booking->fresh(['guest']);
                    $email = $fresh->guest?->email;
                    if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $result = (new GuestBookingNotificationBrevo($fresh, 'created'))->send($email);
                        $msg = $result['success'] ? "Confirmation email sent to {$email}" : "(Email sending failed)";
                    }
                } catch (\Exception $e) {
                    \Log::error('Booking email failed: ' . $e->getMessage());
                    $msg = '(Email sending failed)';
                }

                return redirect()->route('bookings.index')->with('success', "Booking created successfully! {$msg}");
            });
        } catch (\Exception $e) {
            \Log::error('Booking creation failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Unable to complete booking. Please try again.'])->withInput();
        }
    }

    public function show(Booking $booking)
    {
        $booking->load(['guest', 'bill', 'serviceRequests']);
        if (request()->expectsJson()) {
            return response()->json($booking);
        }
        return view('bookings.edit', [
            'booking' => $booking,
            'rooms'   => Room::where(fn($q) => $q->whereIn('status', ['available'])->orWhere('room_number', $booking->room_number))->orderBy('room_number')->get(),
            'guests'  => Guest::orderBy('first_name')->orderBy('last_name')->get(),
        ]);
    }

    public function edit(Booking $booking)
    {
        // include the current room even if it's not available so it shows in the dropdown
        $rooms  = Room::where(fn($q) => $q->whereIn('status', ['available'])->orWhere('room_number', $booking->room_number))->orderBy('room_number')->get();
        $guests = Guest::orderBy('first_name')->orderBy('last_name')->get();
        return view('bookings.edit', compact('booking', 'rooms', 'guests'));
    }

    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        $validated = $request->validated();

        try {
            return \DB::transaction(function () use ($validated, $booking) {
                $room = Room::where('room_number', $validated['room_number'])->lockForUpdate()->first();

                if (!$room) {
                    return back()->withErrors(['room_number' => 'Room not found.'])->withInput();
                }

                if (stripos($room->room_type, 'function hall') !== false && $validated['check_in'] !== $validated['check_out']) {
                    return back()->withErrors(['check_out' => 'Function Hall bookings must be for a single date only.'])->withInput();
                }

                // exclude current booking when checking availability so it doesn't conflict with itself
                if (!$room->isAvailableForDates($validated['check_in'], $validated['check_out'], '14:00', '12:00', $booking->id)) {
                    return back()->withErrors(['room_number' => 'Room ' . $validated['room_number'] . ' is not available for the selected dates.'])->withInput();
                }

                $oldStatus = $booking->status;
                $booking->update(array_merge($validated, ['check_in_time' => '14:00', 'check_out_time' => '12:00']));
                $newStatus = $validated['status'];

                // send email if status changed to something meaningful
                if ($oldStatus !== $newStatus && in_array($newStatus, ['confirmed', 'checked_in', 'checked_out', 'cancelled'])) {
                    $this->bookingService->sendStatusEmail($booking, $newStatus);
                }

                // sync the bill if confirmed or if dates/room/rate changed
                if ($newStatus === 'confirmed' || $booking->wasChanged(['check_in', 'check_out', 'room_rate', 'room_number'])) {
                    $this->bookingService->syncBillOnConfirm($booking->fresh());
                }

                return redirect()->route('bookings.index')->with('success', 'Booking updated successfully');
            });
        } catch (\Exception $e) {
            \Log::error('Booking update failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Unable to update booking. Please try again.'])->withInput();
        }
    }

    public function destroy(Booking $booking)
    {
        $reason = request('delete_reason', 'No reason provided');

        // log who deleted it and why before removing
        \App\Models\ActivityLog::log(
            'booking_deleted',
            "Booking #{$booking->id} deleted for guest '{$booking->guest_name}' (Room {$booking->room_number}). Reason: {$reason}"
        );

        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully');
    }

    public function confirmBooking(Booking $booking)
    {
        try {
            $booking->update(['status' => 'confirmed']);
            $this->bookingService->handleConfirm($booking->fresh());

            return response()->json(['success' => true, 'message' => 'Booking confirmed successfully', 'status' => 'confirmed']);
        } catch (\Exception $e) {
            \Log::error('Failed to confirm booking: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to confirm booking'], 500);
        }
    }

    public function cancelBooking(Booking $booking)
    {
        try {
            $booking->update(['status' => 'cancelled']);
            $this->bookingService->sendStatusEmail($booking, 'cancelled');

            return response()->json(['success' => true, 'message' => 'Booking cancelled successfully', 'status' => 'cancelled']);
        } catch (\Exception $e) {
            \Log::error('Failed to cancel booking: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to cancel booking'], 500);
        }
    }
}
