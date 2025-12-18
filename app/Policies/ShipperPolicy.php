<?php

namespace App\Policies;

use App\Models\Shipper;
use App\Models\User;

class ShipperPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('shippers.view');
    }

    public function view(User $user, Shipper $shipper): bool
    {
        if (! $user->hasPermissionTo('shippers.view')) {
            return false;
        }

        // Tenant isolation
        return $user->hasRole('super-admin') || $user->tenant_id === $shipper->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('shippers.create');
    }

    public function update(User $user, Shipper $shipper): bool
    {
        if (! $user->hasPermissionTo('shippers.edit')) {
            return false;
        }

        return $user->hasRole('super-admin') || $user->tenant_id === $shipper->tenant_id;
    }

    public function delete(User $user, Shipper $shipper): bool
    {
        if (! $user->hasPermissionTo('shippers.delete')) {
            return false;
        }

        return $user->hasRole('super-admin') || $user->tenant_id === $shipper->tenant_id;
    }
}

