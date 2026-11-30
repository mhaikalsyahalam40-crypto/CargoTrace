<?php

namespace App\Policies;

use App\Models\ShipmentException;
use App\Models\User;

class ShipmentExceptionPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'logistics_operator'], true);
    }

    public function view(User $user, ShipmentException $exception): bool
    {
        if (in_array($user->role, ['admin', 'logistics_operator'], true)) {
            return true;
        }

        return $user->role === 'customer'
            && $exception->shipment?->customer_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'logistics_operator'], true);
    }

    public function update(User $user, ShipmentException $exception): bool
    {
        return in_array($user->role, ['admin', 'logistics_operator'], true);
    }

    public function delete(User $user, ShipmentException $exception): bool
    {
        return $user->role === 'admin';
    }
}
