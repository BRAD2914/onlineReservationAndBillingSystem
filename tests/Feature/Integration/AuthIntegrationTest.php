<?php

namespace Tests\Feature\Integration;

use Tests\TestCase;
use App\Models\User;
use App\Models\Guest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class AuthIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function makeStaff(string $role = 'front_desk'): User
    {
        return User::create([
            'name'     => 'Staff User',
            'email'    => 'staff@hotel.com',
            'password' => Hash::make('password123'),
            'role'     => $role,
        ]);
    }

    private function makeGuest(): Guest
    {
        return Guest::create([
            'first_name' => 'Test',
            'last_name'  => 'Guest',
            'email'      => 'guest@example.com',
            'phone'      => '09171234567',
            'password'   => Hash::make('password123'),
        ]);
    }

    // ── Staff login succeeds and redirects to dashboard ───────────────

    public function test_staff_login_redirects_to_dashboard(): void
    {
        $staff = $this->makeStaff();

        $response = $this->post(route('login'), [
            'email'    => 'staff@hotel.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('dashboard');
        $this->assertAuthenticatedAs($staff, 'web');
    }

    // ── Wrong password is rejected ────────────────────────────────────

    public function test_wrong_password_rejected(): void
    {
        $this->makeStaff();

        $response = $this->post(route('login'), [
            'email'    => 'staff@hotel.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest('web');
    }

    // ── Guest login via guest guard ───────────────────────────────────

    public function test_guest_login_via_guest_guard(): void
    {
        $this->makeGuest();

        $response = $this->post(route('guest.login.submit'), [
            'email'    => 'guest@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect();
        $this->assertAuthenticatedAs(Guest::first(), 'guest');
    }

    // ── Unauthenticated access to dashboard is redirected ─────────────

    public function test_unauthenticated_dashboard_redirects_to_login(): void
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect();
        $this->assertStringContainsString('login', $response->headers->get('Location'));
    }

    // ── Logout clears session ─────────────────────────────────────────

    public function test_staff_logout_clears_session(): void
    {
        $staff = $this->makeStaff();

        $this->actingAs($staff)->post(route('logout'));

        $this->assertGuest('web');
    }

    // ── Staff cannot use guest login route ────────────────────────────

    public function test_staff_credentials_rejected_on_guest_login(): void
    {
        $this->makeStaff();

        $response = $this->post(route('guest.login.submit'), [
            'email'    => 'staff@hotel.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest('guest');
    }
}
