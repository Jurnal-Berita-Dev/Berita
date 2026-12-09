<?php

namespace App\Policies;

use App\Models\Ad;
use App\Models\User;

class AdPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active && in_array($user->role, [User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN], true);
    }

    public function view(User $user, Ad $ad): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Ad $ad): bool
    {
        if ($ad->type === Ad::TYPE_SCRIPT) {
            return $user->isSuperAdmin();
        }

        return $this->viewAny($user);
    }

    public function delete(User $user, Ad $ad): bool
    {
        if ($ad->type === Ad::TYPE_SCRIPT) {
            return $user->isSuperAdmin();
        }

        return $this->viewAny($user);
    }

    public function deleteAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }
}
