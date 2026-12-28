<?php

namespace App\Services\Seo;

use App\Models\Policy;
use App\Models\Post;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class SitemapBuilder
{
    public const CACHE_KEY = 'seo.sitemap.xml';

    /**
     * Static public pages: path => [label, changefreq, priority].
     * Excludes newsletter unsubscribe flows, admin, auth and any
     * utility endpoints — only indexable public content belongs here.
     */
    private const STATIC_PAGES = [
        '/' => ['Home', 'weekly', '1.0'],
        '/about' => ['About Us', 'monthly', '0.8'],
        '/business' => ['Our Business', 'monthly', '0.8'],
        '/solutions' => ['Industries We Serve', 'monthly', '0.8'],
        '/infrastructure' => ['Infrastructure', 'monthly', '0.8'],
        '/network' => ['Global Network', 'monthly', '0.8'],
        '/partnerships' => ['Partnerships', 'monthly', '0.8'],
        '/partnerships/cargo-agents' => ['Individual Cargo Agents', 'monthly', '0.7'],
        '/portal' => ['Access Service Portal', 'monthly', '0.9'],
        '/insights' => ['Insights & Updates', 'weekly', '0.6'],
        '/contact' => ['Contact', 'yearly', '0.6'],
        '/legal' => ['Legal & Policies', 'yearly', '0.3'],
    ];

    /**
     * All indexable public entries — static pages, published policies
     * and published articles — as canonical URLs.
     *
     * @return array<int, array{loc: string, label: string, path: string, source: string, lastmod: ?string, changefreq: string, priority: string}>
     */
    public function entries(): array
    {
        $entries = [];

        foreach (self::STATIC_PAGES as $path => [$label, $freq, $priority]) {
            $entries[] = [
                'loc' => CanonicalUrl::for($path),
                'path' => $path,
                'label' => $label,
                'source' => 'page',
                'lastmod' => null,
                'changefreq' => $freq,
                'priority' => $priority,
            ];
        }

        try {
            foreach (Policy::published()->orderBy('slug')->get(['slug', 'title', 'updated_at']) as $policy) {
                $entries[] = [
                    'loc' => CanonicalUrl::for(parse_url($policy->url(), PHP_URL_PATH) ?: '/'),
                    'path' => parse_url($policy->url(), PHP_URL_PATH) ?: '/',
                    'label' => $policy->title,
                    'source' => 'policy',
                    'lastmod' => $policy->updated_at?->toAtomString(),
                    'changefreq' => 'yearly',
                    'priority' => '0.2',
                ];
            }

            foreach (Post::published()->latest('published_at')->get(['slug', 'title', 'published_at', 'updated_at']) as $post) {
                $entries[] = [
                    'loc' => CanonicalUrl::for('/insights/'.$post->slug),
                    'path' => '/insights/'.$post->slug,
                    'label' => $post->title,
                    'source' => 'article',
                    'lastmod' => ($post->updated_at ?? $post->published_at)?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.5',
                ];
            }
        } catch (\Throwable) {
            // Content tables not migrated yet — serve static pages only.
        }

        return $entries;
    }

    public function count(): int
    {
        return count($this->entries());
    }

    /**
     * Render the urlset XML document.
     */
    public function xml(): string
    {
        $doc = new \DOMDocument('1.0', 'UTF-8');
        $doc->formatOutput = true;

        $urlset = $doc->createElement('urlset');
        $urlset->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $doc->appendChild($urlset);

        foreach ($this->entries() as $entry) {
            $url = $doc->createElement('url');
            $url->appendChild($doc->createElement('loc', htmlspecialchars($entry['loc'], ENT_XML1)));
            if ($entry['lastmod']) {
                $url->appendChild($doc->createElement('lastmod', Carbon::parse($entry['lastmod'])->toAtomString()));
            }
            $url->appendChild($doc->createElement('changefreq', $entry['changefreq']));
            $url->appendChild($doc->createElement('priority', $entry['priority']));
            $urlset->appendChild($url);
        }

        return $doc->saveXML();
    }

    /**
     * Cached XML document — invalidated whenever content changes.
     */
    public function cachedXml(): string
    {
        $payload = Cache::rememberForever(self::CACHE_KEY, fn () => [
            'xml' => $this->xml(),
            'generated_at' => now()->toAtomString(),
        ]);

        return is_array($payload) ? $payload['xml'] : $payload;
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function generatedAt(): ?string
    {
        $payload = Cache::get(self::CACHE_KEY);

        return is_array($payload) ? ($payload['generated_at'] ?? null) : null;
    }
}
