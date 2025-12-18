<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('users.view');
    }

    public function view(User $user, User $model): bool
    {
        if (! $user->hasPermissionTo('users.view')) {
            return false;
        }

        // Super admin can view all users
        if ($user->hasRole('super-admin')) {
            return true;
        }

        // Users can view themselves
        if ($user->id === $model->id) {
            return true;
        }

        // Same tenant
        return $user->tenant_id === $model->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('users.create');
    }

    public function update(User $user, User $model): bool
    {
        // Users can update themselves
        if ($user->id === $model->id) {
            return true;
        }

        if (! $user->hasPermissionTo('users.edit')) {
            return false;
        }

        if ($user->hasRole('super-admin')) {
            return true;
        }

        return $user->tenant_id === $model->tenant_id;
    }

    public function delete(User $user, User $model): bool
    {
        // Cannot delete yourself
        if ($user->id === $model->id) {
            return false;
        }

        if (! $user->hasPermissionTo('users.delete')) {
            return false;
        }

        if ($user->hasRole('super-admin')) {
            return true;
        }

        return $user->tenant_id === $model->tenant_id;
    }
}

