<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Ahmad Fauzi (Jamaah)',
                'email' => 'jamaah@gmail.com',
                'password' => Hash::make('jamaah123'),
                'role' => User::ROLE_JAMAAH,
                'phone' => '081234567890',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'H. Sulaiman (Bendahara)',
                'email' => 'bendahara@ekasmasjid.test',
                'password' => Hash::make('bendahara123'),
                'role' => User::ROLE_BENDAHARA,
                'phone' => '081298765432',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Ust. Ridwan Hakim (Administrator)',
                'email' => 'admin@ekasmasjid.test',
                'password' => Hash::make('admin123'),
                'role' => User::ROLE_ADMINISTRATOR,
                'phone' => '081122334455',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::query()->updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
