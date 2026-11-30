<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\User;

class ShipmentPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'logistics_operator', 'customer'], true);
    }

    public function view(User $user, Shipment $shipment): bool
    {
        if (in_array($user->role, ['admin', 'logistics_operator'], true)) {
            return true;
        }

        return $user->role === 'customer' && $shipment->customer_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'logistics_operator'], true);
    }

    public function update(User $user, Shipment $shipment): bool
    {
        return in_array($user->role, ['admin', 'logistics_operator'], true);
    }

    public function delete(User $user, Shipment $shipment): bool
    {
        return in_array($user->role, ['admin', 'logistics_operator'], true);
    }
}
