<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('orders.view');
    }

    public function view(User $user, Order $order): bool
    {
        if (! $user->hasPermissionTo('orders.view')) {
            return false;
        }

        return $user->hasRole('super-admin') || $user->tenant_id === $order->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('orders.create');
    }

    public function update(User $user, Order $order): bool
    {
        if (! $user->hasPermissionTo('orders.edit')) {
            return false;
        }

        return $user->hasRole('super-admin') || $user->tenant_id === $order->tenant_id;
    }

    public function delete(User $user, Order $order): bool
    {
        if (! $user->hasPermissionTo('orders.delete')) {
            return false;
        }

        return $user->hasRole('super-admin') || $user->tenant_id === $order->tenant_id;
    }

    public function assignShipper(User $user, Order $order): bool
    {
        if (! $user->hasPermissionTo('orders.assign_shipper')) {
            return false;
        }

        return $user->hasRole('super-admin') || $user->tenant_id === $order->tenant_id;
    }
}

