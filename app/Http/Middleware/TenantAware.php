<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantAware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();

        // Super admin can access all tenants
        if ($user->hasRole('super-admin')) {
            return $next($request);
        }

        // User must have a tenant
        if (! $user->tenant_id) {
            abort(403, __('messages.unauthorized'));
        }

        // Verify tenant exists and is active
        $tenant = app()->bound('current_tenant') ? app('current_tenant') : null;
        if (! $tenant) {
            $tenant = Tenant::where('id', $user->tenant_id)->where('is_active', true)->first();
        }

        if (! $tenant || ! $tenant->is_active) {
            abort(403, __('messages.tenant_inactive'));
        }

        return $next($request);
    }
}

