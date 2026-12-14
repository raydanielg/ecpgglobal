<?php

namespace App\Services\Seo;

use App\Models\LaunchChecklistItem;
use App\Models\SeoUrl;
use Illuminate\Support\Collection;

/**
 * Production launch checklist. Every item either auto-verifies against
 * real system state or requires an explicit administrator attestation
 * (recorded with user + timestamp). Nothing is marked done for free.
 */
class LaunchChecklist
{
    /**
     * key => [category, label, hint, auto, required]
     */
    private const DEFINITIONS = [
        'domain.configured' => ['Domain & Deployment', 'Canonical domain configured', 'A single authorised production domain is set.', true, true],
        'domain.confirmed' => ['Domain & Deployment', 'Domain approved by management', 'Management has confirmed the authorised production domain.', false, true],
        'domain.dns' => ['Domain & Deployment', 'DNS resolves for the domain', 'A/AAAA (or CNAME for www) records exist.', true, true],
        'domain.https' => ['Domain & Deployment', 'HTTPS / SSL certificate valid', 'TLS certificate retrievable, valid and not expired.', true, true],
        'domain.enforcement' => ['Domain & Deployment', 'Canonical redirect enforcement on', 'Non-canonical host/scheme requests 301 to the canonical domain.', true, true],
        'site.accessible' => ['Site Health', 'Website accessible (HTTP 200)', 'Homepage responds 200 via the public URL.', true, true],
        'site.nav-links' => ['Site Health', 'All public links healthy', 'Latest SEO audit reports no broken or failing public URLs.', true, true],
        'site.forms' => ['Site Health', 'Contact & partnership forms tested', 'Submit a test through each public form and confirm delivery.', false, true],
        'site.mobile' => ['Site Health', 'Mobile responsiveness verified', 'Check layouts on real mobile/tablet widths.', false, true],
        'email.deliverable' => ['Site Health', 'Corporate email delivery configured', 'Production mailer configured (not the log mailer).', true, true],
        'seo.sitemap' => ['Technical SEO', 'XML sitemap generated', '/sitemap.xml renders with all indexable public URLs.', true, true],
        'seo.robots' => ['Technical SEO', 'robots.txt valid', 'Allows public crawling, blocks admin/auth, references the sitemap.', true, true],
        'seo.canonical-meta' => ['Technical SEO', 'Canonical metadata correct', 'Rendered pages carry canonical links on the canonical domain.', true, true],
        'seo.structured-data' => ['Technical SEO', 'Structured data present & valid', 'JSON-LD (Organization, WebSite, WebPage) renders and parses.', true, true],
        'gsc.verified' => ['Search Console', 'Search Console property verified', 'Property ownership verified for the configured property.', true, true],
        'gsc.sitemap-submitted' => ['Search Console', 'Sitemap submitted to Google', 'sitemap.xml appears in the property\'s submitted sitemaps.', true, true],
        'gsc.inspection-tested' => ['Search Console', 'URL inspection tested', 'At least one URL inspected via the URL Inspection API.', true, false],
        'ops.analytics' => ['Operations', 'Analytics verified', 'Production analytics are configured and receiving data.', false, false],
        'ops.security-backups' => ['Operations', 'Security & backups verified', 'Backups, monitoring and security posture confirmed.', false, true],
    ];

    /**
     * Ensure every defined item has a DB row (preserving status).
     */
    public function sync(): void
    {
        foreach (self::DEFINITIONS as $key => [$category, $label, $hint, $auto, $required]) {
            LaunchChecklistItem::firstOrCreate(['key' => $key], [
                'category' => $category,
                'label' => $label,
                'hint' => $hint,
                'auto' => $auto,
                'required' => $required,
                'status' => LaunchChecklistItem::STATUS_PENDING,
            ]);
        }
    }

    public function items(): Collection
    {
        $this->sync();

        return LaunchChecklistItem::orderBy('id')->get()->groupBy('category');
    }

    /**
     * Re-run all automatic checks and persist the outcome.
     */
    public function runAutoChecks(): void
    {
        $this->sync();

        foreach (self::DEFINITIONS as $key => [$category, $label, $hint, $auto]) {
            if (! $auto) {
                continue;
            }

            $result = $this->evaluate($key);

            LaunchChecklistItem::where('key', $key)->update([
                'status' => $result['passed'] ? LaunchChecklistItem::STATUS_PASSED : LaunchChecklistItem::STATUS_FAILED,
                'detail' => $result['detail'],
                'checked_at' => now(),
            ]);
        }
    }

