<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    // run the database seeds.
    public function run(): void
    {
        $users = [
            ['email' => 'sysadmin@casarafael.com',  'name' => 'System Administrator', 'password' => 'SysAdmin2024!',  'role' => 'system_admin', 'phone' => '+63 917 123 4567'],
            ['email' => 'admin@booking.com',         'name' => 'Admin User',           'password' => 'admin123',        'role' => 'admin',        'phone' => null],
            ['email' => 'frontdesk1@booking.com',    'name' => 'Front Desk 1',         'password' => 'frontdesk123',    'role' => 'front_desk',   'phone' => null],
            ['email' => 'frontdesk2@booking.com',    'name' => 'Front Desk 2',         'password' => 'frontdesk123',    'role' => 'front_desk',   'phone' => null],
            ['email' => 'frontdesk3@booking.com',    'name' => 'Front Desk 3',         'password' => 'frontdesk123',    'role' => 'front_desk',   'phone' => null],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'name'              => $user['name'],
                    'password'          => Hash::make($user['password']),
                    'role'              => $user['role'],
                    'phone'             => $user['phone'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
