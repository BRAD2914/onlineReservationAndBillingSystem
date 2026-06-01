<?php

namespace Tests\Feature\Integration;

use Tests\TestCase;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\Bill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class BillPaymentIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function setup_booking_with_bill(float $total = 5000): array
    {
        $room = Room::create([
            'room_number' => 'T101', 'room_type' => 'standard_twin',
            'rate_per_night' => $total, 'capacity' => 2, 'status' => 'available', 'floor' => 1,
        ]);

        $guest = Guest::create([
            'first_name' => 'Pay', 'last_name' => 'Test',
            'email' => 'pay@example.com', 'phone' => '09171234567',
            'password' => Hash::make('password'),
        ]);

        $booking = Booking::create([
            'guest_id' => $guest->id, 'guest_name' => 'Pay Test',
            'room_number' => 'T101',
            'check_in' => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(2)->format('Y-m-d'),
            'check_in_time' => '14:00', 'check_out_time' => '12:00',
            'status' => 'confirmed', 'room_rate' => $total,
        ]);

        $bill = Bill::create([
            'booking_id' => $booking->id, 'guest_id' => $guest->id,
            'room_charges' => $total, 'tax' => 0, 'total_amount' => $total,
            'paid_amount' => 0, 'payment_status' => 'unpaid', 'charges' => [],
            'payments' => [],
        ]);

        $staff = User::create([
            'name' => 'Staff', 'email' => 'staff@hotel.com',
            'password' => Hash::make('password'), 'role' => 'front_desk',
        ]);

        return compact('booking', 'bill', 'guest', 'staff');
    }

    // ── Bill syncPaidAmount reflects verified payments ─────────────────

    public function test_sync_paid_amount_reflects_verified_payments(): void
    {
        ['bill' => $bill] = $this->setup_booking_with_bill(5000);

        $bill->update(['payments' => [
            ['amount' => 2000, 'status' => 'verified', 'method' => 'cash'],
            ['amount' => 1000, 'status' => 'pending',  'method' => 'gcash'],
        ]]);

        $bill->syncPaidAmount();
        $bill->refresh();

        $this->assertEquals(2000, $bill->paid_amount);
        $this->assertEquals('partial', $bill->payment_status);
    }

    // ── Full payment marks bill as paid ───────────────────────────────

    public function test_full_payment_marks_bill_paid(): void
    {
        ['bill' => $bill] = $this->setup_booking_with_bill(5000);

        $bill->update(['payments' => [
            ['amount' => 5000, 'status' => 'verified', 'method' => 'cash'],
        ]]);

        $bill->syncPaidAmount();
        $bill->refresh();

        $this->assertEquals(5000, $bill->paid_amount);
        $this->assertEquals('paid', $bill->payment_status);
    }

    // ── addCharge updates total correctly ─────────────────────────────

    public function test_add_charge_updates_total(): void
    {
        ['bill' => $bill] = $this->setup_booking_with_bill(5000);

        $bill->addCharge('Extra Towels', 200, 'other');

        $bill->refresh();
        $this->assertEquals(5200, $bill->total_amount);
        $this->assertCount(1, $bill->charges);
    }

    // ── Bill page loads for staff ─────────────────────────────────────

    public function test_bill_index_loads_for_staff(): void
    {
        ['staff' => $staff] = $this->setup_booking_with_bill();

        $response = $this->actingAs($staff)->get(route('bills.index'));
        $response->assertStatus(200);
    }

    // ── Bill show page loads ──────────────────────────────────────────

    public function test_bill_show_loads_for_staff(): void
    {
        ['bill' => $bill, 'staff' => $staff] = $this->setup_booking_with_bill();

        $response = $this->actingAs($staff)->get(route('bills.show', $bill));
        $response->assertStatus(200);
    }

    // ── Staff can add payment to bill ─────────────────────────────────

    public function test_staff_can_add_payment(): void
    {
        ['bill' => $bill, 'staff' => $staff] = $this->setup_booking_with_bill(5000);

        $response = $this->actingAs($staff)->post(route('bills.payments.add', $bill), [
            'amount'         => 2500,
            'payment_method' => 'cash',
            'notes'          => 'Partial payment',
        ]);

        $response->assertRedirect();
        $bill->refresh();
        // Payment is stored in the payments JSON column
        $this->assertNotNull($bill->payments);
    }

    // ── Outstanding balance computed correctly ────────────────────────

    public function test_outstanding_balance_computed_correctly(): void
    {
        ['bill' => $bill] = $this->setup_booking_with_bill(5000);

        $bill->update(['paid_amount' => 2000]);
        $bill->refresh();

        $this->assertEquals(3000, $bill->outstanding_balance);
    }

    // ── Null charges/payments handled safely ─────────────────────────

    public function test_null_charges_and_payments_safe(): void
    {
        $bill = new Bill(['charges' => null, 'payments' => null, 'total_amount' => 1000, 'paid_amount' => 0]);

        $this->assertSame([], $bill->verifiedPayments());
        $this->assertSame([], $bill->pendingPayments());
        $this->assertEquals(0.0, $bill->total_verified_payments);
        $this->assertEquals(1000, $bill->outstanding_balance);
    }

    // ── Public payment page loads ─────────────────────────────────────

    public function test_public_payment_page_loads(): void
    {
        ['bill' => $bill] = $this->setup_booking_with_bill();

        $response = $this->get(route('public.payment.show', $bill));
        $response->assertStatus(200);
    }
}
