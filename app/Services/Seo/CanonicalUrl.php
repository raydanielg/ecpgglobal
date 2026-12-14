<?php

namespace App\Services\Seo;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class CanonicalUrl
{
    /**
     * The single authorised canonical host (without scheme), e.g. www.ecpgglobal.com.
     * Null until an administrator configures it.
     */
    public static function host(): ?string
    {
        $host = trim((string) SiteSetting::value('seo.canonical_domain', ''));

        return $host === '' ? null : strtolower($host);
    }

    public static function scheme(): string
    {
        return SiteSetting::value('seo.canonical_scheme', 'https') === 'http' ? 'http' : 'https';
    }

    public static function isConfigured(): bool
    {
        return static::host() !== null;
    }

    /**
     * Whether management has confirmed the configured domain as the
     * authorised production domain.
     */
    public static function isConfirmed(): bool
    {
        return static::isConfigured()
            && SiteSetting::value('seo.domain_confirmed', '0') === '1';
    }

    /**
     * Whether non-canonical host/scheme requests should be redirected.
     */
    public static function enforcementEnabled(): bool
    {
        return static::isConfirmed()
            && SiteSetting::value('seo.enforce_canonical', '0') === '1';
    }

    /**
     * Canonical origin (scheme://host). Falls back to APP_URL when no
     * canonical domain has been configured yet.
     */
    public static function base(): string
    {
        if ($host = static::host()) {
            return static::scheme().'://'.$host;
        }

        return rtrim((string) config('app.url'), '/');
    }

    /**
     * Build the canonical absolute URL for a site-relative path.
     */
    public static function for(string $path): string
    {
        $path = '/'.ltrim($path, '/');

        return static::base().($path === '/' ? '/' : $path);
    }

    /**
     * Canonical URL for the current request path (query stripped).
     */
    public static function current(Request $request): string
    {
        return static::for($request->path() === '/' ? '/' : '/'.$request->path());
    }

    /**
     * Whether the incoming request is already on the canonical scheme+host.
     */
    public static function isCanonicalRequest(Request $request): bool
    {
        if (! static::isConfigured()) {
            return true;
        }

        return strtolower($request->getHost()) === static::host()
            && ($request->secure() ? 'https' : 'http') === static::scheme();
    }

    /**
     * Hosts that must never be redirected — local/dev environments.
     */
    public static function isLocalHost(string $host): bool
    {
        return in_array($host, ['localhost', '127.0.0.1', '::1'], true)
            || str_ends_with($host, '.test')
            || str_ends_with($host, '.local')
            || str_ends_with($host, '.localhost');
    }
}
