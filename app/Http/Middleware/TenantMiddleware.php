<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $this->resolveTenant($request);

        if ($tenant) {
            // Store current tenant in app container for global access
            App::instance('current_tenant', $tenant);
        }

        return $next($request);
    }

    protected function resolveTenant(Request $request): ?Tenant
    {
        // 1. Try from authenticated user
        if (auth()->check() && auth()->user()->tenant_id) {
            return Tenant::find(auth()->user()->tenant_id);
        }

        // 2. Try from X-Tenant-ID header (for API requests)
        if ($tenantId = $request->header('X-Tenant-ID')) {
            return Tenant::where('id', $tenantId)->where('is_active', true)->first();
        }

        // 3. Try from domain
        $host = $request->getHost();
        $tenant = Tenant::where('domain', $host)->where('is_active', true)->first();
        if ($tenant) {
            return $tenant;
        }

        // 4. Try from subdomain
        $parts = explode('.', $host);
        if (count($parts) >= 2) {
            $subdomain = $parts[0];
            $tenant = Tenant::where('slug', $subdomain)->where('is_active', true)->first();
            if ($tenant) {
                return $tenant;
            }
        }

        return null;
    }
}