    /**
     * Evaluate one automatic check. Manual items are never auto-evaluated.
     */
    public function evaluate(string $key): array
    {
        return match ($key) {
            'domain.configured' => $this->check(CanonicalUrl::isConfigured(), 'Domain: '.(CanonicalUrl::host() ?? 'not set')),
            'domain.dns' => $this->checkDns(),
            'domain.https' => $this->checkSsl(),
            'domain.enforcement' => $this->check(CanonicalUrl::enforcementEnabled(), CanonicalUrl::enforcementEnabled() ? 'Canonical redirects enabled' : 'Enable after the domain is confirmed'),
            'site.accessible' => $this->checkAccessible(),
            'site.nav-links' => $this->checkNavLinks(),
            'email.deliverable' => $this->check(config('mail.default') !== 'log' && config('mail.mailers.'.config('mail.default')), 'Mailer: '.config('mail.default')),
            'seo.sitemap' => $this->checkSitemap(),
            'seo.robots' => $this->checkRobots(),
            'seo.canonical-meta' => $this->checkCanonicalMeta(),
            'seo.structured-data' => $this->checkStructuredData(),
            'gsc.verified' => $this->checkGscVerified(),
            'gsc.sitemap-submitted' => $this->checkSitemapSubmitted(),
            'gsc.inspection-tested' => $this->check(SeoUrl::whereNotNull('inspection')->exists(), SeoUrl::whereNotNull('inspection')->exists() ? 'URL Inspection API data recorded' : 'No URL has been inspected yet'),
            default => ['passed' => false, 'detail' => 'Unknown check'],
        };
    }

    /**
     * Record an administrator attestation for an item.
     */
    public function confirm(string $key, int $userId): bool
    {
        return (bool) LaunchChecklistItem::where('key', $key)->update([
            'confirmed_by' => $userId,
            'confirmed_at' => now(),
        ]);
    }

    public function unconfirm(string $key): bool
    {
        return (bool) LaunchChecklistItem::where('key', $key)->update([
            'confirmed_by' => null,
            'confirmed_at' => null,
        ]);
    }

    /**
     * Launch readiness summary for the dashboard.
     */
    public function summary(): array
    {
        $this->sync();

        $items = LaunchChecklistItem::all();
        $required = $items->where('required', true);
        $done = $items->filter->isDone();
        $blockers = $required->reject->isDone();

        return [
            'total' => $items->count(),
            'done' => $done->count(),
            'required' => $required->count(),
            'required_done' => $required->filter->isDone()->count(),
            'blockers' => $blockers->values(),
            'ready' => $blockers->isEmpty(),
        ];
    }

    private function check(bool $passed, string $detail): array
    {
        return ['passed' => $passed, 'detail' => $detail];
    }

    private function checkDns(): array
    {
        $host = CanonicalUrl::host();
        if (! $host) {
            return ['passed' => false, 'detail' => 'Canonical domain not configured'];
        }

        $dns = (new DnsCheck)->check($host);
        if (! $dns['resolves']) {
            return ['passed' => false, 'detail' => "No A/AAAA/CNAME records found for {$host}"];
        }

        $records = implode(', ', array_merge($dns['a'], $dns['aaaa'], $dns['cname']));

        return ['passed' => true, 'detail' => "Resolves: {$records}"];
    }

    private function checkSsl(): array
    {
        $host = CanonicalUrl::host();
        if (! $host) {
            return ['passed' => false, 'detail' => 'Canonical domain not configured'];
        }
        if (! (new DnsCheck)->check($host)['resolves']) {
            return ['passed' => false, 'detail' => 'Domain does not resolve yet — SSL cannot be verified'];
        }

        $ssl = (new SslMonitor)->check($host);

        return ['passed' => $ssl['ok'], 'detail' => $ssl['detail'] ?? 'SSL check failed'];
    }

    private function checkAccessible(): array
    {
        $audit = (new PageAuditor)->audit('/');

        return ['passed' => $audit['http_status'] === 200, 'detail' => $audit['http_status'] ? 'HTTP '.$audit['http_status'] : ($audit['fetch_error'] ?? 'Unreachable')];
    }

