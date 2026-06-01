<?php

namespace Tests\Browser;

use App\Models\Room;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Mail;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class EventBookingUITest extends DuskTestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();

        Room::create([
            'room_number'    => 'FH01',
            'room_type'      => 'function_hall',
            'rate_per_night' => 15000,
            'capacity'       => 200,
            'status'         => 'available',
            'floor'          => 1,
        ]);
    }

    // ── Event tab shows date + type fields ────────────────────────────

    public function test_event_tab_shows_fields(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->click('.widget-tab:nth-child(2)')
                    ->waitFor('#e_date', 2)
                    ->assertPresent('#e_date')
                    ->assertPresent('#e_type')
                    ->assertPresent('#btnEventCheck');
        });
    }

    // ── Check availability button enables after inputs filled ─────────

    public function test_event_check_enables_after_inputs(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->click('.widget-tab:nth-child(2)')
                    ->waitFor('#e_date', 2);

            // Fill date via flatpickr
            $browser->script("
                document.getElementById('e_date')._flatpickr.setDate('" . now()->addDays(7)->format('Y-m-d') . "');
                document.getElementById('e_date').dispatchEvent(new Event('change'));
            ");

            $browser->select('#e_type', 'Birthday / Celebration')
                    ->waitUntilEnabled('#btnEventCheck', 3)
                    ->assertEnabled('#btnEventCheck');
        });
    }

    // ── Checking availability shows function hall card ────────────────

    public function test_check_availability_shows_hall_card(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->click('.widget-tab:nth-child(2)')
                    ->waitFor('#e_date', 2);

            $browser->script("
                document.getElementById('e_date')._flatpickr.setDate('" . now()->addDays(7)->format('Y-m-d') . "');
                document.getElementById('e_date').dispatchEvent(new Event('change'));
            ");

            $browser->select('#e_type', 'Corporate Seminar')
                    ->waitUntilEnabled('#btnEventCheck', 3)
                    ->click('#btnEventCheck')
                    ->waitFor('#eventStep2', 5)
                    ->assertVisible('#eventStep2')
                    ->assertSee('Function Hall')
                    ->assertSee('₱15,000.00');
        });
    }

    // ── Change date button resets to step 1 ──────────────────────────

    public function test_change_date_resets_to_step1(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->click('.widget-tab:nth-child(2)')
                    ->waitFor('#e_date', 2);

            $browser->script("
                document.getElementById('e_date')._flatpickr.setDate('" . now()->addDays(7)->format('Y-m-d') . "');
                document.getElementById('e_date').dispatchEvent(new Event('change'));
            ");

            $browser->select('#e_type', 'Debut')
                    ->waitUntilEnabled('#btnEventCheck', 3)
                    ->click('#btnEventCheck')
                    ->waitFor('#eventStep2', 5)
                    ->click('.btn-back')
                    ->waitFor('#eventStep1', 2)
                    ->assertVisible('#eventStep1')
                    ->assertMissing('#eventStep2');
        });
    }

    // ── Event booking form is present in step 2 ───────────────────────

    public function test_event_booking_form_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->click('.widget-tab:nth-child(2)')
                    ->waitFor('#e_date', 2);

            $browser->script("
                document.getElementById('e_date')._flatpickr.setDate('" . now()->addDays(7)->format('Y-m-d') . "');
                document.getElementById('e_date').dispatchEvent(new Event('change'));
            ");

            $browser->select('#e_type', 'Wedding Reception')
                    ->waitUntilEnabled('#btnEventCheck', 3)
                    ->click('#btnEventCheck')
                    ->waitFor('#eventForm', 5)
                    ->assertPresent('input[name="name"]')
                    ->assertPresent('input[name="email"]')
                    ->assertPresent('input[name="phone"]')
                    ->assertPresent('input[name="guests"]')
                    ->assertPresent('button[type="submit"]');
        });
    }
}
