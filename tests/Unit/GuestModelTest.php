<?php

namespace Tests\Unit;

use App\Models\Guest;
use PHPUnit\Framework\TestCase;

class GuestModelTest extends TestCase
{
    private function makeGuest(array $attrs = []): Guest
    {
        $guest = new Guest(array_merge([
            'first_name' => 'Maria',
            'last_name'  => 'Santos',
            'email'      => 'maria@example.com',
            'phone'      => '09171234567',
        ], $attrs));
        return $guest;
    }

    // ── full_name accessor ────────────────────────────────────────────

    public function test_full_name_concatenates_first_and_last(): void
    {
        $guest = $this->makeGuest(['first_name' => 'Maria', 'last_name' => 'Santos']);
        $this->assertEquals('Maria Santos', $guest->full_name);
    }

    public function test_full_name_with_different_names(): void
    {
        $guest = $this->makeGuest(['first_name' => 'Juan', 'last_name' => 'Dela Cruz']);
        $this->assertEquals('Juan Dela Cruz', $guest->full_name);
    }

    // ── Role helpers ──────────────────────────────────────────────────

    public function test_is_guest_always_true(): void
    {
        $this->assertTrue($this->makeGuest()->isGuest());
    }

    public function test_is_admin_always_false(): void
    {
        $this->assertFalse($this->makeGuest()->isAdmin());
    }

    public function test_is_front_desk_always_false(): void
    {
        $this->assertFalse($this->makeGuest()->isFrontDesk());
    }

    // ── Email verification helpers ────────────────────────────────────

    public function test_has_verified_email_false_when_null(): void
    {
        $guest = $this->makeGuest(['email_verified_at' => null]);
        $this->assertFalse($guest->hasVerifiedEmail());
    }
}
