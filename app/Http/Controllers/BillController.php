<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Booking;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $query = Bill::with(['booking.guest']);

        // Payment status filter
        $status = $request->get('status', 'all');
        if ($status !== 'all') {
            if ($status === 'unpaid') {
                $query->whereRaw('paid_amount = 0');
            } elseif ($status === 'partial') {
                $query->whereRaw('paid_amount > 0 AND paid_amount < total_amount');
            } elseif ($status === 'paid') {
                $query->whereRaw('paid_amount >= total_amount AND total_amount > 0');
            }
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('booking', function($bq) use ($search) {
                      $bq->where('id', 'like', "%{$search}%")
                        ->orWhere('guest_name', 'like', "%{$search}%")
                        ->orWhere('room_number', 'like', "%{$search}%")
                        ->orWhereHas('guest', function($gq) use ($search) {
                            $gq->where('email', 'like', "%{$search}%")
                              ->orWhere('phone', 'like', "%{$search}%");
                        });
                  });
            });
        }

        $bills = $query->latest()->paginate(10)->withQueryString();

        // Compute counts from actual paid_amount vs total_amount — not the stale payment_status field
        $allBills    = Bill::selectRaw('paid_amount, total_amount')->get();
        $totalCount  = $allBills->count();
        $paidCount   = $allBills->filter(fn($b) => (float)$b->paid_amount >= (float)$b->total_amount && $b->total_amount > 0)->count();
        $unpaidCount = $allBills->filter(fn($b) => (float)$b->paid_amount <= 0)->count();
        $partialCount= $allBills->filter(fn($b) => (float)$b->paid_amount > 0 && (float)$b->paid_amount < (float)$b->total_amount)->count();
        
        return view('bills.index', compact('bills', 'status', 'unpaidCount', 'paidCount', 'partialCount', 'totalCount'));
    }

    public function create()
    {
        $bookings = Booking::whereDoesntHave('bill')->get();
        return view('bills.create', compact('bookings'));
    }

    public function getServiceRequests(Request $request, $bookingId)
    {
        $query = \App\Models\ServiceRequest::where('booking_id', $bookingId)
            ->with('service')
            ->latest();

        // ?all=1 from bill edit page: show every status so front desk can see pending too
        if (!$request->boolean('all')) {
            $query->whereIn('status', ['approved', 'completed']);
        }

        $serviceRequests = $query->get()->map(function ($sr) {
            return [
                'id'           => $sr->id,
                'description'  => $sr->description,
                'amount'       => $sr->amount,
                'service_type' => $sr->service_type,
                'status'       => $sr->status,
                'created_at'   => $sr->created_at,
                'staff_notes'  => $sr->staff_notes,
                'service_name' => $sr->service ? $sr->service->name : null,
            ];
        });

        return response()->json($serviceRequests);
    }

    // resolve paid_amount and payment_status from request input.
    private function resolvePaymentFields(Request $request, array &$validated): void
    {
        $total      = $validated['total_amount'];
        $paidAmount = $validated['paid_amount'] ?? 0;

        if ($validated['payment_status'] === 'partial') {
            if (!$request->filled('paid_amount') || $paidAmount <= 0) {
                // Throw a validation exception so the caller gets a clean error
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'paid_amount' => 'Paid amount is required and must be greater than zero for partial payment.',
                ]);
            }
            if ($paidAmount >= $total) {
                $validated['payment_status'] = 'paid';
                $validated['paid_amount']    = $total;
            } else {
                $validated['paid_amount'] = $paidAmount;
            }
        } elseif ($validated['payment_status'] === 'paid') {
            $validated['paid_amount'] = $total;
        } else {
            $validated['paid_amount'] = 0;
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id|unique:bills,booking_id',
            'room_charges' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:unpaid,partial,paid',
            'payment_method' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'charges' => 'nullable|array',
            'charges.*.description' => 'required|string|max:255',
            'charges.*.amount' => 'required|numeric|min:0',
            'charges.*.category' => 'nullable|string|max:100',
        ]);

        // Calculate additional charges from itemized charges
        $additionalCharges = 0;
        if (!empty($validated['charges'])) {
            foreach ($validated['charges'] as $charge) {
                $additionalCharges += $charge['amount'];
            }
        }

        $validated['additional_charges'] = $additionalCharges;
        $validated['tax'] = 0;
        $validated['total_amount'] = $validated['room_charges'] + $additionalCharges;

        // Get guest_id from booking
        $booking = Booking::findOrFail($validated['booking_id']);
        $validated['guest_id'] = $booking->guest_id;

        $this->resolvePaymentFields($request, $validated);

        $bill = Bill::create($validated);

        return redirect()->route('bills.index')->with('success', 'Bill created successfully');
    }

    public function show(Bill $bill)
    {
        $bill->load(['booking', 'verifiedBy']);
        return view('bills.show', compact('bill'));
    }

    public function edit(Bill $bill)
    {
        $bill->load(['booking.serviceRequests']);
        return view('bills.edit', compact('bill'));
    }

    public function update(Request $request, Bill $bill)
    {
        $validated = $request->validate([
            'room_charges' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:unpaid,partial,paid',
            'payment_method' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'charges' => 'nullable|array',
            'charges.*.description' => 'required|string|max:255',
            'charges.*.amount' => 'required|numeric|min:0',
            'charges.*.category' => 'nullable|string|max:100',
        ]);

        // Calculate additional charges from itemized charges
        $additionalCharges = 0;
        if (!empty($validated['charges'])) {
            foreach ($validated['charges'] as $charge) {
                $additionalCharges += $charge['amount'];
            }
        }

        $validated['additional_charges'] = $additionalCharges;
        $validated['tax'] = 0;
        $validated['total_amount'] = $validated['room_charges'] + $additionalCharges;

        $this->resolvePaymentFields($request, $validated);

        $bill->update($validated);

        return redirect()->route('bills.index')->with('success', 'Bill updated successfully');
    }

    public function updatePayment(Request $request, Bill $bill)
    {
        $balance = max(0, (float) $bill->total_amount - (float) ($bill->paid_amount ?? 0));

        $validated = $request->validate([
            'amount_paid'    => 'required|numeric|min:0.01|max:' . $balance,
            'payment_method' => 'nullable|string|max:100',
        ], [
            'amount_paid.max' => 'Amount cannot exceed the balance due of ₱' . number_format($balance, 2) . '.',
            'amount_paid.min' => 'Payment amount must be greater than zero.',
        ]);

        if ($balance <= 0) {
            return back()->withErrors(['amount_paid' => 'This bill is already fully paid.']);
        }

        $amountPaid    = $validated['amount_paid'];
        $newPaid       = (float) ($bill->paid_amount ?? 0) + $amountPaid;
        $paymentStatus = $newPaid >= (float) $bill->total_amount ? 'paid' : 'partial';

        $updates = [
            'paid_amount'    => min($newPaid, (float) $bill->total_amount),
            'payment_status' => $paymentStatus,
            'payment_method' => $validated['payment_method'] ?? $bill->payment_method,
        ];

        // Auto-verify proof when bill is marked fully paid
        if ($paymentStatus === 'paid' && $bill->payment_proof && $bill->payment_proof_status === 'pending') {
            $updates['payment_proof_status'] = 'verified';
            $updates['verified_at']          = now();
        }

        $bill->update($updates);

        \App\Models\ActivityLog::log(
            'payment_status_updated',
            "Payment of ₱" . number_format($amountPaid, 2) . " recorded for Bill #{$bill->id}. Status: {$paymentStatus}"
        );

        return redirect()->back()->with('success', 'Payment recorded successfully');
    }

    public function verifyPaymentProof(Request $request, Bill $bill)
    {
        $request->validate([
            'status' => 'required|in:verified,rejected',
            'notes' => 'nullable|string|max:500',
        ]);

        $bill->update([
            'payment_proof_status' => $request->status,
            'payment_proof_notes'  => $request->notes,
            'verified_by'          => auth()->id(),
            'verified_at'          => now(),
        ]);

        // Sync the matching entry in the payments JSON array so the trail reflects the decision
        $payments = $bill->fresh()->payments ?? [];
        $matched  = false;
        foreach ($payments as &$p) {
            // Match by proof filename or fall back to the latest pending entry
            if (
                (!empty($p['payment_proof']) && $p['payment_proof'] === $bill->payment_proof)
                || (!$matched && ($p['status'] ?? '') === 'pending')
            ) {
                $p['status']      = $request->status;
                $p['verified_at'] = now()->toDateTimeString();
                $p['verified_by'] = auth()->id();
                if ($request->notes) $p['notes'] = $request->notes;
                $matched = true;
                break;
            }
        }
        unset($p);
        $bill->update(['payments' => $payments]);

        // Refresh model so syncPaidAmount reads the updated payments array
        $bill = $bill->fresh();
        $bill->syncPaidAmount();

        // Auto-update booking status based on proof decision
        $bill->load(['booking.guest']);
        $booking = $bill->booking;
        if ($booking) {
            if ($request->status === 'verified') {
                // Confirm the booking — room will be assigned by front desk on the rooming chart
                $booking->update(['status' => 'confirmed']);

                // Cancel other pending bookings for the same room_type and overlapping dates
                // (only if they also have no room assigned — once assigned, the room check handles conflicts)
                $losers = \App\Models\Booking::where('id', '!=', $booking->id)
                    ->where('status', 'pending')
                    ->where('room_type', $booking->room_type)
                    ->where('check_in', '<', $booking->check_out)
                    ->where('check_out', '>', $booking->check_in)
                    ->get();

                foreach ($losers as $loser) {
                    $loser->update(['status' => 'cancelled']);
                    if ($loser->bill) {
                        $loser->bill->update([
                            'payment_proof_notes' => 'Booking cancelled — another guest paid first for the same room type and dates.',
                        ]);
                    }
                    \App\Models\ActivityLog::log(
                        'booking_cancelled',
                        "Booking #{$loser->id} auto-cancelled — same room type confirmed for Booking #{$booking->id} (first-pays-wins).",
                        'Booking', $loser->id
                    );
                }
            }
            // rejected — leave booking as pending, guest can resubmit
        }

        $guest   = $booking?->guest;

        if ($guest && $guest->email && filter_var($guest->email, FILTER_VALIDATE_EMAIL)) {
            try {
                if ($request->status === 'verified') {
                    // Send receipt instead of "Payment Approved" — single consolidated email
                    $html = view('emails.payment-receipt', [
                        'bill'    => $bill,
                        'guest'   => $guest,
                        'booking' => $booking,
                    ])->render();
                    $subject = 'Payment Receipt — Booking #' . str_pad($booking->id, 6, '0', STR_PAD_LEFT) . ' | Casa Rafael';
                } else {
                    // Rejected — send resubmit notice
                    $html = view('emails.payment-proof-status', [
                        'bill'       => $bill,
                        'guest'      => $guest,
                        'booking'    => $booking,
                        'status'     => 'rejected',
                        'notes'      => $request->notes,
                        'verifiedBy' => auth()->user(),
                        'paymentUrl' => route('public.payment.show', $bill->id),
                    ])->render();
                    $subject = 'Action Required: Resubmit Payment Proof — Booking #' . str_pad($booking->id, 6, '0', STR_PAD_LEFT) . ' | Casa Rafael';
                }

                (new \App\Services\BrevoService())->sendEmail($guest->email, $guest->first_name . ' ' . $guest->last_name, $subject, $html);
                \Log::info("Payment {$request->status} email sent to {$guest->email} for Bill #{$bill->id}");
            } catch (\Exception $e) {
                \Log::error('Payment status email failed: ' . $e->getMessage());
            }
        }

        \App\Models\ActivityLog::log(
            'payment_proof_' . $request->status,
            "Payment proof {$request->status} for Bill #{$bill->id}. Notes: {$request->notes}"
        );

        return redirect()->back()->with('success', "Payment proof {$request->status} successfully! Guest has been notified via email.");
    }

    public function uploadPaymentProof(Request $request, Bill $bill)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max
        ]);

        // Delete old proof if exists
        if ($bill->payment_proof && file_exists(public_path('storage/payment_proofs/' . $bill->payment_proof))) {
            unlink(public_path('storage/payment_proofs/' . $bill->payment_proof));
        }

        // Store the new file
        $fileName = 'bill_' . $bill->id . '_' . time() . '.' . $request->file('payment_proof')->getClientOriginalExtension();
        $request->file('payment_proof')->move(public_path('storage/payment_proofs'), $fileName);

        // Update bill - NO AUTO-VERIFICATION
        $bill->update([
            'payment_proof' => $fileName,
            'payment_proof_uploaded_at' => now(),
            'payment_proof_status' => 'pending', // Requires manual verification
            'payment_proof_notes' => 'Uploaded by staff - pending verification',
        ]);

        \App\Models\ActivityLog::log(
            'payment_proof_uploaded_by_staff',
            "Payment proof uploaded by staff for Bill #{$bill->id} - pending verification"
        );

        return redirect()->back()->with('success', 'Payment proof uploaded successfully! Please verify the payment to complete the process.');
    }

    public function receipt(Bill $bill)
    {
        // Allow receipt generation for both paid and partial bills
        if (!in_array($bill->payment_status, ['paid', 'partial'])) {
            return redirect()->route('bills.show', $bill)
                ->with('error', 'Receipt can only be generated for bills with payments. Current status: ' . ucfirst($bill->payment_status));
        }

        $bill->load(['booking.guest', 'verifiedBy']);
        return view('bills.receipt', compact('bill'));
    }

    public function addPayment(Request $request, Bill $bill)
    {
        $balance = max(0, (float) $bill->total_amount - (float) ($bill->paid_amount ?? 0));

        if ($balance <= 0) {
            return back()->withErrors(['amount' => 'This bill is already fully paid.']);
        }

        $minimumDue = min(round($balance * 0.20, 2), $balance);

        $request->validate([
            'amount'         => 'required|numeric|min:' . $minimumDue . '|max:' . $balance,
            'payment_method' => 'required|string|max:100',
            'payment_proof'  => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'notes'          => 'nullable|string|max:500',
        ], [
            'amount.min' => 'Minimum payment is ₱' . number_format($minimumDue, 2) . ' (20% of balance due ₱' . number_format($balance, 2) . ').',
            'amount.max' => 'Amount cannot exceed the balance due of ₱' . number_format($balance, 2) . '.',
        ]);

        $fileName = 'payment_' . $bill->id . '_' . time() . '.' . $request->file('payment_proof')->getClientOriginalExtension();
        $request->file('payment_proof')->move(public_path('storage/payment_proofs'), $fileName);

        $bill->addPayment([
            'amount'         => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_proof'  => $fileName,
            'status'         => 'pending',
            'notes'          => $request->notes,
            'uploaded_by'    => auth()->id(),
            'verified_by'    => null,
            'verified_at'    => null,
        ]);

        \App\Models\ActivityLog::log(
            'payment_added',
            "Payment of ₱" . number_format($request->amount, 2) . " added to Bill #{$bill->id} — pending verification"
        );

        return back()->with('success', 'Payment added successfully! Waiting for verification.');
    }

    public function verifyPayment(Request $request, Bill $bill, int $paymentIndex)
    {
        $request->validate([
            'status' => 'required|in:verified,rejected',
            'notes'  => 'nullable|string|max:500',
        ]);

        $payments = $bill->payments;
        if (!isset($payments[$paymentIndex])) {
            return back()->withErrors(['error' => 'Payment not found.']);
        }

        $payments[$paymentIndex]['status']      = $request->status;
        $payments[$paymentIndex]['notes']       = $request->notes;
        $payments[$paymentIndex]['verified_by'] = auth()->id();
        $payments[$paymentIndex]['verified_at'] = now()->toDateTimeString();

        $bill->update(['payments' => $payments]);
        $bill = $bill->fresh();
        $bill->syncPaidAmount();
        $bill->load(['booking.guest']);
        if ($request->status === 'verified' && $bill->booking) {
            $bill->booking->update(['status' => 'confirmed']);
        }

        if ($request->status === 'verified' && in_array($bill->payment_status, ['paid', 'partial'])) {
            try {
                $guest   = $bill->guest ?? $bill->booking?->guest;
                $booking = $bill->booking;

                if ($guest && $guest->email && filter_var($guest->email, FILTER_VALIDATE_EMAIL)) {
                    // Send payment receipt instead of "Payment Approved" — consolidates into one email
                    $html = view('emails.payment-receipt', [
                        'bill'    => $bill,
                        'booking' => $booking,
                        'guest'   => $guest,
                    ])->render();

                    $subject = $bill->payment_status === 'paid'
                        ? 'Payment Receipt — Booking #' . str_pad($booking->id, 6, '0', STR_PAD_LEFT) . ' | Casa Rafael'
                        : 'Payment Received — Booking #' . str_pad($booking->id, 6, '0', STR_PAD_LEFT) . ' | Casa Rafael';

                    (new \App\Services\BrevoService())->sendEmail(
                        $guest->email,
                        $guest->first_name . ' ' . $guest->last_name,
                        $subject,
                        $html
                    );
                }
            } catch (\Exception $e) {
                \Log::error('Payment receipt email failed: ' . $e->getMessage());
            }
        }

        if ($request->status === 'rejected') {
            try {
                $guest   = $bill->guest ?? $bill->booking?->guest;
                $booking = $bill->booking;

                if ($guest && $guest->email && filter_var($guest->email, FILTER_VALIDATE_EMAIL)) {
                    $html = view('emails.payment-proof-status', [
                        'bill'        => $bill,
                        'guest'       => $guest,
                        'booking'     => $booking,
                        'status'      => 'rejected',
                        'notes'       => $request->notes,
                        'verifiedBy'  => auth()->user(),
                        'paymentUrl'  => route('public.payment.show', $bill->id),
                    ])->render();

                    (new \App\Services\BrevoService())->sendEmail(
                        $guest->email,
                        $guest->first_name . ' ' . $guest->last_name,
                        'Action Required: Resubmit Payment Proof — Booking #' . str_pad($booking->id, 6, '0', STR_PAD_LEFT) . ' | Casa Rafael',
                        $html
                    );
                }
            } catch (\Exception $e) {
                \Log::error('Payment rejected email failed: ' . $e->getMessage());
            }
        }

        \App\Models\ActivityLog::log(
            'payment_' . $request->status,
            "Payment #{$paymentIndex} {$request->status} for Bill #{$bill->id}"
        );

        return back()->with('success', "Payment {$request->status} successfully!");
    }

    public function deletePayment(Bill $bill, int $paymentIndex)
    {
        $payments = $bill->payments;
        if (!isset($payments[$paymentIndex])) {
            return back()->withErrors(['error' => 'Payment not found.']);
        }

        $proof = $payments[$paymentIndex]['payment_proof'] ?? null;
        if ($proof) {
            $path = public_path('storage/payment_proofs/' . $proof);
            if (file_exists($path)) unlink($path);
        }

        array_splice($payments, $paymentIndex, 1);
        $bill->update(['payments' => $payments]);
        $bill = $bill->fresh();
        $bill->syncPaidAmount();

        \App\Models\ActivityLog::log(
            'payment_deleted',
            "Payment #{$paymentIndex} deleted from Bill #{$bill->id}"
        );

        return back()->with('success', 'Payment deleted successfully!');
    }
}
