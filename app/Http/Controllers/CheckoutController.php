<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Bill;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        // Get active bookings for the guest
        $guest = auth()->guard('guest')->user();
        $query = $guest->bookings()
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->with(['bill']);
        
        // Apply filters
        if ($request->filled('room_number')) {
            $query->where('room_number', $request->room_number);
        }
        
        if ($request->filled('payment_status')) {
            $ps = $request->payment_status;
            $query->whereHas('bill', function($q) use ($ps) {
                if ($ps === 'paid') {
                    $q->whereRaw('paid_amount >= total_amount AND total_amount > 0');
                } elseif ($ps === 'partial') {
                    $q->whereRaw('paid_amount > 0 AND paid_amount < total_amount');
                } elseif ($ps === 'unpaid') {
                    $q->whereRaw('paid_amount = 0');
                }
            });
        }
        
        $activeBookings = $query->latest()->get();

        return view('checkout.index', compact('activeBookings'));
    }

    public function show($bookingId)
    {
        $guest = auth()->guard('guest')->user();
        $booking = $guest->bookings()
            ->where('id', $bookingId)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->with(['bill'])
            ->firstOrFail();

        // Get service requests for this booking
        $serviceRequests = ServiceRequest::where('booking_id', $booking->id)
            ->whereIn('status', ['approved', 'completed'])
            ->get();

        // Calculate totals
        $roomCharges = $booking->room_rate * $booking->check_in->diffInDays($booking->check_out);
        $serviceCharges = $serviceRequests->sum('amount');
        $subtotal = $roomCharges + $serviceCharges;
        $tax = $subtotal * 0.12; // 12% tax
        $total = $subtotal + $tax;

        $amountPaid = $booking->bill ? $booking->bill->paid_amount : 0;
        $balance = $total - $amountPaid;

        return view('checkout.show', compact(
            'booking',
            'serviceRequests',
            'roomCharges',
            'serviceCharges',
            'subtotal',
            'tax',
            'total',
            'amountPaid',
            'balance'
        ));
    }

    public function process(Request $request, $bookingId)
    {
        $guest = auth()->guard('guest')->user();
        $booking = $guest->bookings()
            ->where('id', $bookingId)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->firstOrFail();

        $validated = $request->validate([
            'amount_paid' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:100',
            'feedback' => 'nullable|string|max:1000',
        ]);

        // Get or create bill
        $bill = $booking->bill;
        
        if (!$bill) {
            // Calculate charges
            $serviceRequests = ServiceRequest::where('booking_id', $booking->id)
                ->whereIn('status', ['approved', 'completed'])
                ->get();

            $roomCharges = $booking->room_rate * $booking->check_in->diffInDays($booking->check_out);
            $additionalCharges = $serviceRequests->sum('amount');
            $subtotal = $roomCharges + $additionalCharges;
            $tax = $subtotal * 0.12;
            $total = $subtotal + $tax;

            $bill = Bill::create([
                'booking_id'         => $booking->id,
                'guest_id'           => $booking->guest_id,
                'room_charges'       => $roomCharges,
                'additional_charges' => $additionalCharges,
                'tax'                => $tax,
                'total_amount'       => $total,
                'paid_amount'        => 0,
                'payment_status'     => 'unpaid',
            ]);
        }

        // Smart payment status determination based on amount
        $amountPaid = $validated['amount_paid'];

        $bill->update([
            'paid_amount'    => $amountPaid,
            'payment_method' => $validated['payment_method'],
        ]);
        $bill->syncPaidAmount();

        // Automatically set check-out time to now
        $actualCheckOutTime = now();

        $booking->update([
            'status'         => 'checked_out',
            'check_out_time' => $actualCheckOutTime->format('H:i:s'),
            'notes'          => $booking->notes . "\n\nCheckout Feedback: " . ($validated['feedback'] ?? 'No feedback provided'),
        ]);

        // Log activity
        \App\Models\ActivityLog::log(
            'checkout_completed',
            "Guest checked out: {$booking->guest_name} - Room {$booking->room_number}, Check-out time: {$actualCheckOutTime->format('M d, Y g:i A')}, Payment status: {$bill->payment_status}, Amount paid: ₱" . number_format($amountPaid, 2),
            'Booking',
            $booking->id
        );

        return redirect()->route('checkout.receipt', $booking->id)
            ->with('success', 'Checkout completed successfully! Check-out time: ' . $actualCheckOutTime->format('M d, Y g:i A'));
    }

    public function receipt($bookingId)
    {
        $guest = auth()->guard('guest')->user();
        $booking = $guest->bookings()
            ->where('id', $bookingId)
            ->where('status', 'checked_out')
            ->with(['bill'])
            ->firstOrFail();

        $serviceRequests = ServiceRequest::where('booking_id', $booking->id)
            ->whereIn('status', ['approved', 'completed'])
            ->get();

        return view('checkout.receipt', compact('booking', 'serviceRequests'));
    }
}
