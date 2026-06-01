<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'booking_id', 'guest_id',
        'room_charges', 'additional_charges', 'tax', 'total_amount',
        'paid_amount', 'payment_status', 'payment_method', 'notes',
        'charges', 'payments',
        'payment_proof', 'payment_proof_uploaded_at', 'payment_proof_status',
        'payment_proof_notes', 'verified_by', 'verified_at',
    ];

    protected $casts = [
        'charges'                  => 'array',
        'payments'                 => 'array',
        'payment_proof_uploaded_at'=> 'datetime',
        'verified_at'              => 'datetime',
        'room_charges'             => 'decimal:2',
        'additional_charges'       => 'decimal:2',
        'tax'                      => 'decimal:2',
        'total_amount'             => 'decimal:2',
        'paid_amount'              => 'decimal:2',
    ];

    // ── Relationships ────────────────────────────────────────────────

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // ── Charge helpers (JSON column) ─────────────────────────────────

    public function addCharge(string $description, float $amount, string $category = 'other', ?int $serviceRequestId = null): void
    {
        $charges   = $this->charges ?? [];
        $charges[] = compact('description', 'amount', 'category', 'serviceRequestId');
        $this->update([
            'charges'            => $charges,
            'additional_charges' => collect($charges)->sum('amount'),
            'total_amount'       => $this->room_charges + collect($charges)->sum('amount') + $this->tax,
        ]);
    }

    // ── Payment helpers (JSON column) ────────────────────────────────

    public function addPayment(array $paymentData): void
    {
        $payments   = $this->payments;
        $payments[] = array_merge($paymentData, ['created_at' => now()->toDateTimeString()]);
        $this->update(['payments' => $payments]);
        $this->syncPaidAmount();
    }

    public function verifiedPayments(): array
    {
        return array_filter($this->payments ?? [], fn($p) => ($p['status'] ?? '') === 'verified');
    }

    public function pendingPayments(): array
    {
        return array_filter($this->payments ?? [], fn($p) => ($p['status'] ?? '') === 'pending');
    }

    // ── Computed attributes ──────────────────────────────────────────

    /**
     * Always derive payment_status from actual paid_amount vs total_amount.
     * This ensures stale DB values (e.g. after a stay extension) never show wrong status.
     */
    public function getPaymentStatusAttribute(): string
    {
        $paid  = (float) ($this->attributes['paid_amount'] ?? 0);
        $total = (float) ($this->attributes['total_amount'] ?? 0);

        if ($total <= 0) return $this->attributes['payment_status'] ?? 'unpaid';

        if ($paid >= $total) return 'paid';
        if ($paid > 0)       return 'partial';
        return 'unpaid';
    }

    public function getOutstandingBalanceAttribute(): float
    {
        return max(0, $this->total_amount - ($this->paid_amount ?? 0));
    }

    public function getTotalVerifiedPaymentsAttribute(): float
    {
        return collect($this->verifiedPayments())->sum('amount');
    }

    public function getTotalPendingPaymentsAttribute(): float
    {
        return collect($this->pendingPayments())->sum('amount');
    }

    // ── Status helpers ───────────────────────────────────────────────

    public function hasOutstandingBalance(): bool
    {
        return $this->outstanding_balance > 0;
    }

    public function hasPaymentProof(): bool
    {
        // Check payments array first (new system), fall back to legacy column
        $payments = $this->payments ?? [];
        if (!empty($payments)) {
            return collect($payments)->contains(fn($p) => !empty($p['payment_proof']));
        }
        return !empty($this->payment_proof);
    }

    public function isPaymentProofVerified(): bool
    {
        // All proofs in the payments array are verified (or no pending ones remain)
        $payments = $this->payments ?? [];
        if (!empty($payments)) {
            $withProof = collect($payments)->filter(fn($p) => !empty($p['payment_proof']));
            if ($withProof->isEmpty()) return $this->payment_proof_status === 'verified';
            // Verified if at least one is verified and none are pending
            return $withProof->contains(fn($p) => ($p['status'] ?? '') === 'verified')
                && !$withProof->contains(fn($p) => ($p['status'] ?? '') === 'pending');
        }
        return $this->payment_proof_status === 'verified';
    }

    public function isPaymentProofRejected(): bool
    {
        $payments = $this->payments ?? [];
        if (!empty($payments)) {
            $withProof = collect($payments)->filter(fn($p) => !empty($p['payment_proof']));
            if ($withProof->isEmpty()) return $this->payment_proof_status === 'rejected';
            // All proofs rejected and none pending
            return $withProof->every(fn($p) => ($p['status'] ?? '') === 'rejected');
        }
        return $this->payment_proof_status === 'rejected';
    }

    public function isPaymentProofPending(): bool
    {
        $payments = $this->payments ?? [];
        if (!empty($payments)) {
            $withProof = collect($payments)->filter(fn($p) => !empty($p['payment_proof']));
            if ($withProof->isEmpty()) return $this->payment_proof_status === 'pending';
            // Pending if any proof is still pending
            return $withProof->contains(fn($p) => ($p['status'] ?? '') === 'pending');
        }
        return $this->payment_proof_status === 'pending';
    }

    // ── Sync helpers ─────────────────────────────────────────────────

    // recalculate paid_amount from verified payments and update payment_status
    // also auto-verifies proof when bill becomes fully paid
    public function syncPaidAmount(): void
    {
        $paid  = $this->total_verified_payments;

        // re-read total from db to avoid stale in-memory value
        $freshTotal = (float) static::where('id', $this->id)->value('total_amount');
        $total = $freshTotal > 0 ? $freshTotal : (float) $this->total_amount;

        // Cap paid amount — cannot exceed total (overpayment protection)
        $paid = min($paid, $total);

        $status = $paid >= $total && $total > 0 ? 'paid'
                : ($paid > 0 ? 'partial' : 'unpaid');

        $updates = [
            'paid_amount'    => $paid,
            'payment_status' => $status,
        ];

        // auto-verify proof when fully paid so staff don't have to do it manually
        if ($status === 'paid' && $this->payment_proof && $this->payment_proof_status === 'pending') {
            $updates['payment_proof_status'] = 'verified';
            $updates['verified_at']          = $updates['verified_at'] ?? now();
        }

        $this->update($updates);
    }

    // deprecated — use syncPaidAmount() instead
    public function updatePaidAmount(): void
    {
        $this->syncPaidAmount();
    }
}
