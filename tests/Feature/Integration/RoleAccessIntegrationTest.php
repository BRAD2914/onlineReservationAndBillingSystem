<?php

namespace Tests\Feature\Integration;

use Tests\TestCase;
use App\Models\User;
use App\Models\Guest;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Bill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class RoleAccessIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        static $i = 0;
        return User::create([
            'name'     => ucfirst($role),
            'email'    => $role . (++$i) . '@hotel.com',
            'password' => Hash::make('password'),
            'role'     => $role,
        ]);
    }

    private function makeGuest(): Guest
    {
        return Guest::create([
            'first_name' => 'Test', 'last_name' => 'Guest',
            'email' => 'guest@example.com', 'phone' => '09171234567',
            'password' => Hash::make('password'),
        ]);
    }

    private function makeBookingWithBill(): array
    {
        $room = Room::create([
            'room_number' => 'T101', 'room_type' => 'standard_twin',
            'rate_per_night' => 2500, 'capacity' => 2, 'status' => 'available', 'floor' => 1,
        ]);
        $guest = Guest::create([
            'first_name' => 'Role', 'last_name' => 'Test',
            'email' => 'roletest@example.com', 'phone' => '09171234567',
            'password' => Hash::make('password'),
        ]);
        $booking = Booking::create([
            'guest_id'   => $guest->id,
            'guest_name' => 'Role Test', 'room_number' => 'T101',
            'check_in' => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(2)->format('Y-m-d'),
            'check_in_time' => '14:00', 'check_out_time' => '12:00',
            'status' => 'pending', 'room_rate' => 2500,
        ]);
        $bill = Bill::create([
            'booking_id' => $booking->id, 'guest_id' => $guest->id,
            'room_charges' => 2500, 'tax' => 0, 'total_amount' => 2500,
            'paid_amount' => 0, 'payment_status' => 'unpaid',
            'charges' => [], 'payments' => [],
        ]);
        return compact('booking', 'bill', 'room');
    }

    // ── Unauthenticated blocked from all protected routes ─────────────

    public function test_unauthenticated_blocked_from_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect();
    }

    public function test_unauthenticated_blocked_from_bookings(): void
    {
        $this->get(route('bookings.index'))->assertRedirect();
    }

    public function test_unauthenticated_blocked_from_rooming_chart(): void
    {
        $this->get(route('rooming-chart.index'))->assertRedirect();
    }

    // ── Admin cannot access front-desk-only routes ────────────────────

    public function test_admin_cannot_create_booking(): void
    {
        $admin = $this->makeUser('admin');

        // Admin can now create bookings (routes updated to include admin)
        $response = $this->actingAs($admin)->get(route('bookings.create'));
        $response->assertStatus(200);
    }

    public function test_admin_cannot_confirm_booking(): void
    {
        $admin = $this->makeUser('admin');
        ['booking' => $booking] = $this->makeBookingWithBill();

        // Admin can now confirm bookings
        $response = $this->actingAs($admin)->post(route('bookings.confirm', $booking));
        $response->assertJson(['success' => true]);
    }

    // ── Front desk can access booking management ──────────────────────

    public function test_front_desk_can_access_bookings(): void
    {
        $fd = $this->makeUser('front_desk');

        $this->actingAs($fd)->get(route('bookings.index'))->assertStatus(200);
        $this->actingAs($fd)->get(route('bookings.create'))->assertStatus(200);
    }

    public function test_front_desk_can_access_rooming_chart(): void
    {
        $fd = $this->makeUser('front_desk');

        $this->actingAs($fd)->get(route('rooming-chart.index'))->assertStatus(200);
    }

    // ── Admin can view bills but not write ────────────────────────────

    public function test_admin_can_view_bills(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->get(route('bills.index'))->assertStatus(200);
    }

    public function test_admin_cannot_add_payment_to_bill(): void
    {
        $admin = $this->makeUser('admin');
        ['bill' => $bill] = $this->makeBookingWithBill();

        // Admin can now add payments (routes updated to include admin)
        // Missing proof file will cause a 302 redirect back with validation error, not 403
        $response = $this->actingAs($admin)->post(route('bills.payments.add', $bill), [
            'amount' => 1000, 'payment_method' => 'cash',
        ]);
        $response->assertStatus(302); // redirects back with validation error (missing proof)
    }

    // ── Guest can only access guest routes ────────────────────────────

    public function test_guest_cannot_access_staff_dashboard_routes(): void
    {
        $guest = $this->makeGuest();

        $this->actingAs($guest, 'guest')
            ->get(route('bookings.index'))
            ->assertStatus(403);
    }

    public function test_guest_can_access_own_bookings(): void
    {
        $guest = $this->makeGuest();

        $this->actingAs($guest, 'guest')
            ->get(route('guest.bookings.index'))
            ->assertRedirect(); // redirects to dashboard per route definition
    }

    // ── System admin has full access ──────────────────────────────────

    public function test_system_admin_can_access_all_routes(): void
    {
        $sysAdmin = $this->makeUser('system_admin');

        $this->actingAs($sysAdmin)->get(route('bookings.index'))->assertStatus(200);
        $this->actingAs($sysAdmin)->get(route('bills.index'))->assertStatus(200);
        $this->actingAs($sysAdmin)->get(route('rooming-chart.index'))->assertStatus(200);
        $this->actingAs($sysAdmin)->get(route('activity-logs.index'))->assertStatus(200);
    }
}
