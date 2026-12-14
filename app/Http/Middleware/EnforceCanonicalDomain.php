<?php

namespace App\Http\Middleware;

use App\Services\Seo\CanonicalUrl;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Redirects any request arriving on a non-canonical scheme or host
 * (http→https, non-www↔www as configured) to the single canonical
 * domain. Only activates once the domain has been configured AND
 * confirmed AND enforcement explicitly enabled — safe in dev, where
 * local hosts are always ignored.
 */
class EnforceCanonicalDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! CanonicalUrl::enforcementEnabled()
            || CanonicalUrl::isLocalHost($request->getHost())
            || CanonicalUrl::isCanonicalRequest($request)) {
            return $next($request);
        }

        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        return redirect()->to(
            CanonicalUrl::base().$request->getRequestUri(),
            301
        );
    }
}
