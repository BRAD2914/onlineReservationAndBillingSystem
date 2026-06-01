<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Booking;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class GuestBillController extends Controller
{
    public function myBills(Request $request)
    {
        $guest = auth()->guard('guest')->user();
        
        $query = Bill::whereHas('booking', function($q) use ($guest) {
            $q->where('guest_id', $guest->id);
        })
        ->with('booking')
        ->join('bookings', 'bills.booking_id', '=', 'bookings.id');
        
        // Apply filters
        if ($request->filled('payment_status')) {
            $ps = $request->payment_status;
            if ($ps === 'paid') {
                $query->whereRaw('bills.paid_amount >= bills.total_amount AND bills.total_amount > 0');
            } elseif ($ps === 'partial') {
                $query->whereRaw('bills.paid_amount > 0 AND bills.paid_amount < bills.total_amount');
            } elseif ($ps === 'unpaid') {
                $query->whereRaw('bills.paid_amount = 0');
            }
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('bookings.check_in', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('bookings.check_in', '<=', $request->date_to);
        }
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('bookings.room_number', 'like', '%' . $request->search . '%')
                  ->orWhere('bills.id', 'like', '%' . $request->search . '%');
            });
        }
        
        $bills = $query->orderBy('bookings.check_in', 'desc')
            ->select('bills.*')
            ->paginate(10)
            ->withQueryString();

        return view('guest.bills.index', compact('bills'));
    }

    public function showBill($id)
    {
        $guest = auth()->guard('guest')->user();
        
        $bill = Bill::whereHas('booking', function($query) use ($guest) {
            $query->where('guest_id', $guest->id);
        })->with('booking')->findOrFail($id);

        $serviceRequests = ServiceRequest::where('booking_id', $bill->booking_id)
            ->with('service')
            ->latest()
            ->get();

        $paymentSettings = \App\Models\PaymentSetting::active()->get();
        $balance = max(0, (float) $bill->total_amount - (float) ($bill->paid_amount ?? 0));

        return view('guest.bills.show', compact('bill', 'serviceRequests', 'paymentSettings', 'balance'));
    }

    public function makePayment(Request $request, $id)
    {
        $guest = auth()->guard('guest')->user();
        
        $bill = Bill::whereHas('booking', function($query) use ($guest) {
            $query->where('guest_id', $guest->id);
        })->findOrFail($id);

        $balance = max(0, (float) $bill->total_amount - (float) ($bill->paid_amount ?? 0));
        $minimumDue = min(round($balance * 0.20, 2), $balance);

        $validated = $request->validate([
            'amount_paid' => 'required|numeric|min:' . $minimumDue . '|max:' . $balance,
            'payment_method' => 'nullable|string|max:100',
        ], [
            'amount_paid.min' => 'Minimum payment is ₱' . number_format($minimumDue, 2) . ' (20% of balance due).',
            'amount_paid.max' => 'Amount cannot exceed the balance due of ₱' . number_format($balance, 2) . '.',
        ]);

        if ($balance <= 0) {
            return back()->withErrors(['amount_paid' => 'This bill is already fully paid.']);
        }

        $amountPaid    = $validated['amount_paid'];
        $newPaid       = (float) ($bill->paid_amount ?? 0) + $amountPaid;
        $paymentStatus = $newPaid >= (float) $bill->total_amount ? 'paid' : 'partial';

        $bill->update([
            'paid_amount'    => min($newPaid, (float) $bill->total_amount),
            'payment_status' => $paymentStatus,
            'payment_method' => $validated['payment_method'] ?? $bill->payment_method,
        ]);

        \App\Models\ActivityLog::log(
            'payment_made',
            "Guest payment updated to {$paymentStatus} for Bill #{$bill->id}. Amount paid: ₱" . number_format($amountPaid, 2)
        );

        return redirect()->route('guest.bills.show', $bill->id)
            ->with('success', 'Payment updated successfully!');
    }

    public function serviceRequests()
    {
        $guest = auth()->guard('guest')->user();
        
        // Get service requests through bookings
        $requests = ServiceRequest::whereHas('booking', function($query) use ($guest) {
            $query->where('guest_id', $guest->id);
        })
            ->with(['booking', 'service'])
            ->orderBy('created_at', 'desc')
            ->get();

        $activeBookings = Booking::where('guest_id', $guest->id)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->where('check_out', '>=', today())
            ->get();

        // Get active services grouped by category
        $services = \App\Models\Catalog::services()->active()->ordered()->get()->groupBy('category');

        return view('guest.service-requests.index', compact('requests', 'activeBookings', 'services'));
    }

    public function createServiceRequest()
    {
        $guest = auth()->guard('guest')->user();
        
        $activeBookings = Booking::where('guest_id', $guest->id)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->where('check_out', '>=', today())
            ->get();

        if ($activeBookings->isEmpty()) {
            return redirect()->route('guest.service-requests.index')
                ->with('error', 'You need an active booking to request services.');
        }

        // Get active services grouped by category, and chargeable amenities
        $services = \App\Models\Catalog::services()->active()->ordered()->get()->groupBy('category');
        $categories = \App\Models\Catalog::getServiceCategories();
        $amenities = \App\Models\Catalog::amenities()->active()->ordered()->chargeable()->get();

        return view('guest.service-requests.create', compact('activeBookings', 'services', 'categories', 'amenities'));
    }

    public function storeServiceRequest(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'services' => 'required|array|min:1',
            'services.*.service_id' => 'required|exists:amenities_and_services,id',
            'services.*.service_type' => 'required|string',
            'services.*.quantity' => 'required|integer|min:1',
            'services.*.notes' => 'nullable|string|max:500',
            'general_notes' => 'nullable|string|max:1000',
        ]);

        $guest = auth()->guard('guest')->user();

        // Verify booking belongs to guest
        $booking = Booking::where('id', $validated['booking_id'])
            ->where('guest_id', $guest->id)
            ->firstOrFail();

        $createdRequests = [];

        // Suppress per-item emails — send one after the loop
        \App\Observers\ServiceRequestObserver::$suppressEmail = true;

        // Create a service request for each selected service
        foreach ($validated['services'] as $serviceData) {
            $service = \App\Models\Catalog::findOrFail($serviceData['service_id']);
            $quantity = $serviceData['quantity'];
            $amount = $service->price * $quantity;
            
            $description = $serviceData['notes'] ?? '';
            if (!empty($validated['general_notes'])) {
                $description .= ($description ? "\n\n" : '') . "General Notes: " . $validated['general_notes'];
            }
            if (empty($description)) {
                $description = $service->description ?? $service->name;
            }

            $serviceRequest = ServiceRequest::create([
                'booking_id'         => $validated['booking_id'],
                'service_id'         => $serviceData['service_id'],
                'created_by_user_id' => null,
                'service_type'       => $serviceData['service_type'],
                'description'        => $description,
                'amount'             => $amount,
                'status'             => 'pending',
            ]);

            $createdRequests[] = $serviceRequest;
        }

        \App\Observers\ServiceRequestObserver::$suppressEmail = false;

        \App\Models\ActivityLog::log(
            'service_created',
            "Guest created " . count($createdRequests) . " service request(s) for Booking #{$booking->id}",
            'ServiceRequest',
            $booking->id
        );

        return redirect()->route('guest.service-requests.index')
            ->with('success', count($createdRequests) . ' service request(s) submitted successfully! Staff will review them shortly.');
    }

    public function uploadPaymentProof(Request $request, $id)
    {
        $guest = auth()->guard('guest')->user();

        $bill = Bill::whereHas('booking', function($query) use ($guest) {
            $query->where('guest_id', $guest->id);
        })->findOrFail($id);

        $rules = [
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ];

        // only require terms checkbox if guest hasn't accepted yet
        if (!$guest->terms_accepted_at) {
            $rules['agree_terms'] = 'accepted';
        }

        $request->validate($rules, [
            'agree_terms.accepted' => 'You must agree to the Payment Terms before submitting.',
        ]);

        // mark terms as accepted on first submission
        if (!$guest->terms_accepted_at) {
            $guest->update(['terms_accepted_at' => now()]);
        }

        // Delete old proof if exists
        if ($bill->payment_proof && file_exists(public_path('storage/payment_proofs/' . $bill->payment_proof))) {
            unlink(public_path('storage/payment_proofs/' . $bill->payment_proof));
        }

        // Store the new file
        $fileName = 'bill_' . $bill->id . '_' . time() . '.' . $request->file('payment_proof')->getClientOriginalExtension();
        $request->file('payment_proof')->move(public_path('storage/payment_proofs'), $fileName);

        // Update bill
        $bill->update([
            'payment_proof' => $fileName,
            'payment_proof_uploaded_at' => now(),
            'payment_proof_status' => 'pending',
            'payment_proof_notes' => null,
            'verified_by' => null,
            'verified_at' => null,
        ]);

        \App\Models\ActivityLog::log(
            'payment_proof_uploaded',
            "Payment proof uploaded for Bill #{$bill->id} by guest {$guest->first_name} {$guest->last_name}"
        );

        return redirect()->back()->with('success', 'Payment proof uploaded successfully! Staff will review it shortly.');
    }

    public function receipt($id)
    {
        $guest = auth()->guard('guest')->user();
        
        $bill = Bill::whereHas('booking', function($query) use ($guest) {
            $query->where('guest_id', $guest->id);
        })->with(['booking.guest', 'verifiedBy'])->findOrFail($id);

        return view('bills.receipt', compact('bill'));
    }
}
