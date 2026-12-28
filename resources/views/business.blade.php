@php
$pillars = [
    [
        'icon' => 'warehouse',
        'slug' => 'infrastructure-development',
        'num' => '01',
        'title' => 'Infrastructure Development',
        'text' => 'We develop and modernize specialized gateway infrastructure for e-commerce, courier and postal networks. Our approach focuses on facilities designed for structured receiving, processing, storage and dispatch, with development aligned to local requirements.',
    ],
    [
        'icon' => 'layers',
        'slug' => 'gateway-operations-management',
        'num' => '02',
        'title' => 'Gateway Operations & Management',
        'text' => 'We manage gateway operations that support organized shipment receiving, sorting, labelling, processing and onward handover. Our focus is on operational coordination and transparent service responsibilities.',
    ],
    [
        'icon' => 'boxes',
        'slug' => 'international-collection-consolidation',
        'num' => '03',
        'title' => 'International Collection & Consolidation',
        'text' => 'We connect international collection points, consolidation services and logistics networks to help businesses move shipments between markets. Connections and service availability depend on the route and agreed operating arrangements.',
    ],
    [
        'icon' => 'cpu',
        'slug' => 'digital-trade-infrastructure',
        'num' => '04',
        'title' => 'Digital Trade Infrastructure',
        'text' => 'We enable shipment information, documentation coordination, service visibility and stakeholder connectivity through digital workflows suited to each market.',
    ],
];
@endphp

<x-site-layout title="Our Business | ECPG GLOBAL" description="Explore our four business pillars: infrastructure development, gateway operations, international consolidation and digital trade infrastructure.">
    <x-site.navbar />

    <main id="main-content">
        <x-site.page-hero
            title="Infrastructure That Connects Trade"
            subtitle="Our business brings together physical gateway development, operational services, international shipment connections and digital trade infrastructure."
        />

        <section id="pillars" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid gap-6 md:grid-cols-2">
                    @foreach ($pillars as $pillar)
                        <article id="{{ $pillar['slug'] }}" class="reveal scroll-mt-28 rounded-lg border border-gray-200 bg-white p-8">
                            <div class="flex items-start justify-between gap-4">
                                <x-site.icon :name="$pillar['icon']" class="h-8 w-8 shrink-0 text-ecpg-orange" />
                                <span class="font-mono text-xs font-semibold tracking-[0.18em] text-gray-300">{{ $pillar['num'] }}</span>
                            </div>
                            <h2 class="mt-5 text-xl font-semibold text-ecpg-navy">{{ $pillar['title'] }}</h2>
                            <p class="mt-3 text-sm leading-relaxed text-gray-600">{{ $pillar['text'] }}</p>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                    <a href="#gateway-services" class="inline-flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-ecpg-orange-dark">
                        Explore Gateway Services
                        <x-site.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="/partnerships#partnership-enquiry" class="inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 px-7 py-3.5 text-sm font-semibold text-ecpg-navy transition-colors hover:border-ecpg-orange hover:text-ecpg-orange">
                        Partner With Us
                    </a>
                </div>
            </div>
        </section>

        {{-- Gateway Services — detailed catalogue --}}
        <x-site.service-cards
            id="gateway-services"
            heading="Gateway Services"
            subheading="Choose the service that meets your import, export or shipment coordination requirements. Our service team will confirm the applicable scope, route and terms."
            :detailed="true"
        />

        <x-site.cta />
    </main>

    <x-site.footer />
</x-site-layout>
