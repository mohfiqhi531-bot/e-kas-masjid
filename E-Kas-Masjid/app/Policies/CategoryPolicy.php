<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\SystemSetting;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    public function create(User $user): bool
    {
        return $this->canManage($user);
    }

    public function update(User $user, Category $category): bool
    {
        return $this->canManage($user);
    }

    public function toggle(User $user, Category $category): bool
    {
        return $this->canManage($user);
    }

    private function canManage(User $user): bool
    {
        if ($user->isAdministrator()) {
            return true;
        }

        return $user->isBendahara()
            && (bool) SystemSetting::getValue('bendahara_can_manage_categories', false);
    }
}
