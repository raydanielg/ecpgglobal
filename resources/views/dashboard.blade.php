<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">Command Centre</h2>
            <div class="flex items-center gap-1">
                @foreach ([1 => 'Today', 7 => '7D', 30 => '30D', 90 => '90D'] as $d => $label)
                    <a href="{{ route('dashboard', ['days' => $d]) }}"
                        class="rounded-md px-3 py-1.5 text-xs font-semibold {{ $days === $d ? 'bg-ecpg-navy text-white' : 'text-gray-500 hover:bg-gray-100' }}">{{ $label }}</a>
                @endforeach
                <a href="{{ route('dashboard', ['days' => $days]) }}"
                    class="ml-1 inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-semibold text-gray-500 hover:bg-gray-100">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Refresh
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $cards = [
            ['label' => 'Partnership enquiries', 'value' => $metrics['enquiries_total'], 'sub' => 'last '.$days.' day(s)', 'icon' => 'inbox', 'href' => route('dashboard.enquiries.index'), 'accent' => 'text-ecpg-navy'],
            ['label' => 'New enquiries', 'value' => $metrics['enquiries_new'], 'sub' => 'awaiting triage', 'icon' => 'mail', 'href' => route('dashboard.enquiries.index', ['status' => 'new']), 'alert' => $metrics['enquiries_new'] > 0],
            ['label' => 'Under review', 'value' => $metrics['enquiries_review'], 'sub' => 'being assessed', 'icon' => 'eye', 'href' => route('dashboard.enquiries.index', ['status' => 'under_review'])],
            ['label' => 'Follow-ups due', 'value' => $metrics['enquiries_followup'], 'sub' => 'next 48 hours', 'icon' => 'clock', 'href' => route('dashboard.enquiries.index'), 'alert' => $metrics['enquiries_followup'] > 0],
            ['label' => 'Published insights', 'value' => $metrics['posts_published'], 'sub' => $metrics['posts_drafts'].' drafts', 'icon' => 'file-text', 'href' => route('dashboard.insights.index')],
            ['label' => 'Legal policies live', 'value' => $metrics['policies_published'], 'sub' => $metrics['policies_drafts'].' in draft', 'icon' => 'shield', 'href' => route('dashboard.legal.index')],
            ['label' => 'Media assets', 'value' => $metrics['media_assets'], 'sub' => $metrics['media_pending'].' pending approval', 'icon' => 'image', 'href' => route('dashboard.media.index'), 'alert' => $metrics['media_pending'] > 0],
            ['label' => 'Failed logins', 'value' => $metrics['failed_logins'], 'sub' => 'last '.$days.' day(s)', 'icon' => 'lock', 'href' => route('dashboard.security.index'), 'alert' => $metrics['failed_logins'] > 0],
        ];

        // Continuous daily series across the selected window.
        $series = collect();
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $series[$d] = (int) ($enquiryTrend[$d] ?? 0);
        }
        $max = max(1, $series->max());
        $total = $series->sum();
        $bestDay = $series->sortDesc()->keys()->first();
        $bestCount = $series->max() ?: 0;
        $avg = $days > 0 ? round($total / $days, 1) : 0;

        // Donut segments in defined pipeline order.
        $statusColors = [
            'new' => '#FF7900',
            'under_review' => '#f59e0b',
            'contacted' => '#0ea5e9',
            'follow_up' => '#eab308',
            'in_discussion' => '#6366f1',
            'in_progress' => '#08234F',
            'completed' => '#10b981',
            'closed' => '#9ca3af',
            'archived' => '#d1d5db',
        ];
        $donutTotal = max(1, $enquiriesByStatus->sum());
        $segments = collect($statusColors)
            ->map(fn ($color, $status) => [
                'status' => $status,
                'color' => $color,
                'label' => \App\Models\PartnershipEnquiry::STATUS_LABELS[$status] ?? ucfirst(str_replace('_', ' ', $status)),
                'n' => (int) ($enquiriesByStatus[$status] ?? 0),
            ])
            ->filter(fn ($s) => $s['n'] > 0)
            ->values()
            ->map(fn ($s) => $s + ['pct' => round($s['n'] / $donutTotal * 100, 2)]);

        $attention = $metrics['enquiries_new'] + $metrics['media_pending'] + $metrics['enquiries_followup'];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- KPI cards --}}
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($cards as $card)
                    <a href="{{ $card['href'] }}" class="group rounded-xl border bg-white p-4 transition hover:shadow-md {{ ($card['alert'] ?? false) ? 'border-ecpg-orange/40 ring-1 ring-ecpg-orange/20' : 'border-gray-200/80 hover:border-ecpg-orange/40' }}">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">{{ $card['label'] }}</p>
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md {{ ($card['alert'] ?? false) ? 'bg-ecpg-orange/10 text-ecpg-orange' : 'bg-gray-50 text-gray-400 group-hover:bg-ecpg-orange/10 group-hover:text-ecpg-orange' }}">
                                <x-site.icon :name="$card['icon']" class="h-3.5 w-3.5" />
                            </span>
                        </div>
                        <p class="mt-1 text-[26px] font-bold leading-tight tabular-nums {{ ($card['alert'] ?? false) ? 'text-ecpg-orange' : ($card['accent'] ?? 'text-ecpg-navy') }}">
                            {{ number_format($card['value']) }}
                        </p>
                        <p class="mt-0.5 text-[10px] text-gray-400">{{ $card['sub'] }}</p>
                    </a>
                @endforeach
            </div>

            {{-- Attention strip --}}
            @if ($attention > 0)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50 px-5 py-3.5">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-400/20 text-amber-600">
                            <x-site.icon name="zap" class="h-3 w-3" />
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-amber-800">{{ $attention }} item(s) need your review</p>
                            <p class="text-[11px] text-amber-700/80">
                                {{ $metrics['enquiries_new'] }} new enquiries · {{ $metrics['media_pending'] }} media assets pending · {{ $metrics['enquiries_followup'] }} follow-ups due
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('dashboard.enquiries.index', ['status' => 'new']) }}" class="rounded-md bg-white px-3.5 py-1.5 text-xs font-semibold text-amber-700 shadow-sm ring-1 ring-amber-200 transition hover:bg-amber-100">
                        Review enquiries
                    </a>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Enquiry trend --}}
                <div class="rounded-xl border border-gray-200/80 bg-white p-5 lg:col-span-2">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">Enquiries</p>
                            <h3 class="mt-1 text-sm font-semibold text-ecpg-navy">Enquiry trend</h3>
                            <p class="mt-0.5 text-[11px] text-gray-400">Partnership enquiries received per day.</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">Avg / day</p>
                            <p class="mt-1 text-sm font-bold tabular-nums text-ecpg-navy">{{ $avg }}</p>
                        </div>
                    </div>

                    <div class="mt-4 flex items-end gap-6 text-xs">
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-gray-400">Total</p>
                            <p class="text-lg font-bold tabular-nums text-ecpg-navy">{{ number_format($total) }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-gray-400">Best day</p>
                            <p class="text-lg font-bold tabular-nums text-ecpg-navy">
                                {{ $bestDay ? \Illuminate\Support\Carbon::parse($bestDay)->format('M j') : '—' }}
                                <span class="text-xs font-semibold text-ecpg-orange">· {{ $bestCount }}</span>
                            </p>
                        </div>
                    </div>

                    @if ($total === 0)
                        <p class="py-12 text-center text-xs text-gray-400">No enquiries in this period.</p>
                    @else
                        <div class="mt-4">
                            <div class="flex h-36 items-end gap-[3px]">
                                @foreach ($series as $day => $n)
                                    <div class="group relative min-w-0 flex-1">
                                        <div class="w-full rounded-t-[3px] transition group-hover:from-ecpg-orange group-hover:to-amber-300 {{ $n > 0 ? 'bg-gradient-to-t from-ecpg-orange/90 to-amber-400/80' : 'bg-gray-100' }}"
                                            style="height: {{ $n > 0 ? max(6, (int) round($n / $max * 132)) : 2 }}px"></div>
                                        <span class="pointer-events-none absolute -top-8 left-1/2 z-10 -translate-x-1/2 whitespace-nowrap rounded bg-ecpg-navy px-1.5 py-0.5 text-[9px] font-medium text-white opacity-0 transition group-hover:opacity-100">
                                            {{ $n }} · {{ \Illuminate\Support\Carbon::parse($day)->format('d M') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-2 flex justify-between text-[9px] text-gray-400">
                                <span>{{ \Illuminate\Support\Carbon::parse($series->keys()->first())->format('M j, Y') }}</span>
                                <span>{{ \Illuminate\Support\Carbon::parse($series->keys()->last())->format('M j, Y') }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Status pipeline donut --}}
                <div class="rounded-xl border border-gray-200/80 bg-white p-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">Pipeline</p>
                    <h3 class="mt-1 text-sm font-semibold text-ecpg-navy">Enquiry status</h3>
                    <p class="mt-0.5 text-[11px] text-gray-400">Live totals by enquiry status.</p>

                    @if ($enquiriesByStatus->sum() === 0)
                        <p class="py-12 text-center text-xs text-gray-400">No enquiries recorded yet.</p>
                    @else
                        <div class="mt-4 flex items-center justify-center">
                            <div class="relative">
                                <svg viewBox="0 0 42 42" class="h-40 w-40 -rotate-90">
                                    <circle cx="21" cy="21" r="15.9155" fill="none" stroke="#eef1f5" stroke-width="4.5"/>
                                    @php $offset = 25; @endphp
                                    @foreach ($segments as $seg)
                                        <circle cx="21" cy="21" r="15.9155" fill="none" stroke="{{ $seg['color'] }}" stroke-width="4.5"
                                            stroke-dasharray="{{ $seg['pct'] }} {{ 100 - $seg['pct'] }}"
                                            stroke-dashoffset="{{ $offset }}"/>
                                        @php $offset -= $seg['pct']; @endphp
                                    @endforeach
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-2xl font-bold tabular-nums text-ecpg-navy">{{ number_format($enquiriesByStatus->sum()) }}</span>
                                    <span class="text-[9px] font-semibold uppercase tracking-[0.14em] text-gray-400">Enquiries</span>
                                </div>
                            </div>
                        </div>
                        <ul class="mt-4 space-y-1.5">
                            @foreach ($segments as $seg)
                                <li class="flex items-center gap-2.5 text-xs">
                                    <span class="h-2 w-2 shrink-0 rounded-full" style="background: {{ $seg['color'] }}"></span>
                                    <span class="flex-1 text-gray-600">{{ $seg['label'] }}</span>
                                    <span class="font-semibold tabular-nums text-ecpg-navy">{{ $seg['n'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Latest enquiries --}}
                <div class="rounded-xl border border-gray-200/80 bg-white p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-ecpg-navy">Latest enquiries</h3>
                        <a href="{{ route('dashboard.enquiries.index') }}" class="text-[11px] font-semibold text-ecpg-orange hover:underline">View all</a>
                    </div>
                    <ul class="mt-3 space-y-3">
                        @forelse ($recentEnquiries as $e)
                            <li>
                                <a href="{{ route('dashboard.enquiries.show', $e) }}" class="group flex items-start gap-2.5">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $e->status === 'new' ? 'bg-ecpg-orange/10 text-ecpg-orange' : 'bg-gray-100 text-gray-400' }}">
                                        <x-site.icon name="inbox" class="h-3 w-3" />
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-xs font-medium text-ecpg-navy group-hover:text-ecpg-orange">{{ $e->full_name }} <span class="text-gray-400">· {{ $e->company_name }}</span></span>
                                        <span class="block text-[10px] text-gray-400">{{ $e->statusLabel() }} · {{ $e->created_at->diffForHumans() }}</span>
                                    </span>
                                </a>
                            </li>
                        @empty
                            <li class="py-6 text-center text-xs text-gray-400">No enquiries yet.</li>
                        @endforelse
                    </ul>
                </div>

                {{-- Admin activity --}}
                <div class="rounded-xl border border-gray-200/80 bg-white p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-ecpg-navy">Administrator activity</h3>
                        @can('view-audit')
                            <a href="{{ route('dashboard.audit.index') }}" class="text-[11px] font-semibold text-ecpg-orange hover:underline">Audit log</a>
                        @endcan
                    </div>
                    <ul class="mt-3 space-y-2.5">
                        @forelse ($recentAudit as $log)
                            <li class="flex items-start gap-2.5 text-xs">
                                <x-site.icon name="history" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-gray-300" />
                                <span class="min-w-0">
                                    <span class="font-medium text-ecpg-navy">{{ $log->user?->name ?? 'System' }}</span>
                                    <span class="text-gray-500"> · {{ $log->action }}</span>
                                    <span class="block text-[10px] text-gray-400">{{ $log->created_at->diffForHumans() }}@if ($log->ip) · {{ $log->ip }}@endif</span>
                                </span>
                            </li>
                        @empty
                            <li class="py-6 text-center text-xs text-gray-400">No administrative activity recorded.</li>
                        @endforelse
                    </ul>
                </div>

                {{-- Security snapshot --}}
                <div class="rounded-xl border border-gray-200/80 bg-white p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-ecpg-navy">Security events</h3>
                        @can('view-security')
                            <a href="{{ route('dashboard.security.index') }}" class="text-[11px] font-semibold text-ecpg-orange hover:underline">Security centre</a>
                        @endcan
                    </div>
                    <ul class="mt-3 space-y-2.5">
                        @forelse ($recentSecurity as $event)
                            <li class="flex items-start gap-2.5 text-xs">
                                <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full {{ $event->result === 'failed' ? 'bg-red-50 text-red-500' : 'bg-green-50 text-green-600' }}">
                                    <x-site.icon name="{{ $event->result === 'failed' ? 'x' : 'check' }}" class="h-2.5 w-2.5" />
                                </span>
                                <span class="min-w-0">
                                    <span class="font-medium text-ecpg-navy">{{ $event->typeLabel() }}</span>
                                    <span class="text-gray-500"> · {{ $event->email ?? 'unknown' }}</span>
                                    <span class="block text-[10px] text-gray-400">{{ $event->created_at->diffForHumans() }}@if ($event->ip) · {{ $event->ip }}@endif</span>
                                </span>
                            </li>
                        @empty
                            <li class="py-6 text-center text-xs text-gray-400">No security events recorded yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- External analytics status --}}
            <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4 text-xs text-gray-500">
                <strong class="text-ecpg-navy">External analytics:</strong> no third-party analytics provider is connected. Traffic, visitor and source metrics will appear here once an integration (e.g. Google Analytics / Search Console) is authorised in the Launch Centre.
            </div>
        </div>
    </div>
</x-app-layout>
