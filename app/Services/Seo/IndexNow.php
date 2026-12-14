<?php

namespace App\Services\Seo;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class IndexNow
{
    /**
     * IndexNow is the open, standards-compliant URL submission protocol
     * supported by Bing and other participating search engines.
     */
    private const ENDPOINT = 'https://api.indexnow.org/indexnow';

    /**
     * The stored IndexNow key, generating one on first use.
     */
    public function key(): string
    {
        $key = SiteSetting::value('seo.indexnow_key');

        if (! $key || ! preg_match('/^[0-9a-f]{32}$/', $key)) {
            $key = Str::lower(Str::random(32));
            $key = preg_replace('/[^a-z0-9]/', '', $key);
            $key = substr(str_pad($key, 32, '0'), 0, 32);
            SiteSetting::put('seo.indexnow_key', $key);
        }

        return $key;
    }

    /**
     * URL where search engines retrieve the verification key file
     * (the filename must equal the key, per the IndexNow spec).
     */
    public function keyLocation(): string
    {
        return CanonicalUrl::base().'/'.$this->key().'.txt';
    }

    /**
     * Whether the incoming path is the IndexNow key file request.
     */
    public function matchesKeyFile(string $keyFile): bool
    {
        return hash_equals($this->key(), strtolower($keyFile));
    }

    /**
     * Submit one or more canonical URLs to IndexNow.
     * Returns the real HTTP outcome.
     */
    public function submit(array $urls): array
    {
        $host = CanonicalUrl::host();
        if (! $host) {
            return ['ok' => false, 'error' => 'Canonical domain is not configured yet.'];
        }

        $urls = array_values(array_unique(array_filter($urls)));
        if ($urls === []) {
            return ['ok' => false, 'error' => 'No URLs supplied.'];
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders(['Content-Type' => 'application/json; charset=utf-8'])
                ->withBody(json_encode([
                    'host' => $host,
                    'key' => $this->key(),
                    'keyLocation' => $this->keyLocation(),
                    'urlList' => $urls,
                ]), 'application/json')
                ->post(self::ENDPOINT);

            return [
                'ok' => $response->successful(),
                'status' => $response->status(),
                'submitted' => count($urls),
                'body' => Str::limit($response->body(), 500),
            ];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}
