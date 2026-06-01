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
 * Security Test — Sensitive Data Exposure
 *
 * Verifies that API/JSON responses do not leak passwords, tokens,
 * or other sensitive fields, and that public endpoints don't expose
 * data belonging to other users.
 */
class SensitiveDataExposureTest extends TestCase
{
    use RefreshDatabase;

    // ── Public bill status endpoint does not leak guest PII ──────────

    public function test_public_bill_status_does_not_leak_guest_data(): void
    {
        [$bill] = $this->makeBill();

        $response = $this->getJson(route('public.payment.status', $bill));
        $response->assertStatus(200);

        $data = $response->json();

        // Should only contain payment summary fields
        $this->assertArrayNotHasKey('guest', $data);
        $this->assertArrayNotHasKey('email', $data);
        $this->assertArrayNotHasKey('phone', $data);
        $this->assertArrayNotHasKey('password', $data);
        $this->assertArrayHasKey('total_amount', $data);
        $this->assertArrayHasKey('payment_status', $data);
    }

    // ── Guest search does not expose passwords or tokens ─────────────

    public function test_guest_search_does_not_expose_passwords(): void
    {
        Guest::create([
            'first_name' => 'Maria', 'last_name' => 'Santos',
            'email' => 'maria@example.com', 'phone' => '09171234567',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->getJson(route('public.booking.search-guests', ['q' => 'Maria']));
        $response->assertStatus(200);

        $body = $response->getContent();
        $this->assertStringNotContainsString('password', $body);
        $this->assertStringNotContainsString('secret123', $body);
        $this->assertStringNotContainsString('remember_token', $body);
    }

    // ── Staff booking JSON response does not expose password ──────────

    public function test_booking_show_json_does_not_expose_guest_password(): void
    {
        $staff = $this->makeStaff();
        [$bill, $booking, $guest] = $this->makeBill();

        $response = $this->actingAs($staff)
            ->getJson(route('bookings.show', $booking));

        $response->assertStatus(200);
        $body = $response->getContent();

        $this->assertStringNotContainsString('"password"', $body);
        $this->assertStringNotContainsString('remember_token', $body);
    }

    // ── Login error does not confirm whether email exists ─────────────

    public function test_login_error_message_is_generic(): void
    {
        User::create([
            'name' => 'Staff', 'email' => 'real@hotel.com',
            'password' => Hash::make('password'), 'role' => 'front_desk',
        ]);

        // Wrong password for real account
        $res1 = $this->post(route('login'), [
            'email' => 'real@hotel.com', 'password' => 'wrongpass',
        ]);

        // Non-existent account
        $res2 = $this->post(route('login'), [
            'email' => 'ghost@hotel.com', 'password' => 'wrongpass',
        ]);

        // Both should have errors — neither should say "email not found" vs "wrong password"
        $errors1 = session()->get('errors')?->get('email') ?? [];
        $errors2 = session()->get('errors')?->get('email') ?? [];

        // Neither error should explicitly confirm the email exists or doesn't
        foreach (array_merge($errors1, $errors2) as $msg) {
            $this->assertStringNotContainsString('not registered', strtolower($msg));
            $this->assertStringNotContainsString('does not exist', strtolower($msg));
        }
    }

    // ── Public payment page does not expose other bills by ID guessing ─

    public function test_public_payment_page_exposes_bill_by_id(): void
    {
        // This test documents a known design decision: the show() route has NO
        // signature check — any bill ID is accessible. This is intentional per
        // the controller comment but represents an enumeration risk.
        // The test asserts the current behaviour so any future change is caught.
        [$bill] = $this->makeBill();

        $response = $this->get("/pay/{$bill->id}");

        // Currently returns 200 (no signature enforced on show)
        // If this changes to 403, update this test and the controller comment
        $this->assertEquals(200, $response->status(),
            'Public payment show() currently has no signature check — document this behaviour');
    }

    // ── Activity log not accessible to front desk ─────────────────────

    public function test_activity_log_not_accessible_to_front_desk(): void
    {
        $fd = User::create([
            'name' => 'FD', 'email' => 'fd@hotel.com',
            'password' => Hash::make('password'), 'role' => 'front_desk',
        ]);

        $this->actingAs($fd)
            ->get(route('activity-logs.index'))
            ->assertStatus(403);
    }

    // ── Helpers ───────────────────────────────────────────────────────

    private function makeBill(): array
    {
        Room::firstOrCreate(['room_number' => '101'], [
            'room_type' => 'standard_twin', 'rate_per_night' => 2500,
            'capacity' => 2, 'status' => 'available', 'floor' => 1,
        ]);
        $guest = Guest::create([
            'first_name' => 'Test', 'last_name' => 'Guest',
            'email' => 'test@example.com', 'phone' => '09171234567',
            'password' => Hash::make('password'),
        ]);
        $booking = Booking::create([
            'guest_id' => $guest->id, 'guest_name' => 'Test Guest',
            'room_number' => '101',
            'check_in' => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(2)->format('Y-m-d'),
            'check_in_time' => '14:00', 'check_out_time' => '12:00',
            'status' => 'confirmed', 'room_rate' => 2500,
        ]);
        $bill = Bill::create([
            'booking_id' => $booking->id, 'guest_id' => $guest->id,
            'room_charges' => 2500, 'tax' => 0, 'total_amount' => 2500,
            'paid_amount' => 0, 'payment_status' => 'unpaid',
            'charges' => [], 'payments' => [],
        ]);
        return [$bill, $booking, $guest];
    }

    private function makeStaff(): User
    {
        return User::create([
            'name' => 'Staff', 'email' => 'staff@hotel.com',
            'password' => Hash::make('password'), 'role' => 'front_desk',
        ]);
    }
}
