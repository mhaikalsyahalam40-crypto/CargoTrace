<?php

namespace App\Policies;

use App\Models\Carrier;
use App\Models\User;

class CarrierPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'logistics_operator'], true);
    }

    public function view(User $user, Carrier $carrier): bool
    {
        return in_array($user->role, ['admin', 'logistics_operator'], true);
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Carrier $carrier): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Carrier $carrier): bool
    {
        return $user->role === 'admin';
    }
}
