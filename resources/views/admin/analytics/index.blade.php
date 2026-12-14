<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">Analytics &amp; Business Intelligence</h2>
                <p class="mt-0.5 text-xs text-gray-400">Website performance, visitor engagement, partnership pipeline and digital growth.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                {{-- Range selector --}}
                <div class="flex items-center overflow-hidden rounded-md border border-gray-200 bg-white">
                    @foreach (['today' => 'Today', 'yesterday' => 'Yday', '7d' => '7D', '30d' => '30D', '90d' => '90D'] as $r => $label)
                        <a href="{{ route('dashboard.analytics.index', ['range' => $r]) }}"
                            class="px-2.5 py-1.5 text-[11px] font-semibold {{ $range === $r ? 'bg-ecpg-navy text-white' : 'text-gray-500 hover:bg-gray-100' }}">{{ $label }}</a>
                    @endforeach
                    <div class="relative border-l border-gray-200" x-data="{ more: false }" @click.outside="more = false">
                        <button type="button" @click="more = ! more" class="flex items-center gap-1 px-2.5 py-1.5 text-[11px] font-semibold text-gray-500 hover:bg-gray-100">
                            {{ in_array($range, ['today','yesterday','7d','30d','90d']) ? 'More' : $rangeLabel }}
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div x-show="more" x-cloak class="absolute right-0 top-full z-40 mt-1 w-36 overflow-hidden rounded-md border border-gray-200 bg-white py-1 shadow-lg">
                            @foreach (['month' => 'This month', 'last_month' => 'Last month', 'quarter' => 'This quarter', 'year' => 'This year'] as $r => $label)
                                <a href="{{ route('dashboard.analytics.index', ['range' => $r]) }}" class="block px-3 py-1.5 text-xs text-gray-600 hover:bg-gray-50 {{ $range === $r ? 'font-semibold text-ecpg-navy' : '' }}">{{ $label }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <a href="{{ route('dashboard.analytics.index', ['range' => $range]) }}" class="inline-flex items-center gap-1.5 rounded-md border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-gray-600 hover:bg-gray-50">
                    <x-site.icon name="clock" class="h-3.5 w-3.5" /> Refresh
                </a>
                <div class="relative" x-data="{ exp: false }" @click.outside="exp = false">
                    <button type="button" @click="exp = ! exp" class="inline-flex items-center gap-1.5 rounded-md bg-ecpg-navy px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-ecpg-navy/90">
                        <x-site.icon name="download" class="h-3.5 w-3.5" /> Export report
                    </button>
                    <div x-show="exp" x-cloak class="absolute right-0 top-full z-40 mt-1 w-52 overflow-hidden rounded-md border border-gray-200 bg-white py-1 shadow-lg">
                        @foreach (['overview' => 'Executive Overview', 'enquiries' => 'Partnership Pipeline', 'pages' => 'Page Performance', 'sources' => 'Traffic Acquisition', 'security' => 'Security Activity'] as $rep => $label)
                            <a href="{{ route('dashboard.analytics.export', ['range' => $range, 'report' => $rep]) }}" class="block px-3 py-1.5 text-xs text-gray-600 hover:bg-gray-50">{{ $label }} <span class="text-gray-300">· CSV</span></a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    @php
        // ── Chart geometry ───────────────────────────────────────────
        $trafficMax = max(1, $traffic->max('views'));
        $visitorMax = max(1, $traffic->max('visitors'));
        $n = $traffic->count();

        $viewPoints = [];
        $visitorPoints = [];
        foreach ($traffic->values() as $i => $day) {
            $x = round($i / max(1, $n - 1) * 800, 1);
            $viewPoints[] = $x.','.round(190 - ($day['views'] / $trafficMax * 170), 1);
            $visitorPoints[] = $x.','.round(190 - ($day['visitors'] / $visitorMax * 170), 1);
        }
        $viewsPts = implode(' ', $viewPoints);
        $visitorsPts = implode(' ', $visitorPoints);
        $area = '0,210 '.$viewsPts.' 800,210';

        // ── Sources donut ────────────────────────────────────────────
        $srcColors = ['#FF7900', '#08234F', '#0ea5e9', '#10b981', '#eab308', '#6366f1', '#9ca3af'];
        $srcTotal = max(1, $sources->sum('visitors'));
        $srcSegments = $sources->take(7)->values()->map(fn ($s, $i) => [
            'color' => $srcColors[$i % count($srcColors)],
            'percent' => round($s['visitors'] / $srcTotal * 100, 2),
        ])->all();

        // ── Devices ──────────────────────────────────────────────────
        $devTotal = max(1, $devices->sum('visitors'));
        $devColors = ['desktop' => '#08234F', 'mobile' => '#FF7900', 'tablet' => '#0ea5e9'];

        // ── Pipeline ─────────────────────────────────────────────────
        $statusColors = ['new' => '#FF7900', 'under_review' => '#f59e0b', 'contacted' => '#0ea5e9', 'follow_up' => '#eab308', 'in_discussion' => '#6366f1', 'in_progress' => '#08234F', 'completed' => '#10b981', 'closed' => '#9ca3af', 'archived' => '#d1d5db'];
        $pipeTotal = max(1, $pipeline['by_status']->sum('n'));
        $pipeSegments = $pipeline['by_status']->map(fn ($s) => [
            'color' => $statusColors[$s['status']] ?? '#9ca3af',
            'percent' => round($s['n'] / $pipeTotal * 100, 2),
        ])->all();
        $funnelMax = max(1, $funnel[0]['n'] ?? 1);
        $countryMax = max(1, $pipeline['by_country']->max() ?: 1);
        $interestMax = max(1, $pipeline['by_interest']->max() ?: 1);

        // ── Health ───────────────────────────────────────────────────
        $healthColor = $health['availability'] === null ? 'gray' : ($health['availability'] >= 95 ? 'emerald' : ($health['availability'] >= 80 ? 'amber' : 'red'));
        $healthBg = ['emerald' => 'bg-emerald-50 text-emerald-600', 'amber' => 'bg-amber-50 text-amber-600', 'red' => 'bg-red-50 text-red-600', 'gray' => 'bg-gray-100 text-gray-400'][$healthColor];
        $healthLabel = $health['availability'] === null ? 'Not monitored' : ($health['availability'] >= 95 ? 'Healthy' : ($health['availability'] >= 80 ? 'Warning' : 'Critical'));
        $healthText = ['emerald' => 'text-emerald-600', 'amber' => 'text-amber-600', 'red' => 'text-red-600', 'gray' => 'text-gray-500'][$healthColor];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Status line --}}
            <p class="text-[11px] text-gray-400">
                {{ $rangeLabel }} · Times shown in {{ $tz }} · Generated {{ $generatedAt->format('j M Y, H:i') }}
            </p>

            {{-- ═══ Executive KPI overview ═══ --}}
            <section>
                <h3 class="mb-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-gray-400">Website performance</h3>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    @foreach ($kpis['website'] as $card)
                        <x-admin.kpi-card :card="$card" />
                    @endforeach
                </div>

                <h3 class="mb-3 mt-6 text-[11px] font-semibold uppercase tracking-[0.14em] text-gray-400">Partnership performance</h3>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($kpis['partnership'] as $card)
                        <x-admin.kpi-card :card="$card" />
                    @endforeach
                </div>

                <h3 class="mb-3 mt-6 text-[11px] font-semibold uppercase tracking-[0.14em] text-gray-400">Conversion</h3>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    @foreach ($kpis['conversion'] as $card)
                        <x-admin.kpi-card :card="$card" />
                    @endforeach
                </div>
            </section>

            {{-- ═══ Traffic overview + sources ═══ --}}
            <div class="grid gap-6 lg:grid-cols-3">
                <section class="rounded-md border border-gray-200/80 bg-white p-5 lg:col-span-2">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">Traffic</p>
                            <h3 class="mt-1 text-sm font-semibold text-ecpg-navy">Website Traffic Overview</h3>
                            <p class="mt-0.5 text-[11px] text-gray-400">Page views and unique visitors, daily.</p>
                        </div>
                        <div class="flex items-center gap-4 text-[10px] font-semibold">
                            <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-ecpg-navy"></span>Page views</span>
                            <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-ecpg-orange"></span>Visitors</span>
                        </div>
                    </div>
                    @if ($traffic->sum('views') === 0)
                        <div class="py-12 text-center">
                            <p class="text-xs text-gray-400">No tracked traffic in this period.</p>
                            <p class="mt-1 text-[10px] text-gray-300">First-party events appear once consenting visitors browse the site.</p>
                        </div>
                    @else
                        <div class="mt-4">
                            <svg viewBox="0 0 800 220" class="h-44 w-full" preserveAspectRatio="none">
                                <line x1="0" y1="190" x2="800" y2="190" stroke="#eef1f5" stroke-width="1"/>
                                <line x1="0" y1="120" x2="800" y2="120" stroke="#eef1f5" stroke-width="1"/>
                                <line x1="0" y1="50" x2="800" y2="50" stroke="#eef1f5" stroke-width="1"/>
                                <polygon points="{{ $area }}" fill="#08234F" fill-opacity="0.07"/>
                                <polyline points="{{ $viewsPts }}" fill="none" stroke="#08234F" stroke-width="2.5" stroke-linejoin="round"/>
                                <polyline points="{{ $visitorsPts }}" fill="none" stroke="#FF7900" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                            <div class="mt-1 flex justify-between text-[9px] text-gray-400">
                                <span>{{ \Illuminate\Support\Carbon::parse($traffic->first()['day'])->format('M j') }}</span>
                                <span>{{ \Illuminate\Support\Carbon::parse($traffic->last()['day'])->format('M j') }}</span>
                            </div>
                        </div>
                        <div class="mt-4 max-h-44 overflow-y-auto border-t border-gray-100">
                            <table class="w-full text-xs">
                                <thead class="sticky top-0 bg-white text-left text-[9px] uppercase tracking-wider text-gray-400">
                                    <tr><th class="py-2">Date</th><th class="text-right">Visitors</th><th class="text-right">Page views</th></tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($traffic->sortByDesc('day')->take(10) as $d)
                                        <tr><td class="py-1.5 text-gray-600">{{ \Illuminate\Support\Carbon::parse($d['day'])->format('D, j M') }}</td><td class="text-right tabular-nums font-medium text-ecpg-navy">{{ $d['visitors'] }}</td><td class="text-right tabular-nums text-gray-500">{{ $d['views'] }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                {{-- Traffic sources --}}
                <section class="rounded-md border border-gray-200/80 bg-white p-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">Acquisition</p>
                    <h3 class="mt-1 text-sm font-semibold text-ecpg-navy">Traffic sources</h3>
                    @if ($sources->isEmpty())
                        <p class="py-10 text-center text-xs text-gray-400">No data — sources appear once tracked visitors arrive.</p>
                    @else
                        <div class="mt-4 flex justify-center">
                            <x-admin.donut :segments="$srcSegments" :center="number_format($sources->sum('visitors'))" />
                        </div>
                        <ul class="mt-4 space-y-1.5">
                            @foreach ($sources->take(7)->values() as $i => $s)
                                <li class="flex items-center gap-2.5 text-xs">
                                    <span class="h-2 w-2 shrink-0 rounded-full" style="background: {{ $srcColors[$i % count($srcColors)] }}"></span>
                                    <span class="flex-1 text-gray-600">{{ $s['source'] }}</span>
                                    <span class="font-semibold tabular-nums text-ecpg-navy">{{ $s['visitors'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            {{-- ═══ Devices + Geography + Funnel ═══ --}}
            <div class="grid gap-6 lg:grid-cols-3">
                <section class="rounded-md border border-gray-200/80 bg-white p-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">Technology</p>
                    <h3 class="mt-1 text-sm font-semibold text-ecpg-navy">Devices</h3>
                    @if ($devices->isEmpty())
                        <p class="py-10 text-center text-xs text-gray-400">No data yet.</p>
                    @else
                        <ul class="mt-4 space-y-3">
                            @foreach ($devices as $d)
                                @php $pct = round($d->visitors / $devTotal * 100, 1); @endphp
                                <li>
                                    <div class="flex justify-between text-xs"><span class="capitalize text-gray-600">{{ $d->device_type ?? 'unknown' }}</span><span class="font-semibold tabular-nums text-ecpg-navy">{{ $d->visitors }} · {{ $pct }}%</span></div>
                                    <div class="mt-1 h-1.5 rounded-sm bg-gray-100"><div class="h-1.5 rounded-sm" style="width: {{ $pct }}%; background: {{ $devColors[$d->device_type] ?? '#9ca3af' }}"></div></div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <section class="rounded-md border border-gray-200/80 bg-white p-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">Geography</p>
                    <h3 class="mt-1 text-sm font-semibold text-ecpg-navy">Enquiries by country</h3>
                    @if ($pipeline['by_country']->isEmpty())
                        <p class="py-10 text-center text-xs text-gray-400">No enquiries in this period.</p>
                    @else
                        <ul class="mt-4 space-y-3">
                            @foreach ($pipeline['by_country'] as $country => $count)
                                @php $pct = round($count / $countryMax * 100, 1); @endphp
                                <li>
                                    <div class="flex justify-between text-xs"><span class="text-gray-600">{{ $country }}</span><span class="font-semibold tabular-nums text-ecpg-navy">{{ $count }}</span></div>
                                    <div class="mt-1 h-1.5 rounded-sm bg-gray-100"><div class="h-1.5 rounded-sm bg-ecpg-orange" style="width: {{ $pct }}%"></div></div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <p class="mt-4 border-t border-gray-100 pt-3 text-[10px] text-gray-400">
                        Visitor-level geography requires an analytics provider — not inferred from IPs. Enquiry geography shown is self-reported.
                    </p>
                </section>

                <section class="rounded-md border border-gray-200/80 bg-white p-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">Journey</p>
                    <h3 class="mt-1 text-sm font-semibold text-ecpg-navy">Conversion funnel</h3>
                    <ul class="mt-4 space-y-2">
                        @foreach ($funnel as $i => $stage)
                            @php
                                $w = round($stage['n'] / $funnelMax * 100);
                                $prev = $i ? $funnel[$i - 1]['n'] : null;
                            @endphp
                            <li>
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="text-gray-600">{{ $stage['label'] }}</span>
                                    <span class="font-semibold tabular-nums text-ecpg-navy">
                                        {{ $stage['n'] }}
                                        @if ($prev)
                                            <span class="ml-1 text-[9px] font-normal text-gray-400">{{ round($stage['n'] / $prev * 100) }}%</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="mt-1 h-5 rounded-sm bg-gray-50">
                                    <div class="h-5 rounded-sm bg-gradient-to-r from-ecpg-navy to-ecpg-navy/70" style="width: {{ max($stage['n'] ? 14 : 0, $w) }}%"></div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>
            </div>

            {{-- ═══ Top pages ═══ --}}
            <section class="rounded-md border border-gray-200/80 bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">Content</p>
                        <h3 class="mt-1 text-sm font-semibold text-ecpg-navy">Top performing pages</h3>
                    </div>
                    <a href="{{ route('dashboard.analytics.export', ['range' => $range, 'report' => 'pages']) }}" class="text-[11px] font-semibold text-ecpg-orange hover:underline">Export CSV</a>
                </div>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="text-left text-[9px] uppercase tracking-wider text-gray-400">
                            <tr><th class="py-2 pr-4">Page</th><th class="text-right">Views</th><th class="text-right">Visitors</th><th class="text-right">Views / visitor</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($topPages as $p)
                                <tr>
                                    <td class="max-w-xs truncate py-2 pr-4 font-mono text-[11px] text-gray-600">{{ $p->path }}</td>
                                    <td class="text-right tabular-nums font-medium text-ecpg-navy">{{ $p->views }}</td>
                                    <td class="text-right tabular-nums text-gray-500">{{ $p->visitors }}</td>
                                    <td class="text-right tabular-nums text-gray-500">{{ $p->visitors ? round($p->views / $p->visitors, 1) : '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-8 text-center text-gray-400">No tracked page views in this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- ═══ Partnership pipeline ═══ --}}
            <section>
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-[11px] font-semibold uppercase tracking-[0.14em] text-gray-400">Partnership pipeline analytics</h3>
                    <a href="{{ route('dashboard.enquiries.index') }}" class="text-[11px] font-semibold text-ecpg-orange hover:underline">Manage enquiries</a>
                </div>
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="rounded-md border border-gray-200/80 bg-white p-5">
                        <h4 class="text-sm font-semibold text-ecpg-navy">Status distribution</h4>
                        @if ($pipeline['by_status']->isEmpty())
                            <p class="py-10 text-center text-xs text-gray-400">No enquiries in this period.</p>
                        @else
                            <div class="mt-4 flex justify-center">
                                <x-admin.donut :segments="$pipeSegments" :center="$pipeline['by_status']->sum('n')" subtitle="Enquiries" />
                            </div>
                            <ul class="mt-4 space-y-1.5">
                                @foreach ($pipeline['by_status'] as $s)
                                    <li class="flex items-center gap-2.5 text-xs">
                                        <span class="h-2 w-2 shrink-0 rounded-full" style="background: {{ $statusColors[$s['status']] ?? '#9ca3af' }}"></span>
                                        <span class="flex-1 text-gray-600">{{ $s['label'] }}</span>
                                        <span class="font-semibold tabular-nums text-ecpg-navy">{{ $s['n'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="rounded-md border border-gray-200/80 bg-white p-5">
                        <h4 class="text-sm font-semibold text-ecpg-navy">Partnership interest</h4>
                        @if ($pipeline['by_interest']->isEmpty())
                            <p class="py-10 text-center text-xs text-gray-400">No enquiries in this period.</p>
                        @else
                            <ul class="mt-4 space-y-3">
                                @foreach ($pipeline['by_interest'] as $interest => $count)
                                    @php $pct = round($count / $interestMax * 100, 1); @endphp
                                    <li>
                                        <div class="flex justify-between text-xs"><span class="text-gray-600">{{ $interest }}</span><span class="font-semibold tabular-nums text-ecpg-navy">{{ $count }}</span></div>
                                        <div class="mt-1 h-1.5 rounded-sm bg-gray-100"><div class="h-1.5 rounded-sm bg-ecpg-navy" style="width: {{ $pct }}%"></div></div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="rounded-md border border-gray-200/80 bg-white p-5">
                        <h4 class="text-sm font-semibold text-ecpg-navy">Latest enquiries</h4>
                        <ul class="mt-3 space-y-2.5">
                            @forelse ($pipeline['recent'] as $e)
                                <li class="flex items-center gap-2.5 text-xs">
                                    <span class="h-2 w-2 shrink-0 rounded-full" style="background: {{ $statusColors[$e['status']] ?? '#9ca3af' }}"></span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate font-medium text-ecpg-navy">{{ $e['company_name'] }}</span>
                                        <span class="block text-[10px] text-gray-400">{{ $e['country'] }} · {{ $e['status_label'] }} · {{ $e['received'] }}</span>
                                    </span>
                                </li>
                            @empty
                                <li class="py-8 text-center text-gray-400">No enquiries yet.</li>
                            @endforelse
                        </ul>
                        <p class="mt-3 border-t border-gray-100 pt-3 text-[10px] text-gray-400">Enquiry messages and contact details require authorised access — open the full record to view.</p>
                    </div>
                </div>
            </section>

            {{-- ═══ SEO + Health + Security ═══ --}}
            <div class="grid gap-6 lg:grid-cols-3">
                <section class="rounded-md border border-gray-200/80 bg-white p-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">Search</p>
                    <h3 class="mt-1 text-sm font-semibold text-ecpg-navy">SEO &amp; search performance</h3>
                    @if ($seo['gsc_configured'])
                        <p class="mt-3 text-xs text-gray-600">Google Search Console connected — search analytics sync daily at 02:00. Detailed query data appears in the <a href="{{ route('dashboard.launch.index') }}" class="text-ecpg-orange hover:underline">Launch Centre</a>.</p>
                    @else
                        <div class="mt-4 rounded-md border border-dashed border-gray-300 bg-gray-50 p-4">
                            <p class="text-xs font-semibold text-gray-600">Not connected</p>
                            <p class="mt-1 text-[11px] leading-relaxed text-gray-500">Impressions, clicks, CTR and average position require Google Search Console credentials — upload a service-account JSON in the <a href="{{ route('dashboard.launch.index') }}" class="font-medium text-ecpg-orange hover:underline">Launch Centre</a>.</p>
                        </div>
                    @endif
                    <dl class="mt-4 space-y-2 text-xs">
                        <div class="flex justify-between"><dt class="text-gray-500">Published insights</dt><dd class="font-semibold tabular-nums text-ecpg-navy">{{ $seo['posts_published'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Published policies</dt><dd class="font-semibold tabular-nums text-ecpg-navy">{{ $seo['policies_published'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Newsletter subscribers</dt><dd class="font-semibold tabular-nums text-ecpg-navy">{{ $seo['subscribers'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Media pending approval</dt><dd class="font-semibold tabular-nums text-ecpg-navy">{{ $seo['media_pending'] }}</dd></div>
                    </dl>
                </section>

                <section class="rounded-md border border-gray-200/80 bg-white p-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">Reliability</p>
                    <h3 class="mt-1 text-sm font-semibold text-ecpg-navy">Website health</h3>
                    <div class="mt-4 flex items-center gap-4">
                        <div class="flex h-16 w-16 items-center justify-center rounded-full {{ $healthBg }}">
                            <span class="text-sm font-bold tabular-nums">{{ $health['availability'] === null ? '—' : $health['availability'].'%' }}</span>
                        </div>
                        <div class="text-xs">
                            <p class="font-semibold {{ $healthText }}">{{ $healthLabel }}</p>
                            <p class="mt-1 text-gray-500">{{ $health['urls_ok'] }}/{{ $health['audited_urls'] }} audited URLs returned 200</p>
                            <p class="text-[10px] text-gray-400">{{ $health['last_audit'] ? 'Last audit '.\Illuminate\Support\Carbon::parse($health['last_audit'])->diffForHumans() : 'No audit run yet — php artisan seo:audit' }}</p>
                        </div>
                    </div>
                    <dl class="mt-4 space-y-2 border-t border-gray-100 pt-3 text-xs">
                        <div class="flex justify-between"><dt class="text-gray-500">Failing URLs</dt><dd class="font-semibold tabular-nums {{ $health['urls_failing'] > 0 ? 'text-red-500' : 'text-ecpg-navy' }}">{{ $health['urls_failing'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">SSL / sitemap</dt><dd class="text-[11px] text-gray-500">Verified in Launch Centre</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Core Web Vitals</dt><dd class="text-[11px] text-gray-400">Requires external provider</dd></div>
                    </dl>
                </section>

                <section class="rounded-md border border-gray-200/80 bg-white p-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">Protection</p>
                    <h3 class="mt-1 text-sm font-semibold text-ecpg-navy">Security activity</h3>
                    <dl class="mt-4 space-y-2 text-xs">
                        <div class="flex justify-between"><dt class="text-gray-500">Successful admin logins</dt><dd class="font-semibold tabular-nums text-ecpg-navy">{{ $security['logins_ok'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Failed login attempts</dt><dd class="font-semibold tabular-nums {{ $security['logins_failed'] > 0 ? 'text-red-500' : 'text-ecpg-navy' }}">{{ $security['logins_failed'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">MFA adoption</dt><dd class="font-semibold tabular-nums text-ecpg-navy">{{ $security['admins_mfa'] }}/{{ $security['admins_total'] }} admins</dd></div>
                    </dl>
                    <ul class="mt-4 space-y-1.5 border-t border-gray-100 pt-3">
                        @foreach ($security['by_type']->take(5) as $row)
                            <li class="flex justify-between text-[11px]">
                                <span class="text-gray-600">{{ \App\Models\SecurityEvent::TYPES[$row->type] ?? ucfirst(str_replace('_', ' ', $row->type)) }} <span class="text-gray-300">({{ $row->result }})</span></span>
                                <span class="font-semibold tabular-nums text-ecpg-navy">{{ $row->n }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('dashboard.security.index') }}" class="mt-4 inline-block text-[11px] font-semibold text-ecpg-orange hover:underline">Open Security Centre</a>
                </section>
            </div>

            {{-- Privacy note --}}
            <div class="rounded-md border border-dashed border-gray-300 bg-gray-50 p-4 text-xs text-gray-500">
                <strong class="text-ecpg-navy">Privacy:</strong> first-party events are recorded only for visitors who grant analytics consent. No IP addresses, visitor identities or precise locations are stored — sessions use a daily-rotating anonymous identifier. Metrics marked <em>No data</em> have no provider or no records — they are never shown as zero.
            </div>
        </div>
    </div>
</x-app-layout>
