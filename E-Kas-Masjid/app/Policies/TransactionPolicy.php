<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

class TransactionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole([User::ROLE_BENDAHARA, User::ROLE_ADMINISTRATOR]);
    }

    public function view(User $user, Transaction $transaction): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Transaction $transaction): bool
    {
        if ($user->isAdministrator()) {
            return true;
        }

        return $user->isBendahara()
            && $transaction->isPending()
            && $transaction->created_by === $user->id;
    }

    public function delete(User $user, Transaction $transaction): bool
    {
        return $user->isAdministrator();
    }

    public function restore(User $user, Transaction $transaction): bool
    {
        return $user->isAdministrator();
    }

    public function approve(User $user, Transaction $transaction): bool
    {
        return $user->isAdministrator();
    }

    public function reject(User $user, Transaction $transaction): bool
    {
        return $user->isAdministrator();
    }

    public function downloadProof(User $user, Transaction $transaction): bool
    {
        return $user->isAdministrator()
            || $user->isBendahara()
            || $transaction->hasPublicProof();
    }
}
