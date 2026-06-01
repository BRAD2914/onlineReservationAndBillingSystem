<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\Bill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

class FunctionalConfirmBookingTest extends TestCase
{
    use RefreshDatabase;

    private function makeStaffUser(): User
    {
        return User::create([
            'name'     => 'Front Desk',
            'email'    => 'staff@hotel.com',
            'password' => bcrypt('password'),
            'role'     => 'front_desk',
        ]);
    }

    private function makeBookingWithBill(array $roomAttrs = [], array $bookingAttrs = []): Booking
    {
        $room = Room::create(array_merge([
            'room_number'    => 'T' . rand(100, 999),
            'room_type'      => 'standard_twin',
            'rate_per_night' => 2500,
            'capacity'       => 2,
            'status'         => 'available',
            'floor'          => 1,
        ], $roomAttrs));

        $guest = Guest::create([
            'first_name' => 'Test',
            'last_name'  => 'Guest',
            'email'      => 'guest' . rand(1000,9999) . '@example.com',
            'phone'      => '09171234567',
            'password'   => bcrypt('password'),
        ]);

        $booking = Booking::create(array_merge([
            'guest_id'       => $guest->id,
            'guest_name'     => 'Test Guest',
            'room_number'    => $room->room_number,
            'check_in'       => now()->addDay()->format('Y-m-d'),
            'check_out'      => now()->addDays(3)->format('Y-m-d'),
            'check_in_time'  => '14:00',
            'check_out_time' => '12:00',
            'status'         => 'pending',
            'room_rate'      => $room->rate_per_night,
        ], $bookingAttrs));

        Bill::create([
            'booking_id'    => $booking->id,
            'guest_id'      => $guest->id,
            'room_charges'  => 0,
            'tax'           => 0,
            'total_amount'  => 0,
            'paid_amount'   => 0,
            'payment_status'=> 'unpaid',
            'charges'       => [],
        ]);

        return $booking->fresh(['bill']);
    }

    // ── Confirm booking updates status ────────────────────────────────

    public function test_confirm_booking_updates_status(): void
    {
        Mail::fake();
        $staff   = $this->makeStaffUser();
        $booking = $this->makeBookingWithBill();

        $response = $this->actingAs($staff)
            ->post(route('bookings.confirm', $booking));

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'confirmed']);
    }

    // ── Confirm booking syncs bill total ──────────────────────────────

    public function test_confirm_booking_syncs_bill(): void
    {
        Mail::fake();
        $staff   = $this->makeStaffUser();
        $booking = $this->makeBookingWithBill();

        $this->actingAs($staff)
            ->post(route('bookings.confirm', $booking));

        $bill = $booking->bill->fresh();
        // 2 nights × ₱2500 = ₱5000
        $this->assertEquals(5000, $bill->total_amount);
        $this->assertGreaterThan(0, $bill->room_charges);
        $this->assertNotEmpty($bill->charges);
    }

    // ── Confirm function hall booking syncs as 1 day ──────────────────

    public function test_confirm_function_hall_syncs_as_one_day(): void
    {
        Mail::fake();
        $staff   = $this->makeStaffUser();
        $date    = now()->addDays(5)->format('Y-m-d');
        $booking = $this->makeBookingWithBill(
            ['room_type' => 'function_hall', 'rate_per_night' => 15000],
            ['check_in' => $date, 'check_out' => $date]
        );

        $this->actingAs($staff)
            ->post(route('bookings.confirm', $booking));

        $bill = $booking->bill->fresh();
        $this->assertEquals(15000, $bill->total_amount, 'Function hall should be billed as 1 day flat');
    }

    // ── Cancel booking updates status ─────────────────────────────────

    public function test_cancel_booking_updates_status(): void
    {
        Mail::fake();
        $staff   = $this->makeStaffUser();
        $booking = $this->makeBookingWithBill();

        $response = $this->actingAs($staff)
            ->post(route('bookings.cancel', $booking));

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'cancelled']);
    }

    // ── Bill null-safety: verifiedPayments/pendingPayments ────────────

    public function test_bill_null_payments_handled_safely(): void
    {
        $bill = new Bill(['charges' => null, 'payments' => null, 'total_amount' => 5000, 'paid_amount' => 0]);
        $this->assertIsArray($bill->verifiedPayments());
        $this->assertIsArray($bill->pendingPayments());
        $this->assertSame([], $bill->verifiedPayments());
    }

    // ── Rooming chart confirm via rooming-chart route ─────────────────

    public function test_rooming_chart_confirm_syncs_bill(): void
    {
        Mail::fake();
        $staff   = $this->makeStaffUser();
        $booking = $this->makeBookingWithBill();

        $response = $this->actingAs($staff)
            ->post(route('rooming-chart.confirm', $booking->id));

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $bill = $booking->bill->fresh();
        $this->assertGreaterThan(0, $bill->total_amount);
        $this->assertNotEmpty($bill->charges);
    }
}
