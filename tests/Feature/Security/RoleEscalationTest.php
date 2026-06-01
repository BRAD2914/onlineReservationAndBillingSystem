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
 * Security Test — Role Escalation / Privilege Escalation
 *
 * Verifies that lower-privilege roles cannot access or perform actions
 * reserved for higher-privilege roles.
 */
class RoleEscalationTest extends TestCase
{
    use RefreshDatabase;

    // ── Admin cannot perform front-desk write actions ─────────────────

    public function test_admin_cannot_confirm_booking(): void
    {
        $admin   = $this->makeUser('admin');
        $booking = $this->makeBooking();

        $this->actingAs($admin)
            ->post(route('bookings.confirm', $booking))
            ->assertStatus(403);
    }

    public function test_admin_cannot_cancel_booking(): void
    {
        $admin   = $this->makeUser('admin');
        $booking = $this->makeBooking();

        $this->actingAs($admin)
            ->post(route('bookings.cancel', $booking))
            ->assertStatus(403);
    }

    public function test_admin_cannot_create_booking(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->get(route('bookings.create'))
            ->assertStatus(403);
    }

    public function test_admin_cannot_add_payment_to_bill(): void
    {
        $admin = $this->makeUser('admin');
        $bill  = $this->makeBill();

        $this->actingAs($admin)
            ->post(route('bills.payments.add', $bill), [
                'amount' => 1000, 'payment_method' => 'cash',
            ])->assertStatus(403);
    }

    public function test_admin_cannot_check_in_guest(): void
    {
        $admin   = $this->makeUser('admin');
        $booking = $this->makeBooking();

        $this->actingAs($admin)
            ->post(route('rooming-chart.check-in', $booking))
            ->assertStatus(403);
    }

    public function test_admin_cannot_check_out_guest(): void
    {
        $admin   = $this->makeUser('admin');
        $booking = $this->makeBooking();

        $this->actingAs($admin)
            ->post(route('rooming-chart.check-out', $booking))
            ->assertStatus(403);
    }

    // ── Front desk cannot access admin-only routes ────────────────────

    public function test_front_desk_cannot_access_activity_logs(): void
    {
        $fd = $this->makeUser('front_desk');

        $this->actingAs($fd)
            ->get(route('activity-logs.index'))
            ->assertStatus(403);
    }

    public function test_front_desk_cannot_access_admin_users(): void
    {
        $fd = $this->makeUser('front_desk');

        $this->actingAs($fd)
            ->get(route('admin.users.index'))
            ->assertStatus(403);
    }

    public function test_front_desk_cannot_access_monitoring(): void
    {
        $fd = $this->makeUser('front_desk');

        $this->actingAs($fd)
            ->get(route('monitoring.index'))
            ->assertStatus(403);
    }

    public function test_front_desk_cannot_access_payment_settings(): void
    {
        $fd = $this->makeUser('front_desk');

        $this->actingAs($fd)
            ->get(route('admin.payment-settings.index'))
            ->assertStatus(403);
    }

    // ── Guest cannot access other guests' bills ───────────────────────

    public function test_guest_cannot_view_another_guests_bill(): void
    {
        $guest1 = $this->makeGuest('guest1@example.com');
        $guest2 = $this->makeGuest('guest2@example.com');

        Room::firstOrCreate(['room_number' => '102'], [
            'room_type' => 'standard_twin', 'rate_per_night' => 2500,
            'capacity' => 2, 'status' => 'available', 'floor' => 1,
        ]);

        $booking = Booking::create([
            'guest_id' => $guest2->id, 'guest_name' => 'Guest Two',
            'room_number' => '102',
            'check_in' => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(2)->format('Y-m-d'),
            'check_in_time' => '14:00', 'check_out_time' => '12:00',
            'status' => 'confirmed', 'room_rate' => 2500,
        ]);
        $bill = Bill::create([
            'booking_id' => $booking->id, 'guest_id' => $guest2->id,
            'room_charges' => 2500, 'tax' => 0, 'total_amount' => 2500,
            'paid_amount' => 0, 'payment_status' => 'unpaid',
            'charges' => [], 'payments' => [],
        ]);

        // GuestBillController scopes to guest — returns 404 (not 403) for other guest's bill
        $this->actingAs($guest1, 'guest')
            ->get(route('guest.bills.show', $bill))
            ->assertStatus(404);
    }

    // ── System admin has full access ──────────────────────────────────

    public function test_system_admin_can_access_all_admin_routes(): void
    {
        $sysAdmin = $this->makeUser('system_admin');

        $this->actingAs($sysAdmin)->get(route('activity-logs.index'))->assertStatus(200);
        $this->actingAs($sysAdmin)->get(route('admin.users.index'))->assertStatus(200);
        $this->actingAs($sysAdmin)->get(route('monitoring.index'))->assertStatus(200);
        $this->actingAs($sysAdmin)->get(route('admin.payment-settings.index'))->assertStatus(200);
    }

    public function test_system_admin_can_perform_front_desk_actions(): void
    {
        $sysAdmin = $this->makeUser('system_admin');
        $booking  = $this->makeBooking();

        $this->actingAs($sysAdmin)
            ->post(route('bookings.confirm', $booking))
            ->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    // ── Helpers ───────────────────────────────────────────────────────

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

    private function makeGuest(string $email = 'guest@example.com'): Guest
    {
        static $i = 0;
        return Guest::create([
            'first_name' => 'Guest', 'last_name' => 'User' . (++$i),
            'email'      => $email,
            'phone'      => '09171234567',
            'password'   => Hash::make('password'),
        ]);
    }

    private function makeBooking(): Booking
    {
        Room::firstOrCreate(['room_number' => '101'], [
            'room_type' => 'standard_twin', 'rate_per_night' => 2500,
            'capacity' => 2, 'status' => 'available', 'floor' => 1,
        ]);
        $guest = Guest::firstOrCreate(['email' => 'bookingguest@example.com'], [
            'first_name' => 'Booking', 'last_name' => 'Guest',
            'phone' => '09171234567', 'password' => Hash::make('password'),
        ]);
        $booking = Booking::create([
            'guest_id' => $guest->id, 'guest_name' => 'Test Guest',
            'room_number' => '101',
            'check_in' => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(2)->format('Y-m-d'),
            'check_in_time' => '14:00', 'check_out_time' => '12:00',
            'status' => 'pending', 'room_rate' => 2500,
        ]);
        Bill::create([
            'booking_id' => $booking->id, 'guest_id' => $guest->id,
            'room_charges' => 2500, 'tax' => 0, 'total_amount' => 2500,
            'paid_amount' => 0, 'payment_status' => 'unpaid',
            'charges' => [], 'payments' => [],
        ]);
        return $booking;
    }

    private function makeBill(): Bill
    {
        $booking = $this->makeBooking();
        return $booking->bill;
    }
}
