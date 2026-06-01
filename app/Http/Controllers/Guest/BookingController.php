<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Booking;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Show booking form for logged-in guests
    public function create()
    {
        $guest = Auth::guard('guest')->user();
        $rooms = Room::where('status', 'available')->get();
        
        return view('guest.bookings.create', compact('rooms', 'guest'));
    }

    // Store a new booking from logged-in guest
    public function store(Request $request)
    {
        $guest = Auth::guard('guest')->user();
        
        $validated = $request->validate([
            'room_number' => 'required|exists:rooms,room_number',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'number_of_guests' => 'nullable|integer|min:1',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        // Check room availability
        $room = Room::where('room_number', $validated['room_number'])->first();
        
        // Check for conflicting bookings with proper same-day turnover logic
        // A room is available if: new check-in >= existing check-out OR new check-out <= existing check-in
        // Conflict exists only if the date ranges truly overlap
        $conflictingBooking = Booking::where('room_number', $validated['room_number'])
            ->where('status', '!=', 'cancelled')
            ->where('status', '!=', 'checked_out')
            ->where(function ($query) use ($validated) {
                // Conflict exists if: existing check-in < new check-out AND existing check-out > new check-in
                $query->where('check_in', '<', $validated['check_out'])
                      ->where('check_out', '>', $validated['check_in']);
            })
            ->exists();

        if ($conflictingBooking) {
            return back()->withErrors(['room_number' => 'This room is not available for the selected dates.'])->withInput();
        }

        // Calculate total amount
        $checkIn = new \DateTime($validated['check_in']);
        $checkOut = new \DateTime($validated['check_out']);
        $nights = $checkIn->diff($checkOut)->days;
        $totalAmount = $nights * $room->rate_per_night;

        // Create booking
        $booking = Booking::create([
            'guest_id' => $guest->id,
            'guest_name' => $guest->first_name . ' ' . $guest->last_name,
            'room_number' => $validated['room_number'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'room_rate' => $room->rate_per_night,
            'status' => 'pending',
            'notes' => $validated['special_requests'],
        ]);

        // Log activity
        ActivityLog::log(
            'booking_created_by_guest',
            "Guest {$guest->first_name} {$guest->last_name} created booking #{$booking->id} for room {$validated['room_number']}"
        );

        return redirect()->route('guest.bookings.show', $booking)->with('success', 'Your booking has been created successfully! Booking ID: #' . $booking->id);
    }

    // Show booking details
    public function show(Booking $booking)
    {
        $guest = Auth::guard('guest')->user();
        
        // Ensure guest can only view their own bookings
        if ($booking->guest_id !== $guest->id) {
            abort(403, 'Unauthorized access to booking.');
        }
        
        $booking->load('bill');
        
        return view('guest.bookings.show', compact('booking'));
    }

    // List all bookings for the logged-in guest
    public function index()
    {
        $guest = Auth::guard('guest')->user();
        $bookings = Booking::where('guest_id', $guest->id)
            ->with('bill')
            ->latest()
            ->paginate(10);
        
        return view('guest.bookings.index', compact('bookings'));
    }

    // Check room availability (AJAX)
    public function checkAvailability(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'required|exists:rooms,room_number',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
        ]);

        // Check for conflicting bookings with proper same-day turnover logic
        // A room is available if: new check-in >= existing check-out OR new check-out <= existing check-in
        $conflictingBooking = Booking::where('room_number', $validated['room_number'])
            ->where('status', '!=', 'cancelled')
            ->where('status', '!=', 'checked_out')
            ->where(function ($query) use ($validated) {
                // Conflict exists if the date ranges overlap (excluding same-day turnover)
                $query->where('check_in', '<', $validated['check_out'])
                      ->where('check_out', '>', $validated['check_in']);
            })
            ->exists();

        if ($conflictingBooking) {
            return response()->json([
                'available' => false,
                'message' => 'This room is not available for the selected dates. Please choose different dates or another room.'
            ]);
        }

        return response()->json([
            'available' => true,
            'message' => 'Room is available for your selected dates!'
        ]);
    }

    // Show edit form for guest's own booking
    public function edit(Booking $booking)
    {
        $guest = Auth::guard('guest')->user();
        
        // Ensure guest can only edit their own bookings
        if ($booking->guest_id !== $guest->id) {
            abort(403, 'Unauthorized access to booking.');
        }

        // Only allow editing if booking is pending or confirmed
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return redirect()->route('guest.bookings.show', $booking)
                ->with('error', 'You can only edit bookings that are pending or confirmed.');
        }

        // Get available rooms (including the current room)
        $rooms = Room::where(function($query) use ($booking) {
                $query->where('status', 'available')
                      ->orWhere('room_number', $booking->room_number);
            })
            ->orderBy('room_number')
            ->get();
        
        return view('guest.bookings.edit', compact('booking', 'rooms', 'guest'));
    }

    // Update guest's own booking
    public function update(Request $request, Booking $booking)
    {
        $guest = Auth::guard('guest')->user();
        
        // Ensure guest can only update their own bookings
        if ($booking->guest_id !== $guest->id) {
            abort(403, 'Unauthorized access to booking.');
        }

        // Only allow updating if booking is pending or confirmed
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return redirect()->route('guest.bookings.show', $booking)
                ->with('error', 'You can only edit bookings that are pending or confirmed.');
        }

        $validated = $request->validate([
            'room_number' => 'required|exists:rooms,room_number',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'number_of_guests' => 'nullable|integer|min:1',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        // Check room availability (excluding current booking)
        $room = Room::where('room_number', $validated['room_number'])->first();
        
        $conflictingBooking = Booking::where('room_number', $validated['room_number'])
            ->where('id', '!=', $booking->id) // Exclude current booking
            ->where('status', '!=', 'cancelled')
            ->where('status', '!=', 'checked_out')
            ->where(function ($query) use ($validated) {
                $query->where('check_in', '<', $validated['check_out'])
                      ->where('check_out', '>', $validated['check_in']);
            })
            ->exists();

        if ($conflictingBooking) {
            return back()->withErrors(['room_number' => 'This room is not available for the selected dates.'])->withInput();
        }

        // Update booking
        $booking->update([
            'room_number' => $validated['room_number'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'room_rate' => $room->rate_per_night,
            'notes' => $validated['special_requests'],
        ]);

        // Log activity
        ActivityLog::log(
            'booking_updated_by_guest',
            "Guest {$guest->first_name} {$guest->last_name} updated booking #{$booking->id}"
        );

        return redirect()->route('guest.bookings.show', $booking)
            ->with('success', 'Your booking has been updated successfully!');
    }

    // Request cancellation — notifies staff instead of cancelling directly.
    public function cancel(Booking $booking)
    {
        $guest = Auth::guard('guest')->user();

        if ($booking->guest_id !== $guest->id) {
            abort(403, 'Unauthorized access to booking.');
        }

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return redirect()->route('guest.bookings.show', $booking)
                ->with('error', 'Only pending or confirmed bookings can be cancelled.');
        }

        // Mark as cancellation requested via notes, don't change status
        $booking->update([
            'notes' => trim(($booking->notes ? $booking->notes . "\n" : '') .
                '[CANCELLATION REQUESTED by guest on ' . now()->format('M d, Y g:i A') . ']'),
        ]);

        ActivityLog::log(
            'cancellation_requested',
            "Guest {$guest->first_name} {$guest->last_name} requested cancellation for Booking #{$booking->id}"
        );

        // Notify staff via email
        try {
            $staffEmails = \App\Models\User::whereIn('role', ['system_admin', 'front_desk'])
                ->pluck('email')->filter()->values();

            $html = view('emails.cancellation-request', [
                'booking' => $booking,
                'guest'   => $guest,
            ])->render();

            foreach ($staffEmails as $email) {
                (new \App\Services\BrevoService())->sendEmail(
                    $email,
                    'Casa Rafael Staff',
                    'Cancellation Request — Booking #' . str_pad($booking->id, 6, '0', STR_PAD_LEFT),
                    $html
                );
            }
        } catch (\Exception $e) {
            \Log::error('Cancellation request email failed: ' . $e->getMessage());
        }

        return redirect()->route('guest.bookings.show', $booking)
            ->with('success', 'Your cancellation request has been submitted. Our team will review it and contact you shortly.');
    }
}
