<?php

namespace Tests\Feature\Integration;

use Tests\TestCase;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\Bill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

/**
 * Tests the full booking lifecycle:
 * Guest books → Staff confirms → Bill synced → Staff checks in → Staff checks out
 */
class BookingLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private Room $room;
    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();

        $this->room = Room::create([
            'room_number'    => '201',
            'room_type'      => 'deluxe',
            'rate_per_night' => 3500,
            'capacity'       => 2,
            'status'         => 'available',
            'floor'          => 2,
        ]);

        $this->staff = User::create([
            'name'     => 'Front Desk',
            'email'    => 'fd@hotel.com',
            'password' => Hash::make('password'),
            'role'     => 'front_desk',
        ]);
    }

    // ── Full lifecycle: book → confirm → check-in → check-out ─────────

    public function test_full_booking_lifecycle(): void
    {
        $ci = now()->addDay()->format('Y-m-d');
        $co = now()->addDays(3)->format('Y-m-d');

        // 1. Guest submits public booking
        $this->post(route('public.booking.store'), [
            'first_name'  => 'Maria',
            'last_name'   => 'Santos',
            'email'       => 'maria@example.com',
            'phone'       => '09171234567',
            'room_type'   => 'deluxe',
            'check_in'    => $ci,
            'check_out'   => $co,
        ]);

        $booking = Booking::where('guest_name', 'Maria Santos')->firstOrFail();
        $this->assertEquals('pending', $booking->status);
        $this->assertNotNull($booking->bill);

        // 2. Staff confirms booking
        $this->actingAs($this->staff)
            ->post(route('bookings.confirm', $booking))
            ->assertJson(['success' => true]);

        $booking->refresh();
        $this->assertEquals('confirmed', $booking->status);

        // Bill should be recalculated: 2 nights × ₱3500 = ₱7000
        $bill = $booking->bill->fresh();
        $this->assertEquals(7000, $bill->total_amount);
        $this->assertNotEmpty($bill->charges);

        // 3. Staff checks in via rooming chart
        $this->actingAs($this->staff)
            ->post(route('rooming-chart.check-in', $booking->id), [], ['Accept' => 'application/json'])
            ->assertJson(['success' => true]);

        $booking->refresh();
        $this->assertEquals('checked_in', $booking->status);

        // 4. Staff checks out
        $this->actingAs($this->staff)
            ->post(route('rooming-chart.check-out', $booking->id), [], ['Accept' => 'application/json'])
            ->assertJson(['success' => true]);

        $booking->refresh();
        $this->assertEquals('checked_out', $booking->status);
    }

    // ── Function hall lifecycle: book → confirm → bill = 1 day flat ───

    public function test_function_hall_lifecycle(): void
    {
        $fh = Room::create([
            'room_number'    => 'FH01',
            'room_type'      => 'function_hall',
            'rate_per_night' => 15000,
            'capacity'       => 200,
            'status'         => 'available',
            'floor'          => 1,
        ]);

        $date = now()->addDays(7)->format('Y-m-d');

        // 1. Book via event inquiry
        $this->post(route('public.event.inquiry'), [
            'name'       => 'Pedro Reyes',
            'email'      => 'pedro@example.com',
            'phone'      => '09181234567',
            'event_type' => 'Wedding Reception',
            'event_date' => $date,
            'guests'     => 150,
        ]);

        $booking = Booking::where('guest_name', 'Pedro Reyes')->firstOrFail();
        $this->assertEquals('pending', $booking->status);
        $this->assertStringContainsString('Wedding', $booking->notes);

        // 2. Staff confirms
        $this->actingAs($this->staff)
            ->post(route('rooming-chart.confirm', $booking->id))
            ->assertJson(['success' => true]);

        $bill = $booking->bill->fresh();
        // Must be 1 day flat, not 0 nights
        $this->assertEquals(15000, $bill->total_amount);
        $this->assertEquals(15000, $bill->room_charges);
    }

    // ── Cancellation flow ─────────────────────────────────────────────

    public function test_booking_cancellation_flow(): void
    {
        $booking = Booking::create([
            'guest_name'     => 'Cancel Me',
            'room_number'    => '201',
            'check_in'       => now()->addDay()->format('Y-m-d'),
            'check_out'      => now()->addDays(2)->format('Y-m-d'),
            'check_in_time'  => '14:00',
            'check_out_time' => '12:00',
            'status'         => 'confirmed',
            'room_rate'      => 3500,
        ]);

        $this->actingAs($this->staff)
            ->post(route('bookings.cancel', $booking))
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'cancelled']);
    }

    // ── Rooming chart loads with bookings ─────────────────────────────

    public function test_rooming_chart_loads_for_staff(): void
    {
        $response = $this->actingAs($this->staff)
            ->get(route('rooming-chart.index'));

        $response->assertStatus(200);
        $response->assertSee('Rooming Chart');
    }

    // ── Booking edit page loads ───────────────────────────────────────

    public function test_booking_edit_page_loads(): void
    {
        $booking = Booking::create([
            'guest_name'     => 'Edit Me',
            'room_number'    => '201',
            'check_in'       => now()->addDay()->format('Y-m-d'),
            'check_out'      => now()->addDays(2)->format('Y-m-d'),
            'check_in_time'  => '14:00',
            'check_out_time' => '12:00',
            'status'         => 'pending',
            'room_rate'      => 3500,
        ]);

        // bookings.edit requires admin or system_admin
        $admin = User::create([
            'name' => 'Admin', 'email' => 'admin@hotel.com',
            'password' => Hash::make('password'), 'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('bookings.edit', $booking));

        $response->assertStatus(200);
        $response->assertSee($booking->id);
    }

    // ── Booking update syncs bill when dates change ───────────────────

    public function test_booking_update_syncs_bill_on_date_change(): void
    {
        $guest = Guest::create([
            'first_name' => 'Bill', 'last_name' => 'Sync',
            'email' => 'billsync@example.com', 'phone' => '09171234567',
            'password' => Hash::make('pass'),
        ]);

        $booking = Booking::create([
            'guest_id'       => $guest->id,
            'guest_name'     => 'Bill Sync',
            'room_number'    => '201',
            'check_in'       => now()->addDay()->format('Y-m-d'),
            'check_out'      => now()->addDays(2)->format('Y-m-d'),
            'check_in_time'  => '14:00',
            'check_out_time' => '12:00',
            'status'         => 'confirmed',
            'room_rate'      => 3500,
        ]);

        Bill::create([
            'booking_id' => $booking->id, 'guest_id' => $guest->id,
            'room_charges' => 3500, 'tax' => 0, 'total_amount' => 3500,
            'paid_amount' => 0, 'payment_status' => 'unpaid', 'charges' => [],
        ]);

        // bookings.update requires admin or system_admin
        $admin = User::create([
            'name' => 'Admin2', 'email' => 'admin2@hotel.com',
            'password' => Hash::make('password'), 'role' => 'admin',
        ]);

        // Update to 3 nights
        $this->actingAs($admin)->put(route('bookings.update', $booking), [
            'guest_name'  => 'Bill Sync',
            'guest_id'    => $guest->id,
            'room_number' => '201',
            'check_in'    => now()->addDay()->format('Y-m-d'),
            'check_out'   => now()->addDays(4)->format('Y-m-d'),
            'status'      => 'confirmed',
            'room_rate'   => 3500,
        ]);

        $bill = $booking->bill->fresh();
        // 3 nights × ₱3500 = ₱10500
        $this->assertEquals(10500, $bill->total_amount);
    }
}
