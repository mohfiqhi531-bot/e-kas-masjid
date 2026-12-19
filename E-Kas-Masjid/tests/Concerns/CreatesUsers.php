<?php

namespace Tests\Concerns;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

trait CreatesUsers
{
    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function makeUser(string $role = User::ROLE_JAMAAH, array $overrides = []): User
    {
        static $counter = 0;
        $counter++;

        return User::query()->create(array_merge([
            'name' => 'User '.$role.' '.$counter,
            'email' => $role.$counter.'@example.test',
            'password' => Hash::make('password123'),
            'role' => $role,
            'is_active' => true,
        ], $overrides));
    }
}