    private function checkNavLinks(): array
    {
        $audited = SeoUrl::whereNotNull('checked_at')->count();
        if ($audited === 0) {
            return ['passed' => false, 'detail' => 'No SEO audit has been run yet'];
        }

        $unhealthy = SeoUrl::whereNotNull('checked_at')->get()->reject->isHealthy();

        return [
            'passed' => $unhealthy->isEmpty(),
            'detail' => $unhealthy->isEmpty()
                ? "{$audited} public URLs audited — all healthy"
                : $unhealthy->count()." of {$audited} audited URLs have issues",
        ];
    }

    private function checkSitemap(): array
    {
        try {
            $count = (new SitemapBuilder)->count();
        } catch (\Throwable $e) {
            return ['passed' => false, 'detail' => $e->getMessage()];
        }

        return ['passed' => $count > 0, 'detail' => "{$count} URLs in /sitemap.xml"];
    }

    private function checkRobots(): array
    {
        $path = public_path('robots.txt');
        if (! is_file($path)) {
            return ['passed' => false, 'detail' => 'public/robots.txt missing'];
        }

        $contents = (string) file_get_contents($path);
        $hasSitemap = str_contains($contents, 'Sitemap:');
        $blocksAdmin = str_contains($contents, 'Disallow: /dashboard');

        return [
            'passed' => $hasSitemap && $blocksAdmin,
            'detail' => $hasSitemap && $blocksAdmin
                ? 'robots.txt references the sitemap and excludes the admin area'
                : 'robots.txt is missing the sitemap reference or admin exclusions',
        ];
    }

    private function checkCanonicalMeta(): array
    {
        $audited = SeoUrl::whereNotNull('checked_at')->count();
        if ($audited === 0) {
            return ['passed' => false, 'detail' => 'Run an SEO audit first'];
        }

        $bad = SeoUrl::whereNotNull('checked_at')->whereNull('canonical_url')->count();
        $mismatch = SeoUrl::whereNotNull('checked_at')->get()
            ->filter(fn ($u) => collect($u->issues ?? [])->contains(fn ($i) => str_contains($i, 'Canonical link')))
            ->count();

        return [
            'passed' => $bad === 0 && $mismatch === 0,
            'detail' => $bad + $mismatch === 0
                ? 'All audited pages declare the canonical URL'
                : ($bad + $mismatch).' audited pages have canonical tag problems',
        ];
    }

    private function checkStructuredData(): array
    {
        $home = SeoUrl::where('path', '/')->whereNotNull('checked_at')->first();
        if (! $home) {
            return ['passed' => false, 'detail' => 'Run an SEO audit first'];
        }

        return [
            'passed' => $home->jsonld_count > 0,
            'detail' => $home->jsonld_count > 0
                ? "{$home->jsonld_count} JSON-LD blocks on the homepage"
                : 'No JSON-LD found on the homepage',
        ];
    }

    private function checkGscVerified(): array
    {
        $gsc = new GoogleSearchConsole;
        if (! $gsc->isConfigured()) {
            return ['passed' => false, 'detail' => 'No service account uploaded'];
        }
        if (! $gsc->propertyUrl()) {
            return ['passed' => false, 'detail' => 'No Search Console property URL set'];
        }

        $status = $gsc->siteStatus();

        return $status['ok']
            ? ['passed' => true, 'detail' => 'Verified — permission: '.($status['permission_level'] ?? 'granted')]
            : ['passed' => false, 'detail' => $status['error'] ?? 'Not verified'];
    }

    private function checkSitemapSubmitted(): array
    {
        $gsc = new GoogleSearchConsole;
        if (! $gsc->isConfigured() || ! $gsc->propertyUrl()) {
            return ['passed' => false, 'detail' => 'Search Console not connected'];
        }

        $sitemaps = $gsc->listSitemaps();
        if (! $sitemaps['ok']) {
            return ['passed' => false, 'detail' => $sitemaps['error'] ?? 'Could not list sitemaps'];
        }

        $target = CanonicalUrl::for('/sitemap.xml');
        $found = collect($sitemaps['sitemaps'])->contains(fn ($s) => rtrim($s['path'] ?? '', '/') === rtrim($target, '/'));

        return [
            'passed' => $found,
            'detail' => $found ? 'sitemap.xml is submitted in Search Console' : 'sitemap.xml not yet submitted',
        ];
    }
}
