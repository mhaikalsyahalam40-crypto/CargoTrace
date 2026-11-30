<?php

namespace App\Policies;

use App\Models\TrackingEvent;
use App\Models\User;

class TrackingEventPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'logistics_operator'], true);
    }

    public function view(User $user, TrackingEvent $trackingEvent): bool
    {
        if (in_array($user->role, ['admin', 'logistics_operator'], true)) {
            return true;
        }

        return $user->role === 'customer'
            && $trackingEvent->shipment?->customer_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'logistics_operator'], true);
    }

    public function update(User $user, TrackingEvent $trackingEvent): bool
    {
        return in_array($user->role, ['admin', 'logistics_operator'], true);
    }

    public function delete(User $user, TrackingEvent $trackingEvent): bool
    {
        return $user->role === 'admin';
    }
}
