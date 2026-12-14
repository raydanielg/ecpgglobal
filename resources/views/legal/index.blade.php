@php
$groupIcons = [
    'terms' => 'file-text',
    'privacy' => 'shield',
    'policies' => 'building',
    'transparency' => 'check',
];
$groupDescriptions = [
    'terms' => 'The terms and disclaimers governing use of this website.',
    'privacy' => 'How we collect, use, retain and protect personal information.',
    'policies' => 'Corporate conduct, intellectual property and governance.',
    'transparency' => 'Accessibility commitments and transparency information.',
];
@endphp

<x-site-layout title="Legal & Policies | ECPG GLOBAL" description="The ECPG GLOBAL Legal & Corporate Policies Center — terms, privacy, cookies, data protection, acceptable use, intellectual property, accessibility and governance.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            :title="'Legal & Corporate Policies'"
            subtitle="Corporate policies, website terms and transparency information for the ECPG GLOBAL initiative."
            breadcrumb="Legal & Policies"
        />

        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                @foreach ($groupLabels as $groupKey => $groupLabel)
                    @php $items = $groups->get($groupKey, collect()); @endphp
                    @if ($items->isEmpty()) @continue @endif

                    <div class="{{ ! $loop->first ? 'mt-16' : '' }}">
                        <div class="flex items-baseline gap-4">
                            <x-site.icon :name="$groupIcons[$groupKey] ?? 'file-text'" class="w-6 h-6 text-ecpg-orange" />
                            <div>
                                <h2 class="text-2xl font-medium tracking-tight text-ecpg-navy">{{ $groupLabel }}</h2>
                                <p class="mt-1 text-sm text-gray-500">{{ $groupDescriptions[$groupKey] ?? '' }}</p>
                            </div>
                        </div>

                        <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($items as $policy)
                                <a href="{{ $policy->url() }}"
                                    class="reveal group flex flex-col rounded-lg border border-gray-200 bg-white p-6 transition-all hover:border-ecpg-orange hover:shadow-lg">
                                    <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-gray-400">{{ $policy->category }}</p>
                                    <h3 class="mt-3 text-base font-semibold leading-snug text-ecpg-navy group-hover:text-ecpg-orange transition-colors">
                                        {{ $policy->title }}
                                    </h3>
                                    @if ($policy->intro)
                                        <p class="mt-2 flex-1 text-sm leading-relaxed text-gray-600">{{ \Illuminate\Support\Str::limit($policy->intro, 110) }}</p>
                                    @endif
                                    <div class="mt-4 flex items-center justify-between">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-ecpg-orange">
                                            Read policy <x-site.icon name="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" />
                                        </span>
                                        @if ($policy->last_reviewed_at)
                                            <span class="text-[10px] text-gray-400">Updated {{ $policy->last_reviewed_at->format('d M Y') }}</span>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="reveal mt-16 rounded-lg border border-dashed border-gray-300 bg-gray-50 px-6 py-5">
                    <p class="text-xs leading-relaxed text-gray-500">
                        <strong class="text-ecpg-navy">Corporate legal review:</strong>
                        the policies in this center are maintained for transparency and are reviewed as the
                        ECPG GLOBAL initiative develops. Questions may be directed to
                        <a href="mailto:info@ecpgglobal.com" class="font-medium text-ecpg-orange hover:underline">info@ecpgglobal.com</a>.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <x-site.footer />
</x-site-layout>
