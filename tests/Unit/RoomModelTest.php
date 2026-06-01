<?php

namespace Tests\Unit;

use App\Models\Room;
use PHPUnit\Framework\TestCase;

class RoomModelTest extends TestCase
{
    private function makeRoom(string $status = 'available'): Room
    {
        $room = new Room();
        $room->status = $status;
        return $room;
    }

    // ── Status helpers ────────────────────────────────────────────────

    public function test_is_available(): void
    {
        $this->assertTrue($this->makeRoom('available')->isAvailable());
        $this->assertFalse($this->makeRoom('occupied')->isAvailable());
    }

    public function test_is_occupied(): void
    {
        $this->assertTrue($this->makeRoom('occupied')->isOccupied());
        $this->assertFalse($this->makeRoom('available')->isOccupied());
    }

    public function test_is_blocked(): void
    {
        $this->assertTrue($this->makeRoom('blocked')->isBlocked());
        $this->assertFalse($this->makeRoom('available')->isBlocked());
    }

    public function test_can_be_booked_only_when_available(): void
    {
        $this->assertTrue($this->makeRoom('available')->canBeBooked());
        $this->assertFalse($this->makeRoom('occupied')->canBeBooked());
        $this->assertFalse($this->makeRoom('blocked')->canBeBooked());
        $this->assertFalse($this->makeRoom('maintenance')->canBeBooked());
    }
}
