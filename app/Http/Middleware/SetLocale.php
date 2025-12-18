<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     * Set application locale based on: user preference > session > default (vi)
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->determineLocale($request);

        // Validate locale is supported
        $supportedLocales = config('app.supported_locales', ['vi', 'en']);
        if (!in_array($locale, $supportedLocales)) {
            $locale = config('app.locale', 'vi');
        }

        App::setLocale($locale);

        // Set Carbon locale for date formatting
        \Carbon\Carbon::setLocale($locale);

        return $next($request);
    }

    /**
     * Determine the locale to use
     */
    protected function determineLocale(Request $request): string
    {
        // Priority 1: Query parameter (for switching)
        if ($request->has('lang')) {
            $locale = $request->get('lang');
            Session::put('locale', $locale);

            // Update user preference if authenticated
            if (auth()->check()) {
                auth()->user()->update(['locale' => $locale]);
            }

            return $locale;
        }

        // Priority 2: Authenticated user preference
        if (auth()->check() && auth()->user()->locale) {
            return auth()->user()->locale;
        }

        // Priority 3: Session
        if (Session::has('locale')) {
            return Session::get('locale');
        }

        // Priority 4: Browser preference (Accept-Language header)
        $browserLocale = $request->getPreferredLanguage(config('app.supported_locales', ['vi', 'en']));
        if ($browserLocale) {
            return substr($browserLocale, 0, 2); // Get first 2 chars (vi, en)
        }

        // Default: Vietnamese
        return config('app.locale', 'vi');
    }
}

