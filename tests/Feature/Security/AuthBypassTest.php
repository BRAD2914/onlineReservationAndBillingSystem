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
 * Security Test — Authentication Bypass
 *
 * Verifies that unauthenticated and cross-guard requests cannot access
 * protected routes, and that guard boundaries are strictly enforced.
 */
class AuthBypassTest extends TestCase
{
    use RefreshDatabase;

    // ── Unauthenticated access to all protected route groups ──────────

    public function test_unauthenticated_cannot_access_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect();
    }

    public function test_unauthenticated_cannot_access_bookings(): void
    {
        $this->get(route('bookings.index'))->assertRedirect();
    }

    public function test_unauthenticated_cannot_access_bills(): void
    {
        $this->get(route('bills.index'))->assertRedirect();
    }

    public function test_unauthenticated_cannot_access_rooming_chart(): void
    {
        $this->get(route('rooming-chart.index'))->assertRedirect();
    }

    public function test_unauthenticated_cannot_access_reports(): void
    {
        $this->get(route('reports.index'))->assertRedirect();
    }

    public function test_unauthenticated_cannot_access_activity_logs(): void
    {
        $this->get(route('activity-logs.index'))->assertRedirect();
    }

    public function test_unauthenticated_cannot_access_admin_users(): void
    {
        $this->get(route('admin.users.index'))->assertRedirect();
    }

    public function test_unauthenticated_cannot_access_guest_bills(): void
    {
        $this->get(route('guest.bills.index'))->assertRedirect();
    }

    public function test_unauthenticated_cannot_access_guest_bookings(): void
    {
        $this->get(route('guest.bookings.index'))->assertRedirect();
    }

    // ── Guest guard cannot access staff routes ────────────────────────

    public function test_guest_user_cannot_access_bookings_index(): void
    {
        $guest = $this->makeGuest();
        $this->actingAs($guest, 'guest')
            ->get(route('bookings.index'))
            ->assertStatus(403);
    }

    public function test_guest_user_cannot_access_bills_index(): void
    {
        $guest = $this->makeGuest();
        $this->actingAs($guest, 'guest')
            ->get(route('bills.index'))
            ->assertStatus(403);
    }

    public function test_guest_user_cannot_access_rooming_chart(): void
    {
        $guest = $this->makeGuest();
        $this->actingAs($guest, 'guest')
            ->get(route('rooming-chart.index'))
            ->assertStatus(403);
    }

    public function test_guest_user_cannot_access_reports(): void
    {
        $guest = $this->makeGuest();
        $this->actingAs($guest, 'guest')
            ->get(route('reports.index'))
            ->assertStatus(403);
    }

    public function test_guest_user_cannot_access_admin_users(): void
    {
        $guest = $this->makeGuest();
        $this->actingAs($guest, 'guest')
            ->get(route('admin.users.index'))
            ->assertStatus(403);
    }

    public function test_guest_user_cannot_access_activity_logs(): void
    {
        $guest = $this->makeGuest();
        $this->actingAs($guest, 'guest')
            ->get(route('activity-logs.index'))
            ->assertStatus(403);
    }

    // ── Staff (web guard) cannot use guest login route ────────────────

    public function test_staff_credentials_rejected_on_guest_login(): void
    {
        $this->makeStaff('front_desk');

        $this->post(route('guest.login.submit'), [
            'email'    => 'staff@hotel.com',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('guest');
    }

    // ── Direct URL manipulation to staff-only POST routes ────────────

    public function test_unauthenticated_cannot_post_confirm_booking(): void
    {
        $booking = $this->makeBooking();
        $this->post(route('bookings.confirm', $booking))->assertRedirect();
    }

    public function test_unauthenticated_cannot_post_cancel_booking(): void
    {
        $booking = $this->makeBooking();
        $this->post(route('bookings.cancel', $booking))->assertRedirect();
    }

    public function test_unauthenticated_cannot_delete_booking(): void
    {
        $booking = $this->makeBooking();
        $this->delete(route('bookings.destroy', $booking))->assertRedirect();
    }

    // ── Helpers ───────────────────────────────────────────────────────

    private function makeStaff(string $role = 'front_desk'): User
    {
        return User::create([
            'name'     => 'Staff',
            'email'    => 'staff@hotel.com',
            'password' => Hash::make('password123'),
            'role'     => $role,
        ]);
    }

    private function makeGuest(): Guest
    {
        return Guest::create([
            'first_name' => 'Test', 'last_name' => 'Guest',
            'email'      => 'guest@example.com',
            'phone'      => '09171234567',
            'password'   => Hash::make('password123'),
        ]);
    }

    private function makeBooking(): Booking
    {
        $room = Room::create([
            'room_number' => '101', 'room_type' => 'standard_twin',
            'rate_per_night' => 2500, 'capacity' => 2,
            'status' => 'available', 'floor' => 1,
        ]);
        $guest = Guest::create([
            'first_name' => 'Test', 'last_name' => 'Guest',
            'email' => 'bypassguest@example.com', 'phone' => '09171234567',
            'password' => Hash::make('password'),
        ]);
        return Booking::create([
            'guest_id' => $guest->id, 'guest_name' => 'Test Guest',
            'room_number' => '101',
            'check_in' => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(2)->format('Y-m-d'),
            'check_in_time' => '14:00', 'check_out_time' => '12:00',
            'status' => 'pending', 'room_rate' => 2500,
        ]);
    }
}
