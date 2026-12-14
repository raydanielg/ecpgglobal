<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaunchChecklistItem;
use App\Models\SeoUrl;
use App\Models\SiteSetting;
use App\Models\User;
use App\Notifications\PageReadyForIndexing;
use App\Services\Seo\CanonicalUrl;
use App\Services\Seo\DnsCheck;
use App\Services\Seo\GoogleSearchConsole;
use App\Services\Seo\IndexNow;
use App\Services\Seo\LaunchChecklist;
use App\Services\Seo\PageAuditor;
use App\Services\Seo\SitemapBuilder;
use App\Services\Seo\SslMonitor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class LaunchCenterController extends Controller
{
    public function __construct(
        private readonly GoogleSearchConsole $gsc,
        private readonly LaunchChecklist $checklist,
        private readonly SitemapBuilder $sitemap,
        private readonly IndexNow $indexNow,
    ) {}

    public function index(): View
    {
        $infra = Cache::get('seo.infra');

        return view('admin.launch.index', [
            'domain' => [
                'host' => CanonicalUrl::host(),
                'scheme' => CanonicalUrl::scheme(),
                'confirmed' => CanonicalUrl::isConfirmed(),
                'enforced' => CanonicalUrl::enforcementEnabled(),
                'current_host' => request()->getHost(),
                'app_url' => config('app.url'),
            ],
            'infra' => $infra,
            'gsc' => [
                'configured' => $this->gsc->isConfigured(),
                'client_email' => $this->gsc->clientEmail(),
                'property_url' => $this->gsc->propertyUrl(),
                'verification_token' => SiteSetting::value('gsc.verification_token', ''),
                'bing_token' => SiteSetting::value('bing.verification_token', ''),
                'data' => Cache::get('seo.gsc.data'),
            ],
            'sitemap' => [
                'count' => $this->sitemap->count(),
                'generated_at' => $this->sitemap->generatedAt(),
                'url' => CanonicalUrl::for('/sitemap.xml'),
            ],
            'indexnow' => [
                'key' => $this->indexNow->key(),
                'key_location' => $this->indexNow->keyLocation(),
            ],
            'seoUrls' => SeoUrl::orderBy('path')->get(),
            'auditStale' => SeoUrl::whereNotNull('checked_at')->doesntExist()
                || SeoUrl::max('checked_at') === null
                || SeoUrl::max('checked_at') < now()->subDays(7),
            'checklist' => $this->checklist->items(),
            'summary' => $this->checklist->summary(),
        ]);
    }

    /**
     * Module 01 — canonical domain, scheme and enforcement settings.
     */
    public function updateDomain(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'canonical_domain' => ['required', 'string', 'max:253', 'regex:/^[a-z0-9]+([.-][a-z0-9]+)*\.[a-z]{2,}$/i'],
            'canonical_scheme' => ['required', 'in:https,http'],
            'enforce_canonical' => ['nullable', 'boolean'],
            'domain_confirmed' => ['nullable', 'boolean'],
        ]);

        $host = strtolower($data['canonical_domain']);
        SiteSetting::put('seo.canonical_domain', $host);
        SiteSetting::put('seo.canonical_scheme', $data['canonical_scheme']);
        SiteSetting::put('seo.domain_confirmed', ! empty($data['domain_confirmed']) ? '1' : '0');
        SiteSetting::put('seo.enforce_canonical', ! empty($data['enforce_canonical']) ? '1' : '0');

        if (! empty($data['domain_confirmed'])) {
            SiteSetting::put('seo.domain_confirmed_by', $request->user()->email);
            SiteSetting::put('seo.domain_confirmed_at', now()->toAtomString());
        } else {
            SiteSetting::put('seo.domain_confirmed_by', null);
            SiteSetting::put('seo.domain_confirmed_at', null);
        }

        SitemapBuilder::flushCache();
        Cache::forget('seo.infra');

        return back()->with('status', 'Domain settings saved. '.($data['enforce_canonical'] ?? false ? 'Canonical redirects are active.' : 'Canonical redirects remain off until enabled.'));
    }

    /**
     * Module 02 — Search Console property + verification tokens.
     */
    public function updateVerification(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'property_url' => ['nullable', 'string', 'max:255'],
            'gsc_verification_token' => ['nullable', 'string', 'max:255'],
            'bing_verification_token' => ['nullable', 'string', 'max:255'],
        ]);

        SiteSetting::put('gsc.property_url', trim((string) $data['property_url']));
        SiteSetting::put('gsc.verification_token', trim((string) $data['gsc_verification_token']));
        SiteSetting::put('bing.verification_token', trim((string) $data['bing_verification_token']));

        return back()->with('status', 'Verification settings saved.');
    }

    public function uploadServiceAccount(Request $request): RedirectResponse
    {
        $request->validate([
            'service_account' => ['required', 'file', 'mimetypes:application/json,text/plain', 'max:128'],
        ]);

        $result = $this->gsc->storeCredentials(file_get_contents($request->file('service_account')->getRealPath()));

        if (! $result['ok']) {
            return back()->withErrors(['service_account' => $result['error']]);
        }

        Cache::forget('seo.gsc.data');

        return back()->with('status', 'Service account stored for '.$result['client_email'].'. Grant it access to your Search Console property, then run Refresh.');
    }

    public function deleteServiceAccount(): RedirectResponse
    {
        $this->gsc->deleteCredentials();
        Cache::forget('seo.gsc.data');

        return back()->with('status', 'Service account credentials removed.');
    }

    /**
     * Pull live data from the Search Console APIs.
     */
    public function refreshGsc(): RedirectResponse
    {
        $data = [
            'refreshed_at' => now()->toAtomString(),
            'site' => $this->gsc->siteStatus(),
            'sitemaps' => $this->gsc->listSitemaps(),
            'analytics' => $this->gsc->searchAnalytics(28),
        ];

        Cache::put('seo.gsc.data', $data, now()->addDay());

        $ok = ($data['site']['ok'] ?? false) || ($data['analytics']['ok'] ?? false);

        return back()->with($ok ? 'status' : 'warning', $ok
            ? 'Search Console data refreshed.'
            : 'Search Console is not reachable: '.($data['site']['error'] ?? $data['analytics']['error'] ?? 'unknown error'));
    }

    public function submitSitemap(): RedirectResponse
    {
        SitemapBuilder::flushCache();
        $this->sitemap->cachedXml();

        $result = $this->gsc->submitSitemap();
        Cache::forget('seo.gsc.data');

        return $result['ok']
            ? back()->with('status', 'Sitemap submitted to Google Search Console.')
            : back()->with('warning', 'Sitemap submission failed: '.($result['error'] ?? 'unknown error'));
    }

    /**
     * Module 04 — URL Inspection via the official API.
     */
    public function inspectUrl(Request $request): RedirectResponse
    {
        $data = $request->validate(['url' => ['required', 'string', 'max:2048']]);
        $seoUrl = SeoUrl::where('url', $data['url'])->first()
            ?? SeoUrl::where('path', $data['url'])->first();

        $url = $seoUrl?->url ?? $data['url'];

        $result = $this->gsc->inspectUrl($url);

        if (! $result['ok']) {
            return back()->with('warning', 'URL inspection failed: '.($result['error'] ?? 'unknown error'));
        }

        if ($seoUrl) {
            $seoUrl->update([
                'inspection' => $result['inspection'],
                'inspected_at' => now(),
            ]);
        }

        return back()->with('status', 'Inspection complete — '.($result['index_verdict'] ?? $result['coverage_state'] ?? 'result recorded').' for '.$url);
    }

    /**
     * Module 04 — full audit: sync the URL registry, then validate
     * HTTP status + on-page metadata for every indexable URL.
     */
    public function runAudit(): RedirectResponse
    {
        $checked = (new PageAuditor)->auditAll();

        return back()->with('status', "Audit complete — {$checked} URLs checked.");
    }

    /**
     * Submit URLs to IndexNow (Bing + participating engines).
     */
    public function submitIndexNow(Request $request): RedirectResponse
    {
        $data = $request->validate(['path' => ['nullable', 'string', 'max:255']]);

        $urls = $data['path']
            ? [CanonicalUrl::for($data['path'])]
            : collect($this->sitemap->entries())->pluck('loc')->all();

        $result = $this->indexNow->submit($urls);

        if ($result['ok']) {
            SeoUrl::whereIn('url', $urls)->update(['indexnow_submitted_at' => now()]);

            return back()->with('status', "IndexNow accepted {$result['submitted']} URL(s) (HTTP {$result['status']}).");
        }

        return back()->with('warning', 'IndexNow submission failed: '.($result['error'] ?? 'HTTP '.$result['status'] ?? 'unknown'));
    }

    /**
     * Refresh DNS + SSL facts for the configured domain.
     */
    public function refreshInfra(): RedirectResponse
    {
        $host = CanonicalUrl::host();
        if (! $host) {
            return back()->with('warning', 'Configure the canonical domain first.');
        }

        $dns = (new DnsCheck)->check($host);
        $ssl = $dns['resolves'] && CanonicalUrl::scheme() === 'https'
            ? (new SslMonitor)->check($host)
            : ['ok' => false, 'status' => 'skipped', 'detail' => $dns['resolves'] ? 'Scheme is not HTTPS' : 'Domain does not resolve yet'];

        $wwwHost = str_starts_with($host, 'www.') ? substr($host, 4) : 'www.'.$host;
        $dnsWww = (new DnsCheck)->check($wwwHost);

        Cache::put('seo.infra', [
            'checked_at' => now()->toAtomString(),
            'dns' => $dns,
            'dns_www' => $dnsWww,
            'ssl' => $ssl,
        ], now()->addDay());

        return back()->with('status', 'DNS & SSL checks refreshed.');
    }

    public function runChecks(): RedirectResponse
    {
        $this->checklist->runAutoChecks();

        return back()->with('status', 'Automatic launch checks re-evaluated.');
    }

    public function confirmItem(LaunchChecklistItem $item): RedirectResponse
    {
        $this->checklist->confirm($item->key, request()->user()->id);

        return back()->with('status', "\"{$item->label}\" confirmed by you.");
    }

    public function unconfirmItem(LaunchChecklistItem $item): RedirectResponse
    {
        $this->checklist->unconfirm($item->key);

        return back()->with('status', "\"{$item->label}\" confirmation withdrawn.");
    }

    /**
     * Regenerate robots.txt so it always references the canonical sitemap.
     */
    public function writeRobots(): RedirectResponse
    {
        $contents = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /dashboard',
            'Disallow: /user/',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /forgot-password',
            'Disallow: /newsletter/unsubscribe',
            'Disallow: /policy/',
            '',
            'Sitemap: '.CanonicalUrl::for('/sitemap.xml'),
            '',
        ]);

        file_put_contents(public_path('robots.txt'), $contents);

        return back()->with('status', 'robots.txt regenerated for '.CanonicalUrl::base().'.');
    }

    /**
     * Notify SEO administrators that pages are ready for indexing.
     */
    public function notifyAdmins(): RedirectResponse
    {
        $admins = User::where('role', 'admin')->get();
        if ($admins->isEmpty()) {
            return back()->with('warning', 'No users with the admin role exist yet.');
        }

        Notification::send($admins, new PageReadyForIndexing);

        return back()->with('status', 'Notified '.$admins->count().' SEO administrator(s).');
    }

}
