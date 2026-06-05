<?php

namespace App\Http\Middleware;

use Closure;

class TrackLandingUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $currentUrl = $request->fullUrl();

        if (str_contains($currentUrl, 'utm_') || str_contains($currentUrl, 'fbclid=') || str_contains($currentUrl, 'ttclid=')) {
            session([
                'landing_url' => $currentUrl
            ]);
        }

        return $next($request);
    }
}
