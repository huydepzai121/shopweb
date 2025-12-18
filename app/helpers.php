<?php

use App\Models\Tenant;

if (! function_exists('current_tenant')) {
    /**
     * Get the current tenant from the app container
     */
    function current_tenant(): ?Tenant
    {
        if (app()->bound('current_tenant')) {
            return app('current_tenant');
        }

        // Fallback: try to get from authenticated user
        if (auth()->check() && auth()->user()->tenant_id) {
            return Tenant::find(auth()->user()->tenant_id);
        }

        return null;
    }
}

if (! function_exists('current_tenant_id')) {
    /**
     * Get the current tenant ID
     */
    function current_tenant_id(): ?string
    {
        $tenant = current_tenant();

        return $tenant?->id;
    }
}

if (! function_exists('is_super_admin')) {
    /**
     * Check if current user is super admin
     */
    function is_super_admin(): bool
    {
        return auth()->check() && auth()->user()->hasRole('super-admin');
    }
}

