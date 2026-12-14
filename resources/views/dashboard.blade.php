<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">Command Centre</h2>
            <div class="flex items-center gap-1">
                @foreach ([1 => 'Today', 7 => '7d', 30 => '30d', 90 => '90d'] as $d => $label)
                    <a href="{{ route('dashboard', ['days' => $d]) }}"
                        class="rounded-md px-3 py-1.5 text-xs font-semibold {{ $days === $d ? 'bg-ecpg-navy text-white' : 'text-gray-500 hover:bg-gray-100' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </x-slot>

    @php
        $cards = [
            ['label' => 'Partnership enquiries', 'value' => $metrics['enquiries_total'], 'sub' => 'last '.$days.' day(s)', 'icon' => 'inbox', 'href' => route('dashboard.enquiries.index')],
            ['label' => 'New enquiries', 'value' => $metrics['enquiries_new'], 'sub' => 'awaiting triage', 'icon' => 'mail', 'href' => route('dashboard.enquiries.index', ['status' => 'new']), 'alert' => $metrics['enquiries_new'] > 0],
            ['label' => 'Follow-ups due', 'value' => $metrics['enquiries_followup'], 'sub' => 'next 48 hours', 'icon' => 'clock', 'href' => route('dashboard.enquiries.index'), 'alert' => $metrics['enquiries_followup'] > 0],
            ['label' => 'Published insights', 'value' => $metrics['posts_published'], 'sub' => $metrics['posts_drafts'].' drafts', 'icon' => 'file-text', 'href' => route('dashboard.insights.index')],
            ['label' => 'Legal policies live', 'value' => $metrics['policies_published'], 'sub' => $metrics['policies_drafts'].' in draft', 'icon' => 'shield', 'href' => route('dashboard.legal.index')],
            ['label' => 'Media assets', 'value' => $metrics['media_assets'], 'sub' => $metrics['media_pending'].' pending approval', 'icon' => 'image', 'href' => route('dashboard.media.index'), 'alert' => $metrics['media_pending'] > 0],
            ['label' => 'Subscribers', 'value' => $metrics['subscribers'], 'sub' => 'newsletter list', 'icon' => 'send', 'href' => route('dashboard.footer.subscribers.index')],
            ['label' => 'Failed logins', 'value' => $metrics['failed_logins'], 'sub' => 'last '.$days.' day(s)', 'icon' => 'lock', 'href' => route('dashboard.security.index'), 'alert' => $metrics['failed_logins'] > 0],
        ];
        $max = max(1, (int) $enquiryTrend->max());
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Metric cards --}}
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ($cards as $card)
                    <a href="{{ $card['href'] }}" class="group rounded-lg border border-gray-200 bg-white p-4 transition hover:border-ecpg-orange/50 hover:shadow-sm">
                        <div class="flex items-start justify-between">
                            <x-site.icon :name="$card['icon']" class="h-4 w-4 {{ ($card['alert'] ?? false) ? 'text-ecpg-orange' : 'text-gray-400 group-hover:text-ecpg-orange' }}" />
                            @if ($card['alert'] ?? false)
                                <span class="h-1.5 w-1.5 rounded-full bg-ecpg-orange"></span>
                            @endif
                        </div>
                        <p class="mt-3 text-2xl font-bold tabular-nums text-ecpg-navy">{{ number_format($card['value']) }}</p>
                        <p class="mt-0.5 text-xs font-medium text-gray-600">{{ $card['label'] }}</p>
                        <p class="text-[10px] text-gray-400">{{ $card['sub'] }}</p>
                    </a>
                @endforeach
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Enquiry trend --}}
                <div class="lg:col-span-2 rounded-lg border border-gray-200 bg-white p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-ecpg-navy">Enquiry trend</h3>
                        <span class="text-[10px] uppercase tracking-wider text-gray-400">last {{ $days }} day(s)</span>
                    </div>
                    @if ($enquiryTrend->isEmpty())
                        <p class="py-10 text-center text-xs text-gray-400">No enquiries in this period.</p>
                    @else
                        <div class="mt-4 flex h-36 items-end gap-1.5">
                            @foreach ($enquiryTrend as $day => $n)
                                <div class="group relative flex-1">
                                    <div class="rounded-t-sm bg-ecpg-navy/85 transition group-hover:bg-ecpg-orange" style="height: {{ max(4, (int) round($n / $max * 140)) }}px"></div>
                                    <span class="pointer-events-none absolute -top-7 left-1/2 -translate-x-1/2 rounded bg-ecpg-navy px-1.5 py-0.5 text-[9px] font-medium text-white opacity-0 transition group-hover:opacity-100">
                                        {{ $n }} · {{ \Illuminate\Support\Carbon::parse($day)->format('d M') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Status split --}}
                    <div class="mt-5 flex flex-wrap gap-2 border-t border-gray-100 pt-4">
                        @foreach ($enquiriesByStatus as $status => $n)
                            <span class="rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-semibold text-gray-600">
                                {{ \App\Models\PartnershipEnquiry::STATUS_LABELS[$status] ?? ucfirst(str_replace('_',' ',$status)) }} · {{ $n }}
                            </span>
                        @endforeach
                    </div>
                </div>

                {{-- Latest enquiries --}}
                <div class="rounded-lg border border-gray-200 bg-white p-5">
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
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                {{-- Admin activity --}}
                <div class="rounded-lg border border-gray-200 bg-white p-5">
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
                <div class="rounded-lg border border-gray-200 bg-white p-5">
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
            <div class="rounded-lg border border-dashed border-gray-300 bg-gray-50 p-4 text-xs text-gray-500">
                <strong class="text-ecpg-navy">External analytics:</strong> no third-party analytics provider is connected. Traffic, visitor and source metrics will appear here once an integration (e.g. Google Analytics / Search Console) is authorised in the Launch Centre.
            </div>
        </div>
    </div>
</x-app-layout>
