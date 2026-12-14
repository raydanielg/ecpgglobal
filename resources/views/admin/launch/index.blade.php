<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Website Launch & Google Indexing Center') }}
                </h2>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Deployment status, domain verification, sitemap, Search Console and launch readiness.
                </p>
            </div>
            <form method="POST" action="{{ route('dashboard.launch.checks') }}">
                @csrf
                <button type="submit" class="inline-flex items-center rounded-md bg-ecpg-navy px-4 py-2 text-sm font-semibold text-white hover:bg-ecpg-navy-dark">
                    Re-run launch checks
                </button>
            </form>
        </div>
    </x-slot>

    @php
        $section = 'bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6';
        $heading = 'text-base font-semibold text-gray-900 dark:text-gray-100 border-b border-gray-100 dark:border-gray-700 pb-3 mb-5';
        $label = 'block text-sm font-medium text-gray-700 dark:text-gray-300';
        $input = 'mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 text-sm shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange';
        $btn = 'inline-flex items-center rounded-md border border-gray-300 dark:border-gray-600 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700';
        $btnPrimary = 'inline-flex items-center rounded-md bg-ecpg-navy px-4 py-2 text-sm font-semibold text-white hover:bg-ecpg-navy-dark';
        $badge = fn ($ok, $trueText, $falseText) => $ok
            ? '<span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">'.$trueText.'</span>'
            : '<span class="inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2.5 py-0.5 text-xs font-medium text-gray-600 dark:text-gray-300">'.$falseText.'</span>';
        $gscData = $gsc['data'];
        $analytics = $gscData['analytics'] ?? null;
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif
            @if (session('warning'))
                <div class="rounded-md bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ session('warning') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-md bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            {{-- Status banner --}}
            <div class="{{ $summary['ready'] ? 'border-green-300 bg-green-50' : 'border-amber-300 bg-amber-50' }} rounded-lg border-l-4 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-semibold {{ $summary['ready'] ? 'text-green-800' : 'text-amber-800' }}">
                            {{ $summary['ready'] ? 'Launch ready — all required checks satisfied.' : 'Not ready for launch — '.$summary['blockers']->count().' required item(s) outstanding.' }}
                        </p>
                        <p class="mt-1 text-sm {{ $summary['ready'] ? 'text-green-700' : 'text-amber-700' }}">
                            {{ $summary['required_done'] }}/{{ $summary['required'] }} required checks verified · {{ $summary['done'] }}/{{ $summary['total'] }} total.
                        </p>
                    </div>
                    <form method="POST" action="{{ route('dashboard.launch.notify') }}">
                        @csrf
                        <button type="submit" class="{{ $btn }}">Notify SEO admins</button>
                    </form>
                </div>
                @if (! $summary['ready'])
                    <ul class="mt-3 list-inside list-disc space-y-0.5 text-xs text-amber-800">
                        @foreach ($summary['blockers'] as $blocker)
                            <li><span class="font-medium">{{ $blocker->label }}</span>@if ($blocker->detail) — {{ $blocker->detail }}@endif</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Status cards --}}
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="{{ $section }}">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Canonical domain</p>
                    <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $domain['host'] ?? 'Not configured' }}</p>
                    <p class="mt-1">{!! $badge($domain['confirmed'], 'Confirmed', 'Awaiting approval') !!}</p>
                </div>
                <div class="{{ $section }}">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">SSL / HTTPS</p>
                    @php $ssl = $infra['ssl'] ?? null; @endphp
                    <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $ssl ? ($ssl['status'] === 'valid' ? 'Valid' : ucfirst($ssl['status'])) : 'Not checked' }}</p>
                    <p class="mt-1">{!! $badge($ssl['ok'] ?? false, 'Verified', $ssl ? 'Attention' : 'Unverified') !!}</p>
                </div>
                <div class="{{ $section }}">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Search Console</p>
                    <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $gsc['configured'] ? 'Connected' : 'Not connected' }}</p>
                    <p class="mt-1">{!! $badge(($gscData['site']['ok'] ?? false), 'Verified', 'Unverified') !!}</p>
                </div>
                <div class="{{ $section }}">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Sitemap</p>
                    <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $sitemap['count'] }} URLs</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        @if ($sitemap['generated_at']) Generated {{ \Illuminate\Support\Carbon::parse($sitemap['generated_at'])->diffForHumans() }} @else Not generated yet @endif
                    </p>
                </div>
            </div>

            {{-- MODULE 01 — Domain & deployment --}}
            <div class="{{ $section }}">
                <div class="flex items-start justify-between">
                    <h3 class="{{ $heading }} w-full">01 · Domain &amp; Deployment Management</h3>
                    <form method="POST" action="{{ route('dashboard.launch.infra') }}">
                        @csrf
                        <button type="submit" class="{{ $btn }}">Check DNS &amp; SSL</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('dashboard.launch.domain') }}" class="grid gap-5 sm:grid-cols-2">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="canonical_domain" class="{{ $label }}">Canonical domain (single official domain)</label>
                        <input id="canonical_domain" name="canonical_domain" type="text" value="{{ old('canonical_domain', $domain['host']) }}" placeholder="www.ecpgglobal.com" class="{{ $input }}">
                        <p class="mt-1 text-xs text-gray-500">One canonical domain only — all other host variants redirect to it.</p>
                    </div>
                    <div>
                        <label for="canonical_scheme" class="{{ $label }}">Scheme</label>
                        <select id="canonical_scheme" name="canonical_scheme" class="{{ $input }}">
                            <option value="https" @selected(old('canonical_scheme', $domain['scheme']) === 'https')>https (recommended)</option>
                            <option value="http" @selected(old('canonical_scheme', $domain['scheme']) === 'http')>http</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2 space-y-3">
                        <label class="flex items-start gap-3">
                            <input type="checkbox" name="domain_confirmed" value="1" @checked(old('domain_confirmed', $domain['confirmed'])) class="mt-0.5 rounded border-gray-300 text-ecpg-orange focus:ring-ecpg-orange">
                            <span class="text-sm text-gray-700 dark:text-gray-300">
                                <span class="font-medium">Domain authorised by management</span> — confirm this is the official production domain.
                                @if ($domain['confirmed'])
                                    <span class="block text-xs text-gray-500">Confirmed by {{ \App\Models\SiteSetting::value('seo.domain_confirmed_by') }} at {{ \App\Models\SiteSetting::value('seo.domain_confirmed_at') }}</span>
                                @endif
                            </span>
                        </label>
                        <label class="flex items-start gap-3">
                            <input type="checkbox" name="enforce_canonical" value="1" @checked(old('enforce_canonical', $domain['enforced'])) class="mt-0.5 rounded border-gray-300 text-ecpg-orange focus:ring-ecpg-orange">
                            <span class="text-sm text-gray-700 dark:text-gray-300">
                                <span class="font-medium">Enforce canonical domain</span> — 301-redirect non-canonical hosts and http to the canonical domain. Requires authorisation; local/dev hosts are never redirected.
                            </span>
                        </label>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="{{ $btnPrimary }}">Save domain settings</button>
                    </div>
                </form>

                @if ($infra)
                    <div class="mt-6 rounded-md border border-gray-200 dark:border-gray-700 p-4 text-sm">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Infrastructure check — {{ \Illuminate\Support\Carbon::parse($infra['checked_at'])->diffForHumans() }}</p>
                        <div class="mt-3 grid gap-4 sm:grid-cols-3">
                            <div>
                                <p class="font-medium text-gray-800 dark:text-gray-200">DNS — {{ $infra['dns']['host'] }}</p>
                                @if ($infra['dns']['resolves'])
                                    <p class="mt-1 text-xs text-gray-500">A: {{ implode(', ', $infra['dns']['a']) ?: '—' }}</p>
                                    <p class="mt-0.5 text-xs text-gray-500">AAAA: {{ implode(', ', $infra['dns']['aaaa']) ?: '—' }} · CNAME: {{ implode(', ', $infra['dns']['cname']) ?: '—' }}</p>
                                    <p class="mt-0.5 text-xs text-gray-500">MX: {{ implode(', ', $infra['dns']['mx']) ?: 'none' }}</p>
                                    @if ($infra['dns']['google_verification_found'])
                                        <p class="mt-1 text-xs text-green-700">google-site-verification TXT record found.</p>
                                    @endif
                                @else
                                    <p class="mt-1 text-xs text-amber-700">Does not resolve yet — configure DNS at your registrar, then re-check.</p>
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-gray-800 dark:text-gray-200">www variant</p>
                                @if ($infra['dns_www']['resolves'])
                                    <p class="mt-1 text-xs text-gray-500">{{ implode(', ', array_merge($infra['dns_www']['a'], $infra['dns_www']['aaaa'], $infra['dns_www']['cname'])) }}</p>
                                @else
                                    <p class="mt-1 text-xs text-amber-700">{{ $infra['dns_www']['host'] }} does not resolve.</p>
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-gray-800 dark:text-gray-200">SSL certificate</p>
                                <p class="mt-1 text-xs {{ ($infra['ssl']['ok'] ?? false) ? 'text-green-700' : 'text-amber-700' }}">{{ $infra['ssl']['detail'] ?? 'Not checked' }}</p>
                                @if ($infra['ssl']['issuer'] ?? null)
                                    <p class="mt-0.5 text-xs text-gray-500">Issuer: {{ $infra['ssl']['issuer'] }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Run “Check DNS &amp; SSL” to inspect domain records and the TLS certificate.</p>
                @endif

                {{-- DNS configuration checklist --}}
                <div class="mt-4 rounded-md bg-gray-50 dark:bg-gray-900 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">DNS configuration checklist</p>
                    <ul class="mt-2 space-y-1 text-xs text-gray-600 dark:text-gray-300">
                        <li>• Point the canonical host ({{ $domain['host'] ?? '—' }}) at the production server (A/AAAA or CNAME).</li>
                        <li>• Add the alternate host variant and let this app 301 it to the canonical domain.</li>
                        <li>• Add the <code>google-site-verification=&lt;token&gt;</code> TXT record if using DNS verification.</li>
                        <li>• Keep MX records configured for corporate email delivery.</li>
                        <li>• Do not enable enforcement until DNS propagates and HTTPS serves correctly.</li>
                    </ul>
                </div>
            </div>

            {{-- MODULE 02 — Google Search Console --}}
            <div class="{{ $section }}">
                <div class="flex items-start justify-between">
                    <h3 class="{{ $heading }} w-full">02 · Google Search Console</h3>
                    <form method="POST" action="{{ route('dashboard.launch.gsc.refresh') }}">
                        @csrf
                        <button type="submit" class="{{ $btn }}">Refresh data</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('dashboard.launch.verification') }}" class="grid gap-5 sm:grid-cols-2">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="property_url" class="{{ $label }}">Search Console property URL</label>
                        <input id="property_url" name="property_url" type="text" value="{{ old('property_url', $gsc['property_url']) }}" placeholder="sc-domain:ecpgglobal.com or https://www.ecpgglobal.com/" class="{{ $input }}">
                        <p class="mt-1 text-xs text-gray-500">Use <code>sc-domain:</code> for a domain property, or the full URL for a URL-prefix property.</p>
                    </div>
                    <div>
                        <label for="gsc_verification_token" class="{{ $label }}">Google verification token (HTML meta method)</label>
                        <input id="gsc_verification_token" name="gsc_verification_token" type="text" value="{{ old('gsc_verification_token', $gsc['verification_token']) }}" placeholder="token from Search Console → HTML tag method" class="{{ $input }}">
                        <p class="mt-1 text-xs text-gray-500">Rendered as a <code>google-site-verification</code> meta tag on every page.</p>
                    </div>
                    <div>
                        <label for="bing_verification_token" class="{{ $label }}">Bing verification token (msvalidate.01)</label>
                        <input id="bing_verification_token" name="bing_verification_token" type="text" value="{{ old('bing_verification_token', $gsc['bing_token']) }}" class="{{ $input }}">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="{{ $btnPrimary }}">Save verification settings</button>
                    </div>
                </form>

                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    <div class="rounded-md border border-gray-200 dark:border-gray-700 p-4">
                        <p class="font-medium text-gray-800 dark:text-gray-200">API access (service account)</p>
                        @if ($gsc['configured'])
                            <p class="mt-1 break-all text-xs text-green-700">Stored: {{ $gsc['client_email'] }}</p>
                            <p class="mt-1 text-xs text-gray-500">Add this email as a user/owner of the property in Search Console, then refresh.</p>
                            <form method="POST" action="{{ route('dashboard.launch.service-account.delete') }}" class="mt-3" onsubmit="return confirm('Remove the stored service account credentials?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="{{ $btn }}">Remove credentials</button>
                            </form>
                        @else
                            <p class="mt-1 text-xs text-gray-500">Upload a Google Cloud service-account JSON key that has been granted access to the property. Stored outside the web root.</p>
                            <form method="POST" action="{{ route('dashboard.launch.service-account') }}" enctype="multipart/form-data" class="mt-3 flex items-center gap-3">
                                @csrf
                                <input type="file" name="service_account" accept=".json,application/json" required class="block w-full text-xs text-gray-500 file:mr-3 file:rounded-md file:border-0 file:bg-ecpg-navy file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                                <button type="submit" class="{{ $btn }}">Upload</button>
                            </form>
                        @endif
                    </div>
                    <div class="rounded-md border border-gray-200 dark:border-gray-700 p-4">
                        <p class="font-medium text-gray-800 dark:text-gray-200">Verification status</p>
                        @if ($gscData)
                            @if ($gscData['site']['ok'] ?? false)
                                <p class="mt-1 text-xs text-green-700">Verified — permission level: {{ $gscData['site']['permission_level'] }}</p>
                                <p class="mt-0.5 text-xs text-gray-500">Property: {{ $gscData['site']['site_url'] }}</p>
                            @else
                                <p class="mt-1 text-xs text-amber-700">Not verified via API — {{ $gscData['site']['error'] ?? 'no response' }}</p>
                            @endif
                            <p class="mt-2 text-xs text-gray-400">Refreshed {{ \Illuminate\Support\Carbon::parse($gscData['refreshed_at'])->diffForHumans() }}</p>
                        @else
                            <p class="mt-1 text-xs text-gray-500">No data yet — upload credentials and press “Refresh data”.</p>
                        @endif
                        <p class="mt-2 text-xs text-gray-500">Alternative methods: HTML meta token (above) or a DNS <code>google-site-verification</code> TXT record. This panel never reports verified without an API or recorded confirmation.</p>
                    </div>
                </div>

                @if ($gscData && ! empty($gscData['sitemaps']['sitemaps']))
                    <div class="mt-4 rounded-md border border-gray-200 dark:border-gray-700 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Sitemaps on record (Google)</p>
                        <ul class="mt-2 space-y-1 text-xs text-gray-600 dark:text-gray-300">
                            @foreach ($gscData['sitemaps']['sitemaps'] as $sm)
                                <li>{{ $sm['path'] }} — submitted {{ $sm['last_submitted'] ?? '—' }}, downloaded {{ $sm['last_downloaded'] ?? '—' }}, errors {{ $sm['errors'] }}, warnings {{ $sm['warnings'] }}</li>
                            @endforeach
                        </ul>
                    </div>
                @elseif ($gscData && ($gscData['sitemaps']['ok'] ?? false))
                    <p class="mt-3 text-xs text-gray-500">No sitemaps on record at Google yet.</p>
                @endif
            </div>

            {{-- MODULE 03 — Sitemap --}}
            <div class="{{ $section }}">
                <h3 class="{{ $heading }}">03 · Automatic XML Sitemap</h3>
                <div class="flex flex-wrap items-center gap-4 text-sm">
                    <a href="{{ route('sitemap') }}" target="_blank" class="font-medium text-ecpg-orange hover:underline">{{ $sitemap['url'] }}</a>
                    <span class="text-xs text-gray-500">{{ $sitemap['count'] }} URLs — static pages, published policies and published articles only (admin, auth and noindex pages excluded).</span>
                </div>
                <p class="mt-2 text-xs text-gray-500">The sitemap regenerates automatically whenever pages, policies or articles are published or changed — <code>lastmod</code> reflects real content updates. It is referenced from <code>robots.txt</code>.</p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <form method="POST" action="{{ route('dashboard.launch.robots') }}">
                        @csrf
                        <button type="submit" class="{{ $btn }}">Regenerate robots.txt</button>
                    </form>
                    <form method="POST" action="{{ route('dashboard.launch.gsc.submit-sitemap') }}">
                        @csrf
                        <button type="submit" class="{{ $btn }}">Submit sitemap to Google</button>
                    </form>
                    <form method="POST" action="{{ route('dashboard.launch.indexnow') }}">
                        @csrf
                        <button type="submit" class="{{ $btn }}">Submit all URLs to IndexNow (Bing)</button>
                    </form>
                </div>
                <p class="mt-3 text-xs text-gray-500">IndexNow key file: <code>{{ $indexnow['key_location'] }}</code></p>
            </div>

            {{-- MODULE 04 + 06 — URL audit & indexing status --}}
            <div class="{{ $section }}">
                <div class="flex items-start justify-between">
                    <h3 class="{{ $heading }} w-full">04/06 · Published URLs, Audit &amp; Indexing Status</h3>
                    <form method="POST" action="{{ route('dashboard.launch.audit') }}">
                        @csrf
                        <button type="submit" class="{{ $btnPrimary }}">Run SEO audit</button>
                    </form>
                </div>
                <p class="mb-4 text-xs text-gray-500">
                    Each public URL is validated for HTTP 200, crawlability, noindex leaks, canonical correctness and structured data.
                    <span class="font-medium">Local audit data</span> is computed by this site; the
                    <span class="font-medium">GSC verdict column</span> is live Google URL Inspection data.
                    @if ($auditStale) <span class="ml-1 font-medium text-amber-700">Audit is stale or has never run.</span> @endif
                </p>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-xs">
                        <thead>
                            <tr class="text-left text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                <th class="py-2 pr-4">Path</th>
                                <th class="py-2 pr-4">Type</th>
                                <th class="py-2 pr-4">HTTP</th>
                                <th class="py-2 pr-4">Title / Description</th>
                                <th class="py-2 pr-4">Canonical</th>
                                <th class="py-2 pr-4">Issues</th>
                                <th class="py-2 pr-4">GSC index verdict</th>
                                <th class="py-2 pr-4">IndexNow</th>
                                <th class="py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse ($seoUrls as $u)
                                <tr>
                                    <td class="py-2 pr-4 font-medium text-gray-800 dark:text-gray-200">
                                        {{ $u->path }}
                                        <span class="block max-w-[16rem] truncate text-[10px] font-normal text-gray-400">{{ $u->label }}</span>
                                    </td>
                                    <td class="py-2 pr-4 text-gray-500">{{ $u->source }}</td>
                                    <td class="py-2 pr-4">
                                        @if ($u->http_status === 200)
                                            <span class="text-green-700">200</span>
                                        @elseif ($u->http_status)
                                            <span class="text-red-600">{{ $u->http_status }}</span>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                        @if ($u->via_fallback_host ?? false)
                                            <span class="block text-[10px] text-amber-600">via dev host</span>
                                        @endif
                                    </td>
                                    <td class="py-2 pr-4">
                                        <span title="{{ $u->title }}">{{ $u->title ? \Illuminate\Support\Str::limit($u->title, 30) : '—' }}</span>
                                    </td>
                                    <td class="py-2 pr-4">
                                        @if ($u->noindex)
                                            <span class="text-red-600">noindex!</span>
                                        @elseif ($u->canonical_url)
                                            <span class="text-green-700">✓</span>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="py-2 pr-4">
                                        @if ($u->issues)
                                            <ul class="space-y-0.5 text-red-600">@foreach ($u->issues as $i)<li>• {{ $i }}</li>@endforeach</ul>
                                        @elseif ($u->checked_at)
                                            <span class="text-green-700">none</span>
                                        @else
                                            <span class="text-gray-400">not audited</span>
                                        @endif
                                    </td>
                                    <td class="py-2 pr-4">
                                        @if ($v = $u->indexVerdict())
                                            <span class="{{ $v === 'PASS' ? 'text-green-700' : 'text-amber-700' }}">{{ $v }}</span>
                                            <span class="block text-[10px] text-gray-400">{{ $u->inspected_at->diffForHumans() }}</span>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="py-2 pr-4">
                                        @if ($u->indexnow_submitted_at)
                                            <span class="text-green-700">sent</span>
                                            <span class="block text-[10px] text-gray-400">{{ $u->indexnow_submitted_at->diffForHumans() }}</span>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="py-2">
                                        <div class="flex gap-2">
                                            <form method="POST" action="{{ route('dashboard.launch.inspect') }}">
                                                @csrf
                                                <input type="hidden" name="url" value="{{ $u->url }}">
                                                <button type="submit" class="{{ $btn }}" title="Run URL Inspection via Google API">Inspect</button>
                                            </form>
                                            <form method="POST" action="{{ route('dashboard.launch.indexnow') }}">
                                                @csrf
                                                <input type="hidden" name="path" value="{{ $u->path }}">
                                                <button type="submit" class="{{ $btn }}" title="Submit to IndexNow">IndexNow</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="py-6 text-center text-gray-400">Run an SEO audit to populate the URL registry.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- MODULE 05 + 08 — Structured data & brand --}}
            <div class="{{ $section }}">
                <h3 class="{{ $heading }}">05/08 · Structured Data &amp; Brand Presentation</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">JSON-LD structured data is rendered on every public page via the site layout:</p>
                <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-gray-600 dark:text-gray-300">
                    <li><code>Organization</code> — ECPG GLOBAL, alternate names, logo, verified social profiles, Xerin parent relationship</li>
                    <li><code>WebSite</code> + <code>WebPage</code> — per-page identity and descriptions</li>
                    <li><code>Article</code> — published insight posts</li>
                    <li><code>BreadcrumbList</code> — page hierarchy on inner pages</li>
                </ul>
                <p class="mt-3 text-xs text-gray-500">Values come from approved site settings (footer content, social links, corporate relationship) — nothing is fabricated. Validate output with the SEO audit (checks JSON-LD presence) or Google's Rich Results Test externally.</p>
            </div>

            {{-- MODULE 06 — Search performance --}}
            <div class="{{ $section }}">
                <div class="flex items-start justify-between">
                    <h3 class="{{ $heading }} w-full">06 · Search Performance Monitoring</h3>
                    <span class="rounded-full bg-gray-100 dark:bg-gray-700 px-2.5 py-0.5 text-xs font-medium text-gray-600 dark:text-gray-300">
                        {{ $analytics && ($analytics['ok'] ?? false) ? 'Live Google Search Console data' : 'No live data — connect Search Console' }}
                    </span>
                </div>

                @if ($analytics && ($analytics['ok'] ?? false))
                    <div class="grid gap-4 sm:grid-cols-4">
                        <div class="rounded-md bg-gray-50 dark:bg-gray-900 p-4">
                            <p class="text-xs text-gray-500">Clicks ({{ $analytics['range'][0] }} → {{ $analytics['range'][1] }})</p>
                            <p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ number_format($analytics['clicks']) }}</p>
                        </div>
                        <div class="rounded-md bg-gray-50 dark:bg-gray-900 p-4">
                            <p class="text-xs text-gray-500">Impressions</p>
                            <p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ number_format($analytics['impressions']) }}</p>
                        </div>
                        <div class="rounded-md bg-gray-50 dark:bg-gray-900 p-4">
                            <p class="text-xs text-gray-500">CTR</p>
                            <p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ number_format($analytics['ctr'] * 100, 1) }}%</p>
                        </div>
                        <div class="rounded-md bg-gray-50 dark:bg-gray-900 p-4">
                            <p class="text-xs text-gray-500">Avg. position</p>
                            <p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['position'] !== null ? number_format($analytics['position'], 1) : '—' }}</p>
                        </div>
                    </div>
                    @if ($analytics['queries'])
                        <div class="mt-5">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Top queries</p>
                            <table class="mt-2 min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-xs">
                                <thead><tr class="text-left text-gray-500 uppercase"><th class="py-1 pr-4">Query</th><th class="py-1 pr-4">Clicks</th><th class="py-1 pr-4">Impressions</th><th class="py-1">Position</th></tr></thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                    @foreach ($analytics['queries'] as $q)
                                        <tr><td class="py-1 pr-4">{{ $q['query'] }}</td><td class="py-1 pr-4">{{ $q['clicks'] }}</td><td class="py-1 pr-4">{{ $q['impressions'] }}</td><td class="py-1">{{ $q['position'] !== null ? number_format($q['position'], 1) : '—' }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="mt-4 text-xs text-gray-500">No query data in this window yet — a new site has no search history. This is normal pre-indexing.</p>
                    @endif
                @else
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Search impressions, clicks, average position and top queries appear here once the Search Console API is connected and the site starts receiving organic search traffic.
                        @if ($analytics && !($analytics['ok'] ?? false))<span class="block mt-1 text-amber-700">{{ $analytics['error'] ?? '' }}</span>@endif
                    </p>
                @endif

                <p class="mt-4 text-xs text-gray-400">
                    Local audit statistics (audit pass rate, URL health, sitemap coverage) are shown in the URL table above and are computed by this site — clearly separate from live Google data.
                </p>
            </div>

            {{-- MODULE 09/10 — Launch checklist --}}
            <div class="{{ $section }}">
                <h3 class="{{ $heading }}">09/10 · Production Launch Checklist</h3>
                <p class="mb-5 text-xs text-gray-500">
                    Automatic items are verified against live system state — they only pass when the check genuinely succeeds.
                    Manual items record which administrator confirmed them and when.
                </p>
                <div class="space-y-6">
                    @foreach ($checklist as $category => $items)
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $category }}</p>
                            <ul class="mt-2 divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach ($items as $item)
                                    <li class="flex items-start justify-between gap-4 py-3">
                                        <div>
                                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                                                {{ $item->label }}
                                                @if (! $item->required)<span class="ml-1 text-xs text-gray-400">(optional)</span>@endif
                                            </p>
                                            @if ($item->hint)<p class="text-xs text-gray-500">{{ $item->hint }}</p>@endif
                                            @if ($item->detail)<p class="mt-0.5 text-xs text-gray-400">{{ $item->detail }}</p>@endif
                                            @if ($item->confirmedByAdmin())
                                                <p class="mt-0.5 text-xs text-green-700">Confirmed {{ $item->confirmed_at->diffForHumans() }} by {{ $item->confirmed_by ? \App\Models\User::find($item->confirmed_by)?->email : 'admin' }}</p>
                                            @elseif ($item->checked_at)
                                                <p class="mt-0.5 text-xs text-gray-400">Checked {{ $item->checked_at->diffForHumans() }}</p>
                                            @endif
                                        </div>
                                        <div class="flex shrink-0 items-center gap-2">
                                            @if ($item->isDone())
                                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                                    {{ $item->confirmedByAdmin() ? 'Confirmed' : 'Passed' }}
                                                </span>
                                            @elseif ($item->status === 'failed')
                                                <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-700">Failed</span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2.5 py-0.5 text-xs font-medium text-gray-600 dark:text-gray-300">Pending</span>
                                            @endif
                                            @if ($item->confirmedByAdmin())
                                                <form method="POST" action="{{ route('dashboard.launch.checks.unconfirm', $item) }}">
                                                    @csrf
                                                    <button type="submit" class="{{ $btn }}">Withdraw</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('dashboard.launch.checks.confirm', $item) }}">
                                                    @csrf
                                                    <button type="submit" class="{{ $btn }}" title="Administrator attestation">Confirm</button>
                                                </form>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
