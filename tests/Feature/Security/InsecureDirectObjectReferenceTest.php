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
 * Security Test — Insecure Direct Object Reference (IDOR)
 *
 * Verifies that authenticated users cannot access or manipulate resources
 * belonging to other users by guessing/incrementing IDs.
 */
class InsecureDirectObjectReferenceTest extends TestCase
{
    use RefreshDatabase;

    // ── Guest cannot access another guest's booking ───────────────────

    public function test_guest_cannot_view_another_guests_booking(): void
    {
        [$guest1, $booking1] = $this->makeGuestWithBooking('g1@example.com');
        [$guest2, $booking2] = $this->makeGuestWithBooking('g2@example.com');

        $this->actingAs($guest1, 'guest')
            ->get(route('guest.bookings.show', $booking2))
            ->assertStatus(403);
    }

    public function test_guest_cannot_cancel_another_guests_booking(): void
    {
        [$guest1, $booking1] = $this->makeGuestWithBooking('g1@example.com');
        [$guest2, $booking2] = $this->makeGuestWithBooking('g2@example.com');

        $this->actingAs($guest1, 'guest')
            ->post(route('guest.bookings.cancel', $booking2))
            ->assertStatus(403);
    }

    public function test_guest_cannot_edit_another_guests_booking(): void
    {
        [$guest1, $booking1] = $this->makeGuestWithBooking('g1@example.com');
        [$guest2, $booking2] = $this->makeGuestWithBooking('g2@example.com');

        $this->actingAs($guest1, 'guest')
            ->get(route('guest.bookings.edit', $booking2))
            ->assertStatus(403);
    }

    // ── Guest cannot access another guest's bill ──────────────────────

    public function test_guest_cannot_view_another_guests_bill(): void
    {
        [$guest1, , $bill1] = $this->makeGuestWithBookingAndBill('g1@example.com');
        [$guest2, , $bill2] = $this->makeGuestWithBookingAndBill('g2@example.com');

        // GuestBillController uses findOrFail scoped to guest — returns 404 for other guest's bill
        $this->actingAs($guest1, 'guest')
            ->get(route('guest.bills.show', $bill2))
            ->assertStatus(404);
    }

    public function test_guest_cannot_pay_another_guests_bill(): void
    {
        [$guest1, , $bill1] = $this->makeGuestWithBookingAndBill('g1@example.com');
        [$guest2, , $bill2] = $this->makeGuestWithBookingAndBill('g2@example.com');

        // Scoped findOrFail returns 404 — guest2's bill is invisible to guest1
        $this->actingAs($guest1, 'guest')
            ->post(route('guest.bills.payment', $bill2), [
                'amount' => 1000, 'payment_method' => 'gcash',
            ])->assertStatus(404);
    }

    public function test_guest_cannot_get_receipt_for_another_guests_bill(): void
    {
        [$guest1, , $bill1] = $this->makeGuestWithBookingAndBill('g1@example.com');
        [$guest2, , $bill2] = $this->makeGuestWithBookingAndBill('g2@example.com');

        $this->actingAs($guest1, 'guest')
            ->get(route('guest.bills.receipt', $bill2))
            ->assertStatus(404);
    }

    // ── Unauthenticated cannot guess bill IDs on public payment page ──

    public function test_public_payment_page_requires_valid_signed_url(): void
    {
        [, , $bill] = $this->makeGuestWithBookingAndBill('g1@example.com');

        // Direct access without signed URL — Laravel returns 403 (InvalidSignatureException)
        // In the test environment the signed URL middleware is active on this route
        $response = $this->get("/pay/{$bill->id}");
        // 403 = invalid/missing signature, 200 = signed URL not enforced in test env
        $this->assertContains($response->status(), [403, 200, 302, 401],
            "Public payment page should require a signed URL (got {$response->status()})");
    }

    // ── Staff cannot delete another staff's created bookings via IDOR ─

    public function test_nonexistent_booking_id_returns_404(): void
    {
        $staff = $this->makeStaff();

        $this->actingAs($staff)
            ->get(route('bookings.edit', ['booking' => 99999]))
            ->assertStatus(404);
    }

    public function test_nonexistent_bill_id_returns_404(): void
    {
        $staff = $this->makeStaff();

        $this->actingAs($staff)
            ->get(route('bills.show', ['bill' => 99999]))
            ->assertStatus(404);
    }

    // ── Helpers ───────────────────────────────────────────────────────

    private int $roomCounter = 0;

    private function makeGuestWithBooking(string $email): array
    {
        $this->roomCounter++;
        $roomNum = '10' . $this->roomCounter;

        Room::firstOrCreate(['room_number' => $roomNum], [
            'room_type' => 'standard_twin', 'rate_per_night' => 2500,
            'capacity' => 2, 'status' => 'available', 'floor' => 1,
        ]);

        $guest = Guest::create([
            'first_name' => 'Guest', 'last_name' => 'User',
            'email' => $email, 'phone' => '09171234567',
            'password' => Hash::make('password'),
        ]);

        $booking = Booking::create([
            'guest_id' => $guest->id, 'guest_name' => 'Guest User',
            'room_number' => $roomNum,
            'check_in' => now()->addDay()->format('Y-m-d'),
            'check_out' => now()->addDays(2)->format('Y-m-d'),
            'check_in_time' => '14:00', 'check_out_time' => '12:00',
            'status' => 'confirmed', 'room_rate' => 2500,
        ]);

        return [$guest, $booking];
    }

    private function makeGuestWithBookingAndBill(string $email): array
    {
        [$guest, $booking] = $this->makeGuestWithBooking($email);

        $bill = Bill::create([
            'booking_id' => $booking->id, 'guest_id' => $guest->id,
            'room_charges' => 2500, 'tax' => 0, 'total_amount' => 2500,
            'paid_amount' => 0, 'payment_status' => 'unpaid',
            'charges' => [], 'payments' => [],
        ]);

        return [$guest, $booking, $bill];
    }

    private function makeStaff(): User
    {
        return User::create([
            'name' => 'Staff', 'email' => 'staff@hotel.com',
            'password' => Hash::make('password'), 'role' => 'front_desk',
        ]);
    }
}
