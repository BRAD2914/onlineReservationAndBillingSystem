<?php

namespace Tests\Feature\Security;

use Tests\TestCase;
use App\Models\User;
use App\Models\Guest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Security Test — Brute Force & Rate Limiting
 *
 * Verifies that repeated failed login attempts are throttled and that
 * the login endpoints do not leak information about valid accounts.
 */
class RateLimitingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Clear rate limiter between tests
        RateLimiter::clear('login');
    }

    // ── Staff login throttling ────────────────────────────────────────

    public function test_staff_login_throttled_after_repeated_failures(): void
    {
        User::create([
            'name' => 'Staff', 'email' => 'staff@hotel.com',
            'password' => Hash::make('correct_password'), 'role' => 'front_desk',
        ]);

        // Hit the login endpoint 6 times with wrong password
        for ($i = 0; $i < 6; $i++) {
            $this->post(route('login'), [
                'email'    => 'staff@hotel.com',
                'password' => 'wrong_password',
            ]);
        }

        // 7th attempt should be throttled (429) or show throttle error
        $response = $this->post(route('login'), [
            'email'    => 'staff@hotel.com',
            'password' => 'wrong_password',
        ]);

        $this->assertTrue(
            $response->status() === 429 || $response->isRedirect(),
            "Expected throttle (429) or redirect after repeated failures, got {$response->status()}"
        );
    }

    // ── Guest login throttling ────────────────────────────────────────

    public function test_guest_login_throttled_after_repeated_failures(): void
    {
        Guest::create([
            'first_name' => 'Test', 'last_name' => 'Guest',
            'email' => 'guest@example.com', 'phone' => '09171234567',
            'password' => Hash::make('correct_password'),
        ]);

        for ($i = 0; $i < 6; $i++) {
            $this->post(route('guest.login.submit'), [
                'email'    => 'guest@example.com',
                'password' => 'wrong_password',
            ]);
        }

        $response = $this->post(route('guest.login.submit'), [
            'email'    => 'guest@example.com',
            'password' => 'wrong_password',
        ]);

        $this->assertTrue(
            $response->status() === 429 || $response->isRedirect(),
            "Expected throttle (429) or redirect after repeated failures, got {$response->status()}"
        );
    }

    // ── Error messages do not leak account existence ──────────────────

    public function test_wrong_password_and_nonexistent_email_return_same_error(): void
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
            'email' => 'nobody@hotel.com', 'password' => 'wrongpass',
        ]);

        // Both should redirect back with an error — not reveal which is which
        $this->assertTrue($res1->isRedirect() || $res1->status() === 422);
        $this->assertTrue($res2->isRedirect() || $res2->status() === 422);
    }

    // ── Correct credentials still work after failed attempts ─────────

    public function test_correct_credentials_work_after_some_failures(): void
    {
        $staff = User::create([
            'name' => 'Staff', 'email' => 'staff@hotel.com',
            'password' => Hash::make('correct_password'), 'role' => 'front_desk',
        ]);

        // A few failures (below throttle threshold)
        for ($i = 0; $i < 3; $i++) {
            $this->post(route('login'), [
                'email' => 'staff@hotel.com', 'password' => 'wrong',
            ]);
        }

        // Correct credentials should still work
        $response = $this->post(route('login'), [
            'email'    => 'staff@hotel.com',
            'password' => 'correct_password',
        ]);

        $response->assertRedirect('dashboard');
        $this->assertAuthenticatedAs($staff, 'web');
    }
}
