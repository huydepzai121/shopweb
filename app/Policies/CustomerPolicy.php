<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('customers.view');
    }

    public function view(User $user, Customer $customer): bool
    {
        if (! $user->hasPermissionTo('customers.view')) {
            return false;
        }

        return $user->hasRole('super-admin') || $user->tenant_id === $customer->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('customers.create');
    }

    public function update(User $user, Customer $customer): bool
    {
        if (! $user->hasPermissionTo('customers.edit')) {
            return false;
        }

        return $user->hasRole('super-admin') || $user->tenant_id === $customer->tenant_id;
    }

    public function delete(User $user, Customer $customer): bool
    {
        if (! $user->hasPermissionTo('customers.delete')) {
            return false;
        }

        return $user->hasRole('super-admin') || $user->tenant_id === $customer->tenant_id;
    }
}

