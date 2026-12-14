<?php

namespace App\Services\Seo;

use App\Models\SeoUrl;
use Illuminate\Support\Facades\Http;

class PageAuditor
{
    /**
     * Sync the URL registry from the sitemap source of truth, then audit
     * every registered URL. Returns the number of URLs checked.
     */
    public function auditAll(): int
    {
        $entries = collect((new SitemapBuilder)->entries());

        foreach ($entries as $entry) {
            SeoUrl::updateOrCreate(
                ['url' => $entry['loc']],
                ['path' => $entry['path'], 'label' => $entry['label'], 'source' => $entry['source']],
            );
        }

        SeoUrl::whereNotIn('url', $entries->pluck('loc'))->delete();

        foreach (SeoUrl::all() as $seoUrl) {
            $result = $this->audit($seoUrl->path);
            $seoUrl->update([
                'http_status' => $result['http_status'],
                'title' => $result['title'],
                'meta_description' => $result['meta_description'],
                'canonical_url' => $result['canonical_url'],
                'noindex' => $result['noindex'],
                'jsonld_count' => $result['jsonld_count'],
                'h1_count' => $result['h1_count'],
                'issues' => $result['issues'],
                'fetched_url' => $result['fetched_url'],
                'fetch_error' => $result['fetch_error'],
                'checked_at' => now(),
            ]);
        }

        return SeoUrl::count();
    }

    /**
     * Audit a single public path. Returns a result array describing
     * HTTP status, on-page SEO metadata and any issues found.
     *
     * The canonical URL is fetched first; when the canonical host is not
     * reachable (e.g. domain not yet live in a dev environment), the
     * request falls back to the current APP_URL host and the result is
     * flagged accordingly — never silently claimed as production data.
     */
    public function audit(string $path): array
    {
        $canonical = CanonicalUrl::for($path);
        $result = [
            'url' => $canonical,
            'fetched_url' => null,
            'via_fallback_host' => false,
            'http_status' => null,
            'fetch_error' => null,
            'title' => null,
            'meta_description' => null,
            'canonical_url' => null,
            'noindex' => false,
            'jsonld_count' => 0,
            'h1_count' => 0,
            'issues' => [],
        ];

        $body = null;
        foreach (array_unique([$canonical, $this->fallbackUrl($path)]) as $target) {
            if (! $target) {
                continue;
            }
            try {
                $response = Http::timeout(10)->accept('text/html')->get($target);
                $result['fetched_url'] = $target;
                $result['via_fallback_host'] = $target !== $canonical;
                $result['http_status'] = $response->status();
                if ($response->successful()) {
                    $body = $response->body();
                }
                break;
            } catch (\Throwable $e) {
                $result['fetch_error'] = $e->getMessage();
            }
        }

        if ($result['http_status'] === null) {
            $result['issues'][] = 'URL unreachable — no response from canonical or fallback host';
            if (! $result['fetch_error']) {
                $result['fetch_error'] = 'unreachable';
            }

            return $result;
        }

        if ($result['http_status'] !== 200) {
            $result['issues'][] = "HTTP {$result['http_status']} response — indexable pages must return 200";

            return $result;
        }

        if ($body !== null) {
            $parsed = $this->parseHtml($body);
            $result = array_merge($result, $parsed);
            $result['issues'] = $this->issuesFor($result);
        }

        return $result;
    }

    /**
     * Extract SEO-relevant elements from an HTML document.
     */
    public function parseHtml(string $html): array
    {
        $out = [
            'title' => null,
            'meta_description' => null,
            'canonical_url' => null,
            'noindex' => false,
            'jsonld_count' => 0,
            'h1_count' => 0,
        ];

        $dom = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML($html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $xpath = new \DOMXPath($dom);

        $title = $xpath->query('//head/title')->item(0);
        $out['title'] = $title ? trim($title->textContent) : null;

        foreach ($xpath->query('//head/meta') as $meta) {
            $name = strtolower($meta->getAttribute('name'));
            if ($name === 'description') {
                $out['meta_description'] = trim($meta->getAttribute('content')) ?: null;
            }
            if ($name === 'robots' && str_contains(strtolower($meta->getAttribute('content')), 'noindex')) {
                $out['noindex'] = true;
            }
        }

        $canonical = $xpath->query('//head/link[@rel="canonical"]')->item(0);
        $out['canonical_url'] = $canonical ? trim($canonical->getAttribute('href')) : null;

        $out['jsonld_count'] = $xpath->query('//script[@type="application/ld+json"]')->length;
        $out['h1_count'] = $xpath->query('//h1')->length;

        return $out;
    }

    /**
     * Evaluate audit issues from parsed page data.
     */
    protected function issuesFor(array $result): array
    {
        $issues = [];

        if (blank($result['title'])) {
            $issues[] = 'Missing <title> tag';
        } elseif (mb_strlen($result['title']) > 60) {
            $issues[] = 'Title exceeds 60 characters ('.mb_strlen($result['title']).')';
        }

        if (blank($result['meta_description'])) {
            $issues[] = 'Missing meta description';
        } elseif (mb_strlen($result['meta_description']) > 160) {
            $issues[] = 'Meta description exceeds 160 characters ('.mb_strlen($result['meta_description']).')';
        }

        if ($result['noindex']) {
            $issues[] = 'Page contains a noindex directive';
        }

        if (blank($result['canonical_url'])) {
            $issues[] = 'Missing canonical link';
        } elseif (! $result['via_fallback_host']
            && rtrim($result['canonical_url'], '/') !== rtrim($result['url'], '/')) {
            $issues[] = 'Canonical link points to '.$result['canonical_url'].' instead of '.$result['url'];
        } elseif ($result['via_fallback_host']
            && rtrim($result['canonical_url'], '/') !== rtrim($result['url'], '/')) {
            // Audited on a non-canonical host: the rendered canonical must still
            // point at the canonical domain rather than the current host.
            $issues[] = 'Canonical link renders as '.$result['canonical_url'].' — expected '.$result['url'];
        }

        if ($result['jsonld_count'] === 0) {
            $issues[] = 'No JSON-LD structured data found';
        }

        if ($result['h1_count'] === 0) {
            $issues[] = 'No H1 heading found';
        } elseif ($result['h1_count'] > 1) {
            $issues[] = 'Multiple H1 headings ('.$result['h1_count'].')';
        }

        return $issues;
    }

    /**
     * Same path on the APP_URL host — used when the canonical domain is
     * not yet resolving (pre-launch dev/staging verification).
     */
    protected function fallbackUrl(string $path): ?string
    {
        $base = rtrim((string) config('app.url'), '/');
        $path = '/'.ltrim($path, '/');
        $url = $base.($path === '/' ? '/' : $path);

        return $url === CanonicalUrl::for($path) ? null : $url;
    }
}
