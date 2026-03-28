<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'first_name' => 'Admin',
                'middle_name' => null,
                'last_name' => 'User',
                'email' => 'admin@sms.com',
                'password' => Hash::make('password'),
                'role_id' => 1,        // Admin
                'user_status_id' => 1, // Active
            ],
            [
                'first_name' => 'Regular',
                'middle_name' => null,
                'last_name' => 'User',
                'email' => 'user@sms.com',
                'password' => Hash::make('password'),
                'role_id' => 3,        // Teacher (regular user)
                'user_status_id' => 1, // Active
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(['email' => $user['email']], $user);
        }
    }
}
