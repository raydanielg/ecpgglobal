<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $cfg = config('security.headers', []);

        $response->headers->set('X-Content-Type-Options', $cfg['x_content_type_options'] ?? 'nosniff');
        $response->headers->set('Referrer-Policy', $cfg['referrer_policy'] ?? 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', $cfg['permissions_policy'] ?? '');
        $response->headers->set('X-Frame-Options', $cfg['frame_options'] ?? 'SAMEORIGIN');
        $response->headers->set('Cross-Origin-Opener-Policy', $cfg['cross_origin_opener_policy'] ?? 'same-origin');

        // HSTS is meaningful only on HTTPS connections.
        if ($request->secure() && config('security.hsts.enabled')) {
            $response->headers->set('Strict-Transport-Security', config('security.hsts.value'));
        }

        if ($policy = config('security.csp.policy')) {
            $header = config('security.csp.report_only')
                ? 'Content-Security-Policy-Report-Only'
                : 'Content-Security-Policy';
            $response->headers->set($header, $policy);
        }

        return $response;
    }
}
