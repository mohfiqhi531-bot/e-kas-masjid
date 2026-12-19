<?php

namespace App\Policies;

use App\Models\TransactionCorrection;
use App\Models\User;

class TransactionCorrectionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole([User::ROLE_BENDAHARA, User::ROLE_ADMINISTRATOR]);
    }

    public function view(User $user, TransactionCorrection $correction): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function approve(User $user, TransactionCorrection $correction): bool
    {
        return $user->isAdministrator();
    }

    public function reject(User $user, TransactionCorrection $correction): bool
    {
        return $user->isAdministrator();
    }
}
