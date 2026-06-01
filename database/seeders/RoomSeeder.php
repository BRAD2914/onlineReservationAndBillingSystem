<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rates = [
            'Single'  => 1709,
            'Standard'=> 1899,
            'Twin'    => 1969,
            'Deluxe'  => 2769,
        ];

        // 22 rooms with random types, room numbers 101-122
        $types = ['Single','Standard','Twin','Deluxe'];

        // distribute randomly but seed for consistency
        $assigned = [
            101 => 'Standard', 102 => 'Twin',     103 => 'Single',  104 => 'Deluxe',
            105 => 'Standard', 106 => 'Single',   107 => 'Twin',    108 => 'Standard',
            109 => 'Deluxe',   110 => 'Single',   111 => 'Twin',    112 => 'Standard',
            113 => 'Deluxe',   114 => 'Single',   115 => 'Standard',116 => 'Twin',
            117 => 'Deluxe',   118 => 'Standard', 119 => 'Single',  120 => 'Twin',
            121 => 'Deluxe',   122 => 'Standard',
        ];

        foreach ($assigned as $number => $type) {
            Room::firstOrCreate(
                ['room_number' => (string) $number],
                [
                    'room_type'      => $type,
                    'rate_per_night' => $rates[$type],
                    'capacity'       => in_array($type, ['Twin','Standard']) ? 2 : ($type === 'Deluxe' ? 3 : 1),
                    'status'         => 'available',
                    'floor'          => $number < 110 ? '1st' : ($number < 120 ? '2nd' : '3rd'),
                ]
            );
        }
    }
}
