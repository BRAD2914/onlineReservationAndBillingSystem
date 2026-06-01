<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Services\BrevoService;
use Illuminate\Http\Request;

class PublicPaymentController extends Controller
{
    // show the public payment page. no signature required — bill id alone is enough.
    public function show(Request $request, $billId)
    {
        $bill = Bill::with(['booking.guest'])->findOrFail($billId);
        $balance = max(0, $bill->total_amount - ($bill->paid_amount ?? 0));
        // Minimum is 20% of balance due, not 20% of total
        $minimumDue = min(round($balance * 0.20, 2), $balance);
        $paymentSettings = \App\Models\PaymentSetting::active()->get();

        return view('public.payment', compact('bill', 'minimumDue', 'paymentSettings'));
    }

    // Real-time status endpoint — polled by the payment page.
    public function status($billId)
    {
        $bill = Bill::findOrFail($billId);
        $payments = is_array($bill->payments) ? $bill->payments : [];

        return response()->json([
            'total_amount'   => (float) $bill->total_amount,
            'paid_amount'    => (float) ($bill->paid_amount ?? 0),
            'balance'        => max(0, $bill->total_amount - ($bill->paid_amount ?? 0)),
            'payment_status' => $bill->payment_status,
            'tax'            => (float) $bill->tax,
            'room_charges'   => (float) $bill->room_charges,
            'payments'       => collect($payments)->map(fn($p) => [
                'amount'         => (float) ($p['amount'] ?? 0),
                'payment_method' => $p['payment_method'] ?? '—',
                'status'         => $p['status'] ?? 'pending',
                'created_at'     => $p['created_at'] ?? null,
                'verified_at'    => $p['verified_at'] ?? null,
                'notes'          => $p['notes'] ?? null,
            ])->values(),
        ]);
    }

    // Handle proof of payment upload. Route is protected by 'signed' middleware.
    public function upload(Request $request, $billId)
    {
        $bill = Bill::with(['booking.guest'])->findOrFail($billId);

        $balance = max(0, $bill->total_amount - ($bill->paid_amount ?? 0));

        // Minimum is 20% of the balance due (not the total) — so partial payers aren't blocked
        $minimumDue = round($balance * 0.20, 2);
        // Edge case: if balance is very small, just require the full balance
        if ($minimumDue >= $balance) $minimumDue = $balance;

        $rules = [
            'payment_method' => 'required|string|max:100',
            'amount_paid'    => [
                'required', 'numeric',
                'min:' . $minimumDue,
                'max:' . $balance,
            ],
            'payment_proof'  => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ];

        // only require terms if cookie not already set
        if (!$request->cookie('payment_terms_accepted')) {
            $rules['agree_terms'] = 'accepted';
        }

        $request->validate($rules, [
            'amount_paid.min' => 'Minimum payment required is ₱' . number_format($minimumDue, 2) . ' (20% of balance due ₱' . number_format($balance, 2) . ').',
            'amount_paid.max' => 'Amount cannot exceed the balance due of ₱' . number_format($balance, 2) . '.',
            'agree_terms.accepted' => 'You must agree to the Payment Terms before submitting.',
        ]);

        // Store proof file
        $fileName = 'bill_' . $bill->id . '_' . time() . '.' . $request->file('payment_proof')->getClientOriginalExtension();
        $request->file('payment_proof')->move(public_path('storage/payment_proofs'), $fileName);

        // Add payment entry
        $bill->addPayment([
            'amount'         => (float) $request->amount_paid,
            'payment_method' => $request->payment_method,
            'payment_proof'  => $fileName,
            'status'         => 'pending', // front desk must verify
            'notes'          => 'Submitted via online payment page',
        ]);

        // Also update the legacy single-proof columns for admin visibility
        $bill->update([
            'payment_proof'            => $fileName,
            'payment_proof_uploaded_at'=> now(),
            'payment_proof_status'     => 'pending',
        ]);

        // Notify guest by email
        try {
            $guest   = $bill->booking->guest;
            $booking = $bill->booking;

            $html = view('emails.payment-submitted', [
                'bill'    => $bill,
                'booking' => $booking,
                'guest'   => $guest,
                'amount'  => (float) $request->amount_paid,
                'method'  => $request->payment_method,
            ])->render();

            (new BrevoService())->sendEmail(
                $guest->email,
                $guest->first_name . ' ' . $guest->last_name,
                'Payment Received — Booking #' . str_pad($booking->id, 6, '0', STR_PAD_LEFT) . ' | Casa Rafael',
                $html
            );
        } catch (\Exception $e) {
            \Log::error('Payment submitted email failed: ' . $e->getMessage());
        }

        \App\Models\ActivityLog::log(
            'payment_proof_uploaded',
            "Online payment proof uploaded for Bill #{$bill->id} — ₱" . number_format($request->amount_paid, 2)
        );

        return redirect()->back()
            ->withCookie(cookie()->forever('payment_terms_accepted', '1'))
            ->with('success', 'Payment proof submitted! Our team will verify it within 24 hours and you will receive a confirmation email.');
    }
}
