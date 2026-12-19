<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdministrator();
    }

    public function create(User $user): bool
    {
        return $user->isAdministrator();
    }

    public function update(User $user, User $target): bool
    {
        return $user->isAdministrator();
    }

    public function updateRole(User $user, User $target): bool
    {
        if (! $user->isAdministrator()) {
            return false;
        }

        // Administrator terakhir tidak boleh diturunkan menjadi role lain.
        if ($target->isAdministrator() && $target->id === $user->id) {
            return true;
        }

        if ($target->isAdministrator()) {
            return User::query()
                ->where('role', User::ROLE_ADMINISTRATOR)
                ->where('is_active', true)
                ->whereKeyNot($target->id)
                ->exists();
        }

        return true;
    }

    public function toggleActive(User $user, User $target): bool
    {
        if (! $user->isAdministrator() || $user->id === $target->id) {
            return false;
        }

        if ($target->isAdministrator() && $target->is_active) {
            return User::query()
                ->where('role', User::ROLE_ADMINISTRATOR)
                ->where('is_active', true)
                ->whereKeyNot($target->id)
                ->exists();
        }

        return true;
    }
}
