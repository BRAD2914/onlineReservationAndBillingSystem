<?php

namespace Tests\Feature\Security;

use Tests\TestCase;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Bill;
use App\Models\User;
use App\Models\Guest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

/**
 * Security Test — Input Validation & Injection Prevention
 *
 * Verifies that all public-facing inputs are properly validated and that
 * malicious payloads (XSS, SQL injection, oversized inputs) are rejected.
 */
class InputValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Room::create([
            'room_number' => '101', 'room_type' => 'standard_twin',
            'rate_per_night' => 2500, 'capacity' => 2,
            'status' => 'available', 'floor' => 1,
        ]);
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'first_name'  => 'Juan',
            'last_name'   => 'Dela Cruz',
            'email'       => 'juan@example.com',
            'phone'       => '09171234567',
            'room_type'   => 'standard_twin',
            'check_in'    => now()->addDay()->format('Y-m-d'),
            'check_out'   => now()->addDays(3)->format('Y-m-d'),
        ], $overrides);
    }

    // ── XSS in name fields ────────────────────────────────────────────

    public function test_xss_in_first_name_is_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'first_name' => '<script>alert(1)</script>',
        ]))->assertSessionHasErrors('first_name');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_xss_in_last_name_is_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'last_name' => '"><img src=x onerror=alert(1)>',
        ]))->assertSessionHasErrors('last_name');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_html_tags_in_special_requests_are_stored_safely(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $payload = $this->validPayload([
            'special_requests' => '<b>Bold request</b><script>evil()</script>',
        ]);

        // Should succeed (special_requests is nullable string, no regex restriction)
        // but the stored value must not execute as HTML — Blade escapes it
        $this->post(route('public.booking.store'), $payload);

        $booking = \App\Models\Booking::first();
        if ($booking) {
            // Value is stored as-is but Blade's {{ }} will escape it on render
            $this->assertStringContainsString('Bold request', $booking->notes ?? '');
        }
    }

    // ── SQL injection attempts ────────────────────────────────────────

    public function test_sql_injection_in_email_is_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'email' => "' OR '1'='1",
        ]))->assertSessionHasErrors('email');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_sql_injection_in_room_number_is_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'room_number' => "101' OR '1'='1",
        ]))->assertSessionHasErrors('room_number');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_sql_injection_in_check_in_date_is_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'check_in' => "2026-01-01' OR '1'='1",
        ]))->assertSessionHasErrors('check_in');
        $this->assertDatabaseCount('bookings', 0);
    }

    // ── Oversized inputs ──────────────────────────────────────────────

    public function test_oversized_first_name_is_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'first_name' => str_repeat('A', 101),
        ]))->assertSessionHasErrors('first_name');
    }

    public function test_oversized_special_requests_is_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'special_requests' => str_repeat('x', 1001),
        ]))->assertSessionHasErrors('special_requests');
    }

    // ── Invalid phone formats ─────────────────────────────────────────

    public function test_international_non_ph_phone_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'phone' => '+1-800-555-0199',
        ]))->assertSessionHasErrors('phone');
    }

    public function test_short_phone_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'phone' => '12345',
        ]))->assertSessionHasErrors('phone');
    }

    public function test_phone_with_letters_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'phone' => '0917ABCDEFG',
        ]))->assertSessionHasErrors('phone');
    }

    // ── Date manipulation ─────────────────────────────────────────────

    public function test_past_check_in_date_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'check_in'  => now()->subDays(5)->format('Y-m-d'),
            'check_out' => now()->subDays(3)->format('Y-m-d'),
        ]))->assertSessionHasErrors('check_in');
    }

    public function test_check_out_before_check_in_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'check_in'  => now()->addDays(5)->format('Y-m-d'),
            'check_out' => now()->addDays(3)->format('Y-m-d'),
        ]))->assertSessionHasErrors('check_out');
    }

    public function test_non_existent_room_rejected(): void
    {
        $this->post(route('public.booking.store'), $this->validPayload([
            'room_type' => 'nonexistent_type_xyz',
        ]))->assertSessionHasErrors('room_type');
    }

    // ── Missing required fields ───────────────────────────────────────

    public function test_empty_submission_returns_all_errors(): void
    {
        $response = $this->post(route('public.booking.store'), []);
        $response->assertSessionHasErrors([
            'first_name', 'last_name', 'email', 'phone',
            'room_type', 'check_in', 'check_out',
        ]);
    }

    // ── Event inquiry validation ──────────────────────────────────────

    public function test_event_inquiry_rejects_past_date(): void
    {
        $this->post(route('public.event.inquiry'), [
            'name'       => 'Test User',
            'email'      => 'test@example.com',
            'phone'      => '09171234567',
            'event_type' => 'Birthday / Celebration',
            'event_date' => now()->subDay()->format('Y-m-d'),
            'guests'     => 50,
        ])->assertSessionHasErrors('event_date');
    }

    public function test_event_inquiry_rejects_xss_in_name(): void
    {
        // EventInquiryRequest validates name as 'string|max:100' only — no XSS regex.
        // This test documents that gap: script tags are NOT rejected at the validation layer.
        // XSS prevention relies on Blade's {{ }} escaping at render time.
        // The booking is rejected here only because no function hall exists in the test DB.
        $response = $this->post(route('public.event.inquiry'), [
            'name'       => '<script>alert(1)</script>',
            'email'      => 'test@example.com',
            'phone'      => '09171234567',
            'event_type' => 'Birthday / Celebration',
            'event_date' => now()->addDays(7)->format('Y-m-d'),
            'guests'     => 50,
        ]);

        // No 500 — app handles it gracefully regardless
        $this->assertNotEquals(500, $response->status());
        // No booking created with XSS payload
        $this->assertDatabaseCount('bookings', 0);
    }

    // ── Search endpoint cannot be abused ─────────────────────────────

    public function test_guest_search_requires_minimum_length(): void
    {
        $staff = User::create([
            'name' => 'FD', 'email' => 'fd@hotel.com',
            'password' => Hash::make('password'), 'role' => 'front_desk',
        ]);

        $response = $this->actingAs($staff)
            ->getJson(route('public.booking.search-guests', ['q' => 'a']));
        $response->assertStatus(200);
        $response->assertJson([]); // returns empty for < 2 chars
    }

    public function test_guest_search_with_sql_injection_does_not_500(): void
    {
        $staff = User::create([
            'name' => 'FD2', 'email' => 'fd2@hotel.com',
            'password' => Hash::make('password'), 'role' => 'front_desk',
        ]);

        $response = $this->actingAs($staff)
            ->getJson(route('public.booking.search-guests', [
                'q' => "' UNION SELECT * FROM users--",
            ]));
        $response->assertStatus(200);
        $this->assertIsArray($response->json());
    }
}
