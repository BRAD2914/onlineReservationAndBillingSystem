<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

class FunctionalEventBookingTest extends TestCase
{
    use RefreshDatabase;

    private function makeFunctionHall(): Room
    {
        return Room::create([
            'room_number'    => 'FH01',
            'room_type'      => 'function_hall',
            'rate_per_night' => 15000,
            'capacity'       => 200,
            'status'         => 'available',
            'floor'          => 1,
        ]);
    }

    // ── Check event availability returns available ────────────────────

    public function test_event_availability_returns_available(): void
    {
        $this->makeFunctionHall();

        $response = $this->getJson(route('public.event.check-availability', [
            'event_date' => now()->addDays(5)->format('Y-m-d'),
        ]));

        $response->assertStatus(200);
        $response->assertJson(['available' => true]);
        $response->assertJsonStructure(['available', 'room_number', 'name', 'capacity', 'rate']);
    }

    // ── Check event availability returns unavailable when booked ──────

    public function test_event_availability_returns_unavailable_when_booked(): void
    {
        $hall = $this->makeFunctionHall();
        $date = now()->addDays(5)->format('Y-m-d');

        Booking::create([
            'guest_name'     => 'Existing Event',
            'room_number'    => $hall->room_number,
            'check_in'       => $date,
            'check_out'      => $date,
            'check_in_time'  => '08:00',
            'check_out_time' => '22:00',
            'status'         => 'confirmed',
            'room_rate'      => 15000,
        ]);

        // Verify the booking was actually saved
        $this->assertDatabaseHas('bookings', ['room_number' => $hall->room_number, 'status' => 'confirmed']);

        $response = $this->getJson(route('public.event.check-availability', [
            'event_date' => $date,
        ]));

        $response->assertStatus(200);
        $response->assertJson(['available' => false]);
    }

    // ── Event inquiry creates booking + bill ──────────────────────────

    public function test_event_inquiry_creates_booking_and_bill(): void
    {
        Mail::fake();
        $this->makeFunctionHall();

        $response = $this->post(route('public.event.inquiry'), [
            'name'       => 'Pedro Santos',
            'email'      => 'pedro@example.com',
            'phone'      => '09201234567',
            'event_type' => 'Birthday / Celebration',
            'event_date' => now()->addDays(10)->format('Y-m-d'),
            'guests'     => 80,
            'message'    => 'Need projector setup',
        ]);

        // Should redirect to payment page
        $response->assertRedirect();

        $booking = Booking::where('guest_name', 'Pedro Santos')->first();
        $this->assertNotNull($booking, 'Booking should be created');
        $this->assertEquals('pending', $booking->status);
        $this->assertStringContainsString('Birthday', $booking->notes);
        $this->assertNotNull($booking->bill, 'Bill should be created');
        $this->assertEquals(15000, $booking->bill->total_amount);
    }

    // ── Event inquiry rejects past date ───────────────────────────────

    public function test_event_inquiry_rejects_past_date(): void
    {
        $this->makeFunctionHall();

        $response = $this->post(route('public.event.inquiry'), [
            'name'       => 'Pedro Santos',
            'email'      => 'pedro@example.com',
            'phone'      => '09201234567',
            'event_type' => 'Birthday / Celebration',
            'event_date' => now()->subDay()->format('Y-m-d'),
            'guests'     => 50,
        ]);

        $response->assertSessionHasErrors('event_date');
        $this->assertDatabaseCount('bookings', 0);
    }

    // ── Event inquiry fails gracefully when no hall available ─────────

    public function test_event_inquiry_fails_when_no_hall_available(): void
    {
        // No function hall in DB
        $response = $this->post(route('public.event.inquiry'), [
            'name'       => 'Pedro Santos',
            'email'      => 'pedro@example.com',
            'phone'      => '09201234567',
            'event_type' => 'Corporate Seminar',
            'event_date' => now()->addDays(5)->format('Y-m-d'),
            'guests'     => 50,
        ]);

        $response->assertSessionHasErrors('event_date');
        $this->assertDatabaseCount('bookings', 0);
    }

    // ── Function hall excluded from room availability check ───────────

    public function test_function_hall_excluded_from_room_availability(): void
    {
        $this->makeFunctionHall();

        $response = $this->postJson(route('public.booking.check-availability'), [
            'check_in'  => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(2)->format('Y-m-d'),
        ]);

        $response->assertStatus(200);
        $rooms = collect($response->json('available'));
        $hasFH = $rooms->contains(fn($r) => stripos($r['room_type'] ?? '', 'function') !== false);
        $this->assertFalse($hasFH, 'Function hall should not appear in room availability');
    }
}
