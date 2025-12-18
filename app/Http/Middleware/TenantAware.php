<?php

namespace App\Http\Middleware;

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

        return $next($request);
    }
}

