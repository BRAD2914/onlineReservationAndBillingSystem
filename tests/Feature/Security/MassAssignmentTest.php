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
use Illuminate\Support\Facades\Mail;

/**
 * Security Test — Mass Assignment Protection
 *
 * Verifies that $fillable guards prevent attackers from injecting
 * privileged fields (role, status, paid_amount, etc.) through
 * public-facing forms.
 */
class MassAssignmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Room::create([
            'room_number' => '101', 'room_type' => 'standard_twin',
            'rate_per_night' => 2500, 'capacity' => 2,
            'status' => 'available', 'floor' => 1,
        ]);
    }

    // ── Cannot inject status=confirmed on booking submission ──────────

    public function test_cannot_inject_confirmed_status_on_public_booking(): void
    {
        $this->post(route('public.booking.store'), [
            'first_name'  => 'Juan',
            'last_name'   => 'Cruz',
            'email'       => 'juan@example.com',
            'phone'       => '09171234567',
            'room_type'   => 'standard_twin',
            'check_in'    => now()->addDay()->format('Y-m-d'),
            'check_out'   => now()->addDays(2)->format('Y-m-d'),
            'status'      => 'confirmed',   // injected — should be ignored
        ]);

        $booking = Booking::where('guest_name', 'Juan Cruz')->first();
        $this->assertNotNull($booking);
        $this->assertEquals('pending', $booking->status, 'Injected status=confirmed must be ignored');
    }

    // ── Cannot inject paid_amount on booking submission ───────────────

    public function test_cannot_inject_paid_amount_on_public_booking(): void
    {
        $this->post(route('public.booking.store'), [
            'first_name'  => 'Juan',
            'last_name'   => 'Cruz',
            'email'       => 'juan@example.com',
            'phone'       => '09171234567',
            'room_type'   => 'standard_twin',
            'check_in'    => now()->addDay()->format('Y-m-d'),
            'check_out'   => now()->addDays(2)->format('Y-m-d'),
            'paid_amount' => 99999,   // injected
        ]);

        $booking = Booking::where('guest_name', 'Juan Cruz')->first();
        $this->assertNotNull($booking);
        $bill = $booking->bill;
        $this->assertNotNull($bill);
        $this->assertEquals(0, (float) $bill->paid_amount, 'Injected paid_amount must be ignored');
    }

    // ── Cannot inject payment_status=paid on booking submission ──────

    public function test_cannot_inject_payment_status_paid_on_public_booking(): void
    {
        $this->post(route('public.booking.store'), [
            'first_name'     => 'Juan',
            'last_name'      => 'Cruz',
            'email'          => 'juan@example.com',
            'phone'          => '09171234567',
            'room_type'      => 'standard_twin',
            'check_in'       => now()->addDay()->format('Y-m-d'),
            'check_out'      => now()->addDays(2)->format('Y-m-d'),
            'payment_status' => 'paid',   // injected
        ]);

        $booking = Booking::where('guest_name', 'Juan Cruz')->first();
        $this->assertNotNull($booking);
        $this->assertEquals('unpaid', $booking->bill->payment_status, 'Injected payment_status must be ignored');
    }

    // ── Cannot inject role on guest registration via booking ─────────

    public function test_cannot_inject_role_via_public_booking(): void
    {
        $this->post(route('public.booking.store'), [
            'first_name'  => 'Hacker',
            'last_name'   => 'User',
            'email'       => 'hacker@example.com',
            'phone'       => '09171234567',
            'room_type'   => 'standard_twin',
            'check_in'    => now()->addDay()->format('Y-m-d'),
            'check_out'   => now()->addDays(2)->format('Y-m-d'),
            'role'        => 'system_admin',   // injected
        ]);

        $guest = Guest::where('email', 'hacker@example.com')->first();
        $this->assertNotNull($guest);
        // Guest model has no role field — confirm it wasn't set
        $this->assertFalse(isset($guest->role) && $guest->role === 'system_admin',
            'Injected role must not be stored on guest');
    }

    // ── Cannot inject created_by_user_id on public booking ───────────

    public function test_cannot_inject_created_by_user_id_on_public_booking(): void
    {
        $staff = User::create([
            'name' => 'Staff', 'email' => 'staff@hotel.com',
            'password' => Hash::make('password'), 'role' => 'front_desk',
        ]);

        $this->post(route('public.booking.store'), [
            'first_name'          => 'Juan',
            'last_name'           => 'Cruz',
            'email'               => 'juan@example.com',
            'phone'               => '09171234567',
            'room_type'           => 'standard_twin',
            'check_in'            => now()->addDay()->format('Y-m-d'),
            'check_out'           => now()->addDays(2)->format('Y-m-d'),
            'created_by_user_id'  => $staff->id,   // injected
        ]);

        $booking = Booking::where('guest_name', 'Juan Cruz')->first();
        $this->assertNotNull($booking);
        $this->assertNull($booking->created_by_user_id,
            'Injected created_by_user_id must not be stored via public booking');
    }
}
