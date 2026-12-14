<?php

namespace App\Services\Seo;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Google Search Console integration via the official REST APIs
 * (webmasters/v3 + URL Inspection API) using a service account.
 *
 * Every method returns the real API outcome — configuration problems,
 * auth failures and API errors are surfaced, never hidden behind a
 * fake "connected" status.
 */
class GoogleSearchConsole
{
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    private const SCOPE = 'https://www.googleapis.com/auth/webmasters';

    private const API = 'https://www.googleapis.com/webmasters/v3';

    private const INSPECTION_API = 'https://searchconsole.googleapis.com/v1/urlInspection/index:inspect';

    public function credentialsPath(): string
    {
        return storage_path('app/private/gsc-service-account.json');
    }

    public function isConfigured(): bool
    {
        return $this->credentials() !== null;
    }

    /**
     * Parsed service account credentials, or null.
     */
    public function credentials(): ?array
    {
        $path = $this->credentialsPath();
        if (! is_file($path)) {
            return null;
        }

        $json = json_decode((string) file_get_contents($path), true);

        return is_array($json) && isset($json['client_email'], $json['private_key']) ? $json : null;
    }

    public function clientEmail(): ?string
    {
        return $this->credentials()['client_email'] ?? null;
    }

    public function propertyUrl(): ?string
    {
        $value = trim((string) SiteSetting::value('gsc.property_url', ''));

        return $value === '' ? null : $value;
    }

    /**
     * Store an uploaded service account JSON file.
     */
    public function storeCredentials(string $jsonContents): array
    {
        $decoded = json_decode($jsonContents, true);
        if (! is_array($decoded) || empty($decoded['client_email']) || empty($decoded['private_key'])) {
            return ['ok' => false, 'error' => 'File is not a valid Google service account JSON key.'];
        }

        $dir = dirname($this->credentialsPath());
        if (! is_dir($dir)) {
            mkdir($dir, 0700, true);
        }
        file_put_contents($this->credentialsPath(), $jsonContents);
        chmod($this->credentialsPath(), 0600);

        return ['ok' => true, 'client_email' => $decoded['client_email']];
    }

    public function deleteCredentials(): void
    {
        if (is_file($this->credentialsPath())) {
            unlink($this->credentialsPath());
        }
        Cache::forget('seo.gsc.token');
    }

    /**
     * OAuth2 access token for the service account (JWT bearer flow).
     */
    public function accessToken(): array
    {
        if ($token = Cache::get('seo.gsc.token')) {
            return ['ok' => true, 'token' => $token];
        }

        $creds = $this->credentials();
        if (! $creds) {
            return ['ok' => false, 'error' => 'No service account credentials uploaded.'];
        }

        $now = time();
        $header = $this->b64(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $claims = $this->b64(json_encode([
            'iss' => $creds['client_email'],
            'scope' => self::SCOPE,
            'aud' => self::TOKEN_URL,
            'iat' => $now,
            'exp' => $now + 3600,
        ]));

        $signature = '';
        if (! openssl_sign($header.'.'.$claims, $signature, $creds['private_key'], 'SHA256')) {
            return ['ok' => false, 'error' => 'Could not sign JWT with the service account private key.'];
        }

        try {
            $response = Http::asForm()->post(self::TOKEN_URL, [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $header.'.'.$claims.'.'.$this->b64($signature),
            ]);
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => 'Token request failed: '.$e->getMessage()];
        }

        if (! $response->successful()) {
            return [
                'ok' => false,
                'error' => 'Google rejected the token request: '.$response->json('error_description', $response->body()),
            ];
        }

        $token = $response->json('access_token');
        Cache::put('seo.gsc.token', $token, now()->addMinutes(50));

        return ['ok' => true, 'token' => $token];
    }

    /**
     * Whether the configured property is verified/accessible for the
     * service account (sites.get → permissionLevel).
     */
    public function siteStatus(): array
    {
        $site = $this->encodedSite();
        if (! $site) {
            return ['ok' => false, 'error' => 'No Search Console property URL configured.'];
        }

        $response = $this->request('GET', self::API.'/sites/'.$site);

        if (! $response['ok']) {
            return $response;
        }

        $data = $response['data'];

        return [
            'ok' => true,
            'permission_level' => $data['permissionLevel'] ?? null,
            'site_url' => $data['siteUrl'] ?? $this->propertyUrl(),
        ];
    }

    /**
     * Sitemaps Google has on record for this property.
     */
    public function listSitemaps(): array
    {
        $site = $this->encodedSite();
        if (! $site) {
            return ['ok' => false, 'error' => 'No Search Console property URL configured.'];
        }

        $response = $this->request('GET', self::API.'/sites/'.$site.'/sitemaps');
        if (! $response['ok']) {
            return $response;
        }

        return [
            'ok' => true,
            'sitemaps' => collect($response['data']['sitemap'] ?? [])->map(fn ($s) => [
                'path' => $s['path'] ?? null,
                'last_submitted' => $s['lastSubmitted'] ?? null,
                'last_downloaded' => $s['lastDownloaded'] ?? null,
                'is_pending' => $s['isPending'] ?? false,
                'warnings' => $s['warnings'] ?? 0,
                'errors' => $s['errors'] ?? 0,
                'contents' => $s['contents'] ?? [],
            ])->all(),
        ];
    }

