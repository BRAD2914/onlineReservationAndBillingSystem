<?php

namespace App\Observers;

use App\Models\ServiceRequest;
use App\Models\Bill;
use Carbon\Carbon;

class ServiceRequestObserver
{
    public function updated(ServiceRequest $sr): void
    {
        // Suppress BillObserver email during this sync — we send one here after
        \App\Observers\ServiceRequestObserver::$suppressEmail = true;
        $this->syncBillCharge($sr);
        \App\Observers\ServiceRequestObserver::$suppressEmail = false;

        // Send one email after the bill is updated
        $bill = $sr->booking?->bill?->fresh();
        if ($bill) {
            $this->sendUpdatedBillEmailPublic($bill);
        }
    }

    public function created(ServiceRequest $sr): void
    {
        // Skip syncing during initial booking creation — the booking email already
        // covers the full bill. Only sync if the booking is already past pending.
        if (in_array($sr->status, ['approved', 'completed'])) {
            $booking = $sr->booking;
            if ($booking && $booking->status === 'pending' && $booking->booking_source === 'online') {
                return;
            }
            $this->syncBillCharge($sr);
        }
    }

    public function deleted(ServiceRequest $sr): void
    {
        \App\Observers\ServiceRequestObserver::$suppressEmail = true;
        $this->removeChargeFromBill($sr);
        \App\Observers\ServiceRequestObserver::$suppressEmail = false;

        $bill = $sr->booking?->bill?->fresh();
        if ($bill) {
            $this->sendUpdatedBillEmailPublic($bill);
        }
    }

    // ── Helpers ──────────────────────────────────────────────────────

    private function syncBillCharge(ServiceRequest $sr): void
    {
        if (! $sr->booking_id || $sr->amount <= 0) return;

        $bill    = $this->ensureBill($sr);
        $charges = $bill->charges ?? [];

        // Find existing entry for this service request (handle both key formats)
        $existingIdx = null;
        foreach ($charges as $i => $c) {
            $srId = $c['service_request_id'] ?? $c['serviceRequestId'] ?? null;
            if ($srId == $sr->id) {
                $existingIdx = $i;
                break;
            }
        }

        if (in_array($sr->status, ['approved', 'completed'])) {
            $entry = [
                'description'        => $sr->service?->name ?? ucwords(str_replace('_', ' ', $sr->service_type)),
                'amount'             => (float) $sr->amount,
                'category'           => $sr->service_type ?? 'other',
                'service_request_id' => $sr->id,  // snake_case — consistent with syncBillCharges
            ];
            if ($existingIdx !== null) {
                $charges[$existingIdx] = $entry;
            } else {
                $charges[] = $entry;
            }
        } else {
            // Removed from approved/completed — pull the charge
            if ($existingIdx !== null) {
                array_splice($charges, $existingIdx, 1);
            }
        }

        $this->applyCharges($bill, $charges);
    }

    private function removeChargeFromBill(ServiceRequest $sr): void
    {
        $bill = $sr->booking?->bill;
        if (! $bill) return;

        $charges = array_values(
            array_filter($bill->charges ?? [], fn($c) => ($c['service_request_id'] ?? $c['serviceRequestId'] ?? null) != $sr->id)
        );

        $this->applyCharges($bill, $charges);
    }

    // recalculate totals and payment status then save — no email here, caller decides
    private function applyCharges(Bill $bill, array $charges): void
    {
        $additionalCharges = collect($charges)
            ->whereNotIn('category', ['room', 'tax'])
            ->sum('amount');

        $newTotal   = (float) $bill->room_charges + $additionalCharges;
        $paidAmount = (float) ($bill->paid_amount ?? 0);

        $paymentStatus = match(true) {
            $newTotal <= 0                             => 'unpaid',
            $paidAmount >= $newTotal                   => 'paid',
            $paidAmount > 0 && $paidAmount < $newTotal => 'partial',
            default                                    => 'unpaid',
        };

        $bill->update([
            'charges'            => $charges,
            'additional_charges' => $additionalCharges,
            'total_amount'       => $newTotal,
            'payment_status'     => $paymentStatus,
        ]);

        // re-sync on fresh instance so paid_amount is compared against the new total
        $freshBill = $bill->fresh();
        $freshBill->syncPaidAmount();

        // Only send the email when this is a single-item change (status update, delete, etc.)
        // Bulk creates from the controller suppress this via a static flag and send one email after.
        if (! static::$suppressEmail) {
            $this->sendUpdatedBillEmail($freshBill);
        }
    }

    // Set to true before a bulk create loop, false after — prevents per-item emails
    public static bool $suppressEmail = false;

    private function sendUpdatedBillEmail(Bill $bill): void
    {
        $this->sendUpdatedBillEmailPublic($bill);
    }

    public function sendUpdatedBillEmailPublic(Bill $bill): void
    {
        try {
            $booking = $bill->booking;
            if (! $booking) return;

            $guest = $booking->guest;
            if (! $guest || ! $guest->email || ! filter_var($guest->email, FILTER_VALIDATE_EMAIL)) return;

            $balance         = max(0, $bill->total_amount - ($bill->paid_amount ?? 0));
            $minimumDue      = min(round($balance * 0.20, 2), $balance);
            $paymentSettings = \App\Models\PaymentSetting::active()->get();
            $paymentUrl      = route('public.payment.show', $bill->id);

            $html = view('emails.bill-updated-with-payment', [
                'bill'            => $bill,
                'booking'         => $booking,
                'guest'           => $guest,
                'balance'         => $balance,
                'minimumDue'      => $minimumDue,
                'paymentSettings' => $paymentSettings,
                'paymentUrl'      => $paymentUrl,
            ])->render();

            (new \App\Services\BrevoService())->sendEmail(
                $guest->email,
                $guest->first_name . ' ' . $guest->last_name,
                'Your Bill Has Been Updated — Booking #' . str_pad($booking->id, 6, '0', STR_PAD_LEFT) . ' | Casa Rafael',
                $html
            );

            \Log::info("Updated bill email sent to {$guest->email} for Bill #{$bill->id}");
        } catch (\Exception $e) {
            \Log::error('Failed to send updated bill email: ' . $e->getMessage());
        }
    }

    private function ensureBill(ServiceRequest $sr): Bill
    {
        $booking = $sr->booking;

        if ($booking->bill) {
            return $booking->bill;
        }

        $nights      = max(1, Carbon::parse($booking->check_in)->diffInDays($booking->check_out));
        $roomCharges = $nights * ($booking->room_rate ?? 0);
        $tax         = round($roomCharges * (12 / 112), 2);

        return Bill::create([
            'booking_id'         => $booking->id,
            'guest_id'           => $booking->guest_id,
            'room_charges'       => $roomCharges,
            'additional_charges' => 0,
            'tax'                => $tax,
            'total_amount'       => $roomCharges,
            'paid_amount'        => 0,
            'payment_status'     => 'unpaid',
            'charges'            => [
                [
                    'description' => 'Room ' . $booking->room_number . ' (' . $nights . ' night' . ($nights != 1 ? 's' : '') . ')',
                    'amount'      => $roomCharges,
                    'category'    => 'room',
                ],
            ],
        ]);
    }
}
