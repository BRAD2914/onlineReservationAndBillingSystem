<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserModelTest extends TestCase
{
    private function makeUser(string $role): User
    {
        $user = new User();
        $user->role = $role;
        return $user;
    }

    // ── Role check helpers ────────────────────────────────────────────

    public function test_is_admin(): void
    {
        $this->assertTrue($this->makeUser('admin')->isAdmin());
        $this->assertFalse($this->makeUser('front_desk')->isAdmin());
    }

    public function test_is_system_admin(): void
    {
        $this->assertTrue($this->makeUser('system_admin')->isSystemAdmin());
        $this->assertFalse($this->makeUser('admin')->isSystemAdmin());
    }

    public function test_is_front_desk(): void
    {
        $this->assertTrue($this->makeUser('front_desk')->isFrontDesk());
        $this->assertFalse($this->makeUser('admin')->isFrontDesk());
    }

    public function test_is_guest(): void
    {
        $this->assertTrue($this->makeUser('guest')->isGuest());
        $this->assertFalse($this->makeUser('admin')->isGuest());
    }

    // ── Access level helpers ──────────────────────────────────────────

    public function test_has_full_access_for_admin_roles(): void
    {
        $this->assertTrue($this->makeUser('system_admin')->hasFullAccess());
        $this->assertTrue($this->makeUser('admin')->hasFullAccess());
        $this->assertFalse($this->makeUser('front_desk')->hasFullAccess());
    }

    public function test_can_access_admin_features(): void
    {
        $this->assertTrue($this->makeUser('system_admin')->canAccessAdminFeatures());
        $this->assertTrue($this->makeUser('admin')->canAccessAdminFeatures());
        $this->assertFalse($this->makeUser('front_desk')->canAccessAdminFeatures());
    }

    public function test_can_access_front_desk_features(): void
    {
        $this->assertTrue($this->makeUser('system_admin')->canAccessFrontDeskFeatures());
        $this->assertTrue($this->makeUser('admin')->canAccessFrontDeskFeatures());
        $this->assertTrue($this->makeUser('front_desk')->canAccessFrontDeskFeatures());
        $this->assertFalse($this->makeUser('guest')->canAccessFrontDeskFeatures());
    }
}
