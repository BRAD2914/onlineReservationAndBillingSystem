<?php

namespace Tests\Browser;

use App\Models\Room;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class BookingFormUITest extends DuskTestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        Room::create([
            'room_number'    => '101',
            'room_type'      => 'standard_twin',
            'rate_per_night' => 2500,
            'capacity'       => 2,
            'status'         => 'available',
            'floor'          => 1,
        ]);
    }

    // ── Booking page loads with all sections ──────────────────────────

    public function test_booking_page_loads(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->assertSee('Casa Rafael')
                    ->assertSee('Book a Room')
                    ->assertSee('Book an Event')
                    ->assertSee('Send Inquiry');
        });
    }

    // ── Hero section is visible ───────────────────────────────────────

    public function test_hero_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->assertSee('Your Perfect Stay')
                    ->assertSee('Casa Rafael');
        });
    }

    // ── Navbar links are present ──────────────────────────────────────

    public function test_navbar_links_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->assertSeeLink('Home')
                    ->assertPresent('.btn-booknow');
        });
    }

    // ── Dark mode toggle is present ───────────────────────────────────

    public function test_dark_mode_toggle_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->assertPresent('#darkModeToggle');
        });
    }

    // ── Check availability button is disabled without dates ───────────

    public function test_check_availability_disabled_without_dates(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->assertDisabled('#btnCheck');
        });
    }

    // ── Switching to Book an Event tab works ──────────────────────────

    public function test_event_tab_switch(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->click('.widget-tab:nth-child(2)')
                    ->waitFor('#tabEvent', 2)
                    ->assertVisible('#eventStep1');
        });
    }

    // ── Event check availability button disabled without inputs ───────

    public function test_event_check_disabled_without_inputs(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->click('.widget-tab:nth-child(2)')
                    ->waitFor('#btnEventCheck', 2)
                    ->assertDisabled('#btnEventCheck');
        });
    }

    // ── Rooms section is visible ──────────────────────────────────────

    public function test_rooms_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->assertSee('Our Rooms')
                    ->assertSee('Standard Twin');
        });
    }

    // ── Location section is visible ───────────────────────────────────

    public function test_location_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->assertSee('Find Us')
                    ->assertSee('Getting Here');
        });
    }

    // ── Contact section is visible ────────────────────────────────────

    public function test_contact_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->assertSee('Need Help')
                    ->assertSee('0943 063 0512');
        });
    }

    // ── Footer is visible ─────────────────────────────────────────────

    public function test_footer_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    ->scrollIntoView('footer')
                    ->assertSee('Casa Rafael Business Inn');
        });
    }

    // ── Booking form validation shows errors ──────────────────────────

    public function test_booking_form_validation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/book-room')
                    // Try to submit step 3 form with empty fields
                    ->script("document.getElementById('step3').classList.add('active')");

            $browser->press('#submitBtn')
                    ->waitFor('.alert-danger, [required]:invalid', 3);
            // Form should not have submitted (still on same page)
            $browser->assertPathIs('/book-room');
        });
    }
}
