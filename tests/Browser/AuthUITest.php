<?php

namespace Tests\Browser;

use App\Models\User;
use App\Models\Guest;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AuthUITest extends DuskTestCase
{
    use DatabaseMigrations;

    // ── Staff login form renders correctly ────────────────────────────

    public function test_staff_login_page_renders(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->assertSee('Sign In')
                    ->assertPresent('input[name="email"]')
                    ->assertPresent('input[name="password"]')
                    ->assertPresent('button[type="submit"]');
        });
    }

    // ── Staff can log in and reach dashboard ──────────────────────────

    public function test_staff_can_login(): void
    {
        User::create([
            'name'     => 'Front Desk',
            'email'    => 'fd@hotel.com',
            'password' => Hash::make('password123'),
            'role'     => 'front_desk',
        ]);

        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'fd@hotel.com')
                    ->type('password', 'password123')
                    ->press('button[type="submit"]')
                    ->assertPathIs('/dashboard');
        });
    }

    // ── Wrong credentials shows error ─────────────────────────────────

    public function test_wrong_credentials_shows_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'nobody@hotel.com')
                    ->type('password', 'wrongpass')
                    ->press('button[type="submit"]')
                    ->assertPathIs('/login')
                    ->assertSee('No account found');
        });
    }

    // ── Guest login page renders ──────────────────────────────────────

    public function test_guest_login_page_renders(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/guest-login')
                    ->assertPresent('input[name="email"]')
                    ->assertPresent('input[name="password"]');
        });
    }

    // ── Guest can log in ──────────────────────────────────────────────

    public function test_guest_can_login(): void
    {
        Guest::create([
            'first_name' => 'Maria',
            'last_name'  => 'Santos',
            'email'      => 'maria@example.com',
            'phone'      => '09171234567',
            'password'   => Hash::make('password123'),
        ]);

        $this->browse(function (Browser $browser) {
            $browser->visit('/guest-login')
                    ->type('email', 'maria@example.com')
                    ->type('password', 'password123')
                    ->press('button[type="submit"]')
                    ->assertPathIs('/dashboard');
        });
    }
}
