<?php

namespace App\Console\Commands;

use App\Models\Room;
use Illuminate\Console\Command;

class AutoUnblockRooms extends Command
{
    protected $signature = 'rooms:auto-unblock';
    protected $description = 'Automatically unblock rooms whose block period has ended';

    public function handle()
    {
        $this->info('Checking for rooms to auto-unblock...');

        $rooms = Room::where('status', 'blocked')
            ->where('auto_unblock', true)
            ->whereNotNull('blocked_until')
            ->whereDate('blocked_until', '<', now())
            ->get();

        if ($rooms->isEmpty()) {
            $this->info('No rooms to unblock.');
            return 0;
        }

        $count = 0;
        foreach ($rooms as $room) {
            $room->update([
                'status' => 'available',
                'block_reason' => null,
                'blocked_from' => null,
                'blocked_until' => null,
                'auto_unblock' => false,
            ]);

            \App\Models\ActivityLog::log(
                'room_auto_unblocked',
                "Room {$room->room_number} automatically unblocked (block period ended)"
            );

            $this->info("Unblocked Room {$room->room_number}");
            $count++;
        }

        $this->info("Successfully auto-unblocked {$count} room(s).");
        return 0;
    }
}
