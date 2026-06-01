<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\Bill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

class FunctionalBookingTest extends TestCase
{
    use RefreshDatabase;

    private function makeRoom(array $attrs = []): Room
    {
        return Room::create(array_merge([
            'room_number'    => 'T' . rand(100, 999),
            'room_type'      => 'standard_twin',
            'rate_per_night' => 2500,
            'capacity'       => 2,
            'status'         => 'available',
            'floor'          => 1,
        ], $attrs));
    }

    // ── Public booking form loads ─────────────────────────────────────

    public function test_booking_form_loads(): void
    {
        $this->makeRoom();
        $response = $this->get(route('public.booking.form'));
        $response->assertStatus(200);
        $response->assertSee('Book a Room');
    }

    // ── Check availability returns available rooms ────────────────────

    public function test_check_availability_returns_rooms(): void
    {
        $room = $this->makeRoom();

        $response = $this->postJson(route('public.booking.check-availability'), [
            'check_in'  => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(3)->format('Y-m-d'),
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['available']);
        $this->assertCount(1, $response->json('available'));
    }

    // ── Check availability excludes function hall ─────────────────────

    public function test_check_availability_excludes_function_hall(): void
    {
        $this->makeRoom(['room_type' => 'function_hall']);

        $response = $this->postJson(route('public.booking.check-availability'), [
            'check_in'  => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(2)->format('Y-m-d'),
        ]);

        $response->assertStatus(200);
        $this->assertCount(0, $response->json('available'));
    }

    // ── Public booking store creates booking + bill ───────────────────

    public function test_public_booking_creates_booking_and_bill(): void
    {
        Mail::fake();
        $room = $this->makeRoom();

        $response = $this->post(route('public.booking.store'), [
            'first_name'       => 'Juan',
            'last_name'        => 'Dela Cruz',
            'email'            => 'juan@example.com',
            'phone'            => '09171234567',
            'room_type'        => $room->room_type,
            'check_in'         => now()->addDay()->format('Y-m-d'),
            'check_out'        => now()->addDays(3)->format('Y-m-d'),
            'special_requests' => '',
        ]);

        $response->assertRedirect();

        $booking = Booking::where('guest_name', 'Juan Dela Cruz')->first();
        $this->assertNotNull($booking, 'Booking should be created');
        $this->assertEquals('pending', $booking->status);
        $this->assertNotNull($booking->bill, 'Bill should be created with booking');
        $this->assertEquals('unpaid', $booking->bill->payment_status);
        $this->assertGreaterThan(0, $booking->bill->total_amount);
    }

    // ── Validation rejects invalid phone ─────────────────────────────

    public function test_public_booking_rejects_invalid_phone(): void
    {
        $room = $this->makeRoom();

        $response = $this->post(route('public.booking.store'), [
            'first_name'  => 'Juan',
            'last_name'   => 'Dela Cruz',
            'email'       => 'juan@example.com',
            'phone'       => '12345',
            'room_type'   => $room->room_type,
            'check_in'    => now()->addDay()->format('Y-m-d'),
            'check_out'   => now()->addDays(2)->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('bookings', 0);
    }

    // ── Validation rejects past check-in ─────────────────────────────

    public function test_public_booking_rejects_past_checkin(): void
    {
        $room = $this->makeRoom();

        $response = $this->post(route('public.booking.store'), [
            'first_name'  => 'Juan',
            'last_name'   => 'Dela Cruz',
            'email'       => 'juan@example.com',
            'phone'       => '09171234567',
            'room_type'   => $room->room_type,
            'check_in'    => now()->subDay()->format('Y-m-d'),
            'check_out'   => now()->addDay()->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors('check_in');
    }

    // ── Double booking same room type when no rooms available ─────────

    public function test_double_booking_same_room_rejected(): void
    {
        Mail::fake();
        // Only one room of this type
        $room = $this->makeRoom(['room_type' => 'deluxe_single', 'room_number' => 'DS01']);
        $ci   = now()->addDay()->format('Y-m-d');
        $co   = now()->addDays(3)->format('Y-m-d');

        // First booking succeeds
        $this->post(route('public.booking.store'), [
            'first_name'  => 'Juan',
            'last_name'   => 'Dela Cruz',
            'email'       => 'juan@example.com',
            'phone'       => '09171234567',
            'room_type'   => $room->room_type,
            'check_in'    => $ci,
            'check_out'   => $co,
        ]);

        $this->assertDatabaseCount('bookings', 1);

        // Mark the room as occupied so second booking has no available room
        $room->update(['status' => 'occupied']);

        // Second booking should fail — no available rooms of this type
        $response = $this->post(route('public.booking.store'), [
            'first_name'  => 'Maria',
            'last_name'   => 'Santos',
            'email'       => 'maria@example.com',
            'phone'       => '09181234567',
            'room_type'   => $room->room_type,
            'check_in'    => $ci,
            'check_out'   => $co,
        ]);

        $response->assertSessionHasErrors('room_type');
        $this->assertDatabaseCount('bookings', 1);
    }

    // ── Guest account is created on first booking ─────────────────────

    public function test_guest_account_created_on_booking(): void
    {
        Mail::fake();
        $room = $this->makeRoom();

        $this->post(route('public.booking.store'), [
            'first_name'  => 'Ana',
            'last_name'   => 'Reyes',
            'email'       => 'ana@example.com',
            'phone'       => '09191234567',
            'room_type'   => $room->room_type,
            'check_in'    => now()->addDay()->format('Y-m-d'),
            'check_out'   => now()->addDays(2)->format('Y-m-d'),
        ]);

        $this->assertDatabaseHas('guests', ['email' => 'ana@example.com']);
    }
}