    /**
     * Submit the site sitemap to Search Console (PUT sitemaps/{feed}).
     */
    public function submitSitemap(): array
    {
        $site = $this->encodedSite();
        if (! $site) {
            return ['ok' => false, 'error' => 'No Search Console property URL configured.'];
        }

        $feed = urlencode(CanonicalUrl::for('/sitemap.xml'));

        return $this->request('PUT', self::API.'/sites/'.$site.'/sitemaps/'.$feed, expectEmpty: true);
    }

    /**
     * Search analytics for a date window: totals plus top queries/pages.
     */
    public function searchAnalytics(int $days = 28): array
    {
        $site = $this->encodedSite();
        if (! $site) {
            return ['ok' => false, 'error' => 'No Search Console property URL configured.'];
        }

        $end = now()->subDays(3)->toDateString(); // GSC data lags ~2-3 days
        $start = now()->subDays(3 + $days)->toDateString();

        $totals = $this->request('POST', self::API.'/sites/'.$site.'/searchAnalytics/query', [
            'startDate' => $start,
            'endDate' => $end,
            'rowLimit' => 1,
        ]);
        if (! $totals['ok']) {
            return $totals;
        }

        $queries = $this->request('POST', self::API.'/sites/'.$site.'/searchAnalytics/query', [
            'startDate' => $start,
            'endDate' => $end,
            'dimensions' => ['query'],
            'rowLimit' => 10,
        ]);

        $pages = $this->request('POST', self::API.'/sites/'.$site.'/searchAnalytics/query', [
            'startDate' => $start,
            'endDate' => $end,
            'dimensions' => ['page'],
            'rowLimit' => 10,
        ]);

        $row = $totals['data']['rows'][0] ?? null;

        return [
            'ok' => true,
            'range' => [$start, $end],
            'clicks' => $row['clicks'] ?? 0,
            'impressions' => $row['impressions'] ?? 0,
            'ctr' => $row['ctr'] ?? 0,
            'position' => $row['position'] ?? null,
            'queries' => collect($queries['data']['rows'] ?? [])->map(fn ($r) => [
                'query' => $r['keys'][0] ?? '',
                'clicks' => $r['clicks'] ?? 0,
                'impressions' => $r['impressions'] ?? 0,
                'position' => $r['position'] ?? null,
            ])->all(),
            'pages' => collect($pages['data']['rows'] ?? [])->map(fn ($r) => [
                'page' => $r['keys'][0] ?? '',
                'clicks' => $r['clicks'] ?? 0,
                'impressions' => $r['impressions'] ?? 0,
                'position' => $r['position'] ?? null,
            ])->all(),
        ];
    }

    /**
     * URL Inspection API — real indexing/coverage status for a URL.
     */
    public function inspectUrl(string $url): array
    {
        $site = $this->propertyUrl();
        if (! $site) {
            return ['ok' => false, 'error' => 'No Search Console property URL configured.'];
        }

        $response = $this->request('POST', self::INSPECTION_API, [
            'inspectionUrl' => $url,
            'siteUrl' => $site,
            'languageCode' => 'en-US',
        ]);

        if (! $response['ok']) {
            return $response;
        }

        $result = $response['data']['inspectionResult'] ?? [];

        return [
            'ok' => true,
            'inspection' => $result,
            'index_verdict' => $result['indexStatusResult']['verdict'] ?? null,
            'indexing_state' => $result['indexStatusResult']['indexingState'] ?? null,
            'coverage_state' => $result['indexStatusResult']['coverageState'] ?? null,
            'robots_state' => $result['indexStatusResult']['robotsTxtState'] ?? null,
            'last_crawl' => $result['indexStatusResult']['lastCrawlTime'] ?? null,
            'canonical_google' => $result['indexStatusResult']['googleCanonical'] ?? null,
            'canonical_user' => $result['indexStatusResult']['userCanonical'] ?? null,
        ];
    }

    /**
     * Authenticated API request helper.
     */
    protected function request(string $method, string $url, array $payload = [], bool $expectEmpty = false): array
    {
        $auth = $this->accessToken();
        if (! $auth['ok']) {
            return ['ok' => false, 'error' => $auth['error']];
        }

        try {
            $request = Http::timeout(20)->withToken($auth['token'])->acceptJson();
            $response = match (strtoupper($method)) {
                'GET' => $request->get($url),
                'PUT' => $request->withBody('{}', 'application/json')->put($url),
                'POST' => $request->post($url, $payload),
                'DELETE' => $request->delete($url),
            };
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => 'API request failed: '.$e->getMessage()];
        }

        if (! $response->successful()) {
            return [
                'ok' => false,
                'status' => $response->status(),
                'error' => $response->json('error.message', 'Search Console API returned HTTP '.$response->status()),
            ];
        }

        return ['ok' => true, 'data' => $expectEmpty ? [] : ($response->json() ?? [])];
    }

    protected function encodedSite(): ?string
    {
        $site = $this->propertyUrl();

        return $site ? urlencode($site) : null;
    }

    protected function b64(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
