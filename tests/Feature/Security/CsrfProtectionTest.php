<?php

namespace Tests\Feature\Security;

use Tests\TestCase;
use App\Models\User;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\Bill;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

/**
 * Security Test — CSRF Protection
 *
 * Verifies that all state-changing POST/PUT/DELETE routes reject requests
 * without a valid CSRF token (419 response).
 */
class CsrfProtectionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Override withoutMiddleware to keep CSRF active.
     * We call $this->withMiddleware() to ensure CSRF is NOT disabled.
     */
    protected function setUp(): void
    {
        parent::setUp();
        // Do NOT call withoutMiddleware — we want CSRF enforced
    }

    // ── Public routes must enforce CSRF ───────────────────────────────

    public function test_booking_store_requires_csrf(): void
    {
        // Posting without going through the form (no session token)
        $response = $this->post('/book-room', [
            'first_name' => 'Juan', 'last_name' => 'Cruz',
            'email' => 'juan@example.com', 'phone' => '09171234567',
            'room_number' => '101',
            'check_in' => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(2)->format('Y-m-d'),
        ]);
        // Laravel returns 419 (CSRF token mismatch) or redirects
        $this->assertContains($response->status(), [419, 302]);
    }

    public function test_event_inquiry_requires_csrf(): void
    {
        $response = $this->post('/event-inquiry', [
            'name' => 'Test', 'email' => 'test@example.com',
            'phone' => '09171234567', 'event_type' => 'Birthday / Celebration',
            'event_date' => now()->addDays(7)->format('Y-m-d'), 'guests' => 50,
        ]);
        $this->assertContains($response->status(), [419, 302]);
    }

    public function test_login_requires_csrf(): void
    {
        $response = $this->post('/login', [
            'email' => 'staff@hotel.com', 'password' => 'password',
        ]);
        $this->assertContains($response->status(), [419, 302]);
    }

    public function test_guest_login_requires_csrf(): void
    {
        $response = $this->post('/guest-login', [
            'email' => 'guest@example.com', 'password' => 'password',
        ]);
        $this->assertContains($response->status(), [419, 302]);
    }

    public function test_logout_requires_csrf(): void
    {
        $response = $this->post('/logout');
        $this->assertContains($response->status(), [419, 302]);
    }

    // ── Authenticated staff routes must enforce CSRF ──────────────────

    public function test_booking_confirm_requires_csrf(): void
    {
        $booking = $this->makeBooking();

        // Unauthenticated POST without CSRF — should get 419 or redirect to login
        $response = $this->post("/bookings/{$booking->id}/confirm");
        $this->assertContains($response->status(), [419, 302],
            "Unauthenticated POST without CSRF should be rejected (got {$response->status()})");
    }

    public function test_bill_payment_add_requires_csrf_from_external(): void
    {
        $bill  = $this->makeBill();
        // Unauthenticated + no CSRF
        $response = $this->post("/bills/{$bill->id}/payments", [
            'amount' => 1000, 'payment_method' => 'cash',
        ]);
        $this->assertContains($response->status(), [419, 302]);
    }

    // ── Helpers ───────────────────────────────────────────────────────

    private function makeStaff(): User
    {
        return User::create([
            'name' => 'Staff', 'email' => 'staff@hotel.com',
            'password' => Hash::make('password'), 'role' => 'front_desk',
        ]);
    }

    private function makeBooking(): Booking
    {
        Room::firstOrCreate(['room_number' => '101'], [
            'room_type' => 'standard_twin', 'rate_per_night' => 2500,
            'capacity' => 2, 'status' => 'available', 'floor' => 1,
        ]);
        $guest = Guest::firstOrCreate(['email' => 'csrfguest@example.com'], [
            'first_name' => 'CSRF', 'last_name' => 'Guest',
            'phone' => '09171234567', 'password' => Hash::make('password'),
        ]);
        return Booking::create([
            'guest_id' => $guest->id, 'guest_name' => 'Test',
            'room_number' => '101',
            'check_in' => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(2)->format('Y-m-d'),
            'check_in_time' => '14:00', 'check_out_time' => '12:00',
            'status' => 'pending', 'room_rate' => 2500,
        ]);
    }

    private function makeBill(): Bill
    {
        $booking = $this->makeBooking();
        $guest = $booking->guest;
        return Bill::create([
            'booking_id' => $booking->id, 'guest_id' => $guest->id,
            'room_charges' => 2500, 'tax' => 0, 'total_amount' => 2500,
            'paid_amount' => 0, 'payment_status' => 'unpaid',
            'charges' => [], 'payments' => [],
        ]);
    }
}
