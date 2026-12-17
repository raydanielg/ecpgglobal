@php
$pillars = [
    [
        'icon' => 'warehouse',
        'slug' => 'infrastructure-development',
        'num' => '01',
        'title' => 'Infrastructure Development',
        'text' => 'We develop new specialized gateways and upgrade existing airport, collection and processing infrastructure, combining facility improvements, equipment and digital systems to receive, process, sort and dispatch e-commerce, courier and postal shipments with qualified partners.',
    ],
    [
        'icon' => 'layers',
        'slug' => 'gateway-operations-management',
        'num' => '02',
        'title' => 'Gateway Operations & Management',
        'text' => 'We coordinate receiving, documented handovers, screening, sorting, labelling, processing and onward dispatch through approved gateway operations and value-added services.',
    ],
    [
        'icon' => 'boxes',
        'slug' => 'international-collection-consolidation',
        'num' => '03',
        'title' => 'International Collection & Consolidation',
        'text' => 'We develop and connect collection hubs at both ends of a trade corridor. They receive, register and consolidate outbound shipments and support inbound processing and onward handover through authorized carriers and delivery partners.',
    ],
    [
        'icon' => 'cpu',
        'slug' => 'digital-trade-infrastructure',
        'num' => '04',
        'title' => 'Digital Trade Infrastructure',
        'text' => 'We connect marketplaces, suppliers, logistics companies and authorized clearing and forwarding providers through secure partner discovery, documentation, shipment visibility and operational workflows, as systems are approved and activated.',
    ],
];

$ecosystem = [
    ['label' => 'Marketplaces & sellers', 'pos' => 'top'],
    ['label' => 'Sea, rail & road partners', 'pos' => 'side'],
    ['label' => 'Airlines & air cargo', 'pos' => 'side'],
    ['label' => 'Origin hubs & consolidators', 'pos' => 'side'],
    ['label' => 'Logistics & courier firms', 'pos' => 'side'],
    ['label' => 'Authorities & airports', 'pos' => 'side'],
    ['label' => 'Postal & delivery', 'pos' => 'side'],
    ['label' => 'B2B & B2C customers', 'pos' => 'bottom'],
];
@endphp

<x-site-layout title="Our Business | ECPG GLOBAL" description="Four business pillars: infrastructure development, gateway operations and management, international collection and consolidation, and digital trade infrastructure.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Our Business"
            subtitle="Four business pillars — from infrastructure development to operational management, origin connectivity and digital coordination."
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
            </div>
        </section>

        <section id="ecosystem" class="scroll-mt-24 bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">The gateway ecosystem</p>
                <h2 class="mt-4 max-w-3xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    ECPG connects distinct stakeholders while preserving their roles.
                </h2>

                <div class="reveal mt-12 rounded-lg bg-ecpg-navy p-8 text-white lg:p-12" role="img" aria-label="Conceptual ecosystem: ECPG GLOBAL physical gateways and digital systems connect marketplaces, origin hubs, carriers, authorities, logistics firms, postal operators and B2B and B2C customers through shared infrastructure.">
                    <div class="grid gap-4 text-center sm:grid-cols-3">
                        <div class="rounded-md border border-white/10 bg-white/5 p-4 text-xs font-semibold uppercase tracking-[0.12em] text-white/70">Marketplaces &amp; sellers</div>
                        <div class="rounded-md border border-white/10 bg-white/5 p-4 text-xs font-semibold uppercase tracking-[0.12em] text-white/70">Origin hubs &amp; consolidators</div>
                        <div class="rounded-md border border-white/10 bg-white/5 p-4 text-xs font-semibold uppercase tracking-[0.12em] text-white/70">Airlines &amp; air cargo</div>

                        <div class="rounded-md border border-white/10 bg-white/5 p-4 text-xs font-semibold uppercase tracking-[0.12em] text-white/70">Sea, rail &amp; road partners</div>
                        <div class="rounded-md border-2 border-ecpg-orange bg-ecpg-orange/10 p-4">
                            <p class="text-sm font-bold text-white">ECPG GLOBAL</p>
                            <p class="mt-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-ecpg-orange">Physical gateways + digital systems</p>
                            <p class="mt-1 text-[10px] text-white/50">Shared infrastructure</p>
                        </div>
                        <div class="rounded-md border border-white/10 bg-white/5 p-4 text-xs font-semibold uppercase tracking-[0.12em] text-white/70">Logistics &amp; courier firms</div>

                        <div class="rounded-md border border-white/10 bg-white/5 p-4 text-xs font-semibold uppercase tracking-[0.12em] text-white/70">Authorities &amp; airports</div>
                        <div class="rounded-md border border-white/10 bg-white/5 p-4 text-xs font-semibold uppercase tracking-[0.12em] text-white/70">Postal &amp; delivery</div>
                        <div class="rounded-md border border-white/10 bg-white/5 p-4 text-xs font-semibold uppercase tracking-[0.12em] text-white/70">B2B &amp; B2C customers</div>
                    </div>
                </div>
                <p class="mt-4 text-xs leading-relaxed text-gray-500">
                    Conceptual diagram — it does not claim live integrations.
                </p>
            </div>
        </section>

        <x-site.cta />
    </main>

    <x-site.footer />
</x-site-layout>
