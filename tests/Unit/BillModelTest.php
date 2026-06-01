<?php

namespace Tests\Unit;

use App\Models\Bill;
use PHPUnit\Framework\TestCase;

class BillModelTest extends TestCase
{
    private function makeBill(array $attrs = []): Bill
    {
        return new Bill(array_merge([
            'room_charges'  => 5000,
            'tax'           => 0,
            'total_amount'  => 5000,
            'paid_amount'   => 0,
            'payment_status'=> 'unpaid',
            'charges'       => [],
            'payments'      => [],
        ], $attrs));
    }

    // ── outstanding_balance ───────────────────────────────────────────

    public function test_outstanding_balance_is_total_minus_paid(): void
    {
        $bill = $this->makeBill(['total_amount' => 5000, 'paid_amount' => 2000]);
        $this->assertEquals(3000, $bill->outstanding_balance);
    }

    public function test_outstanding_balance_never_negative(): void
    {
        $bill = $this->makeBill(['total_amount' => 1000, 'paid_amount' => 2000]);
        $this->assertEquals(0, $bill->outstanding_balance);
    }

    public function test_outstanding_balance_zero_when_fully_paid(): void
    {
        $bill = $this->makeBill(['total_amount' => 5000, 'paid_amount' => 5000]);
        $this->assertEquals(0, $bill->outstanding_balance);
    }

    // ── verifiedPayments / pendingPayments ────────────────────────────

    public function test_verified_payments_filters_correctly(): void
    {
        $bill = $this->makeBill(['payments' => [
            ['amount' => 1000, 'status' => 'verified'],
            ['amount' => 500,  'status' => 'pending'],
            ['amount' => 2000, 'status' => 'verified'],
        ]]);

        $verified = array_values($bill->verifiedPayments());
        $this->assertCount(2, $verified);
        $this->assertEquals(1000, $verified[0]['amount']);
        $this->assertEquals(2000, $verified[1]['amount']);
    }

    public function test_pending_payments_filters_correctly(): void
    {
        $bill = $this->makeBill(['payments' => [
            ['amount' => 1000, 'status' => 'verified'],
            ['amount' => 500,  'status' => 'pending'],
        ]]);

        $pending = array_values($bill->pendingPayments());
        $this->assertCount(1, $pending);
        $this->assertEquals(500, $pending[0]['amount']);
    }

    public function test_null_payments_returns_empty_array(): void
    {
        $bill = $this->makeBill(['payments' => null]);
        $this->assertSame([], $bill->verifiedPayments());
        $this->assertSame([], $bill->pendingPayments());
    }

    // ── total_verified_payments ───────────────────────────────────────

    public function test_total_verified_payments_sums_correctly(): void
    {
        $bill = $this->makeBill(['payments' => [
            ['amount' => 1000, 'status' => 'verified'],
            ['amount' => 2000, 'status' => 'verified'],
            ['amount' => 500,  'status' => 'pending'],
        ]]);

        $this->assertEquals(3000, $bill->total_verified_payments);
    }

    public function test_total_verified_payments_zero_when_none(): void
    {
        $bill = $this->makeBill(['payments' => []]);
        $this->assertEquals(0.0, $bill->total_verified_payments);
    }

    // ── total_pending_payments ────────────────────────────────────────

    public function test_total_pending_payments_sums_correctly(): void
    {
        $bill = $this->makeBill(['payments' => [
            ['amount' => 300, 'status' => 'pending'],
            ['amount' => 700, 'status' => 'pending'],
            ['amount' => 500, 'status' => 'verified'],
        ]]);

        $this->assertEquals(1000, $bill->total_pending_payments);
    }

    // ── determinePaymentStatus ────────────────────────────────────────

    public function test_determine_payment_status_unpaid(): void
    {
        $bill = $this->makeBill(['total_amount' => 5000, 'paid_amount' => 0]);
        $this->assertEquals('unpaid', $bill->determinePaymentStatus());
    }

    public function test_determine_payment_status_partial(): void
    {
        $bill = $this->makeBill(['total_amount' => 5000, 'paid_amount' => 2000]);
        $this->assertEquals('partial', $bill->determinePaymentStatus());
    }

    public function test_determine_payment_status_paid(): void
    {
        $bill = $this->makeBill(['total_amount' => 5000, 'paid_amount' => 5000]);
        $this->assertEquals('paid', $bill->determinePaymentStatus());
    }

    // ── hasOutstandingBalance ─────────────────────────────────────────

    public function test_has_outstanding_balance_true(): void
    {
        $bill = $this->makeBill(['total_amount' => 5000, 'paid_amount' => 1000]);
        $this->assertTrue($bill->hasOutstandingBalance());
    }

    public function test_has_outstanding_balance_false_when_paid(): void
    {
        $bill = $this->makeBill(['total_amount' => 5000, 'paid_amount' => 5000]);
        $this->assertFalse($bill->hasOutstandingBalance());
    }

    // ── hasPaymentProof ───────────────────────────────────────────────

    public function test_has_payment_proof_false_when_empty(): void
    {
        $bill = $this->makeBill(['payment_proof' => null]);
        $this->assertFalse($bill->hasPaymentProof());
    }

    public function test_has_payment_proof_true_when_set(): void
    {
        $bill = $this->makeBill(['payment_proof' => 'proofs/receipt.jpg']);
        $this->assertTrue($bill->hasPaymentProof());
    }

    // ── payment proof status helpers ──────────────────────────────────

    public function test_payment_proof_status_helpers(): void
    {
        $bill = $this->makeBill(['payment_proof_status' => 'pending']);
        $this->assertTrue($bill->isPaymentProofPending());
        $this->assertFalse($bill->isPaymentProofVerified());
        $this->assertFalse($bill->isPaymentProofRejected());

        $bill->payment_proof_status = 'verified';
        $this->assertTrue($bill->isPaymentProofVerified());

        $bill->payment_proof_status = 'rejected';
        $this->assertTrue($bill->isPaymentProofRejected());
    }
}
