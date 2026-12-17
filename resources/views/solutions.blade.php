@php
$sectors = [
    [
        'icon' => 'shopping-bag',
        'slug' => 'cross-border-ecommerce',
        'img' => 'solutions.03',
        'title' => 'Cross-Border E-Commerce',
        'text' => 'Marketplace and seller parcels: coordinated origin collection, consolidated shipment flows, fulfilment handovers and returns support where approved.',
    ],
    [
        'icon' => 'zap',
        'slug' => 'courier-express',
        'img' => 'solutions.04',
        'title' => 'Courier & Express',
        'text' => 'Time-sensitive parcels and documents: prioritized processing, documented handovers, shipment visibility and prompt onward dispatch, according to agreed service scope.',
    ],
    [
        'icon' => 'mail',
        'slug' => 'postal-ems-integration',
        'img' => 'solutions.05',
        'title' => 'Postal Mail & EMS',
        'text' => 'Postal and express mail: documented handling, mail sorting and authorized handover to designated postal and delivery operators.',
    ],
];

$challenges = [
    ['challenge' => 'Fragmented logistics and handovers', 'response' => 'Integrated origin, carrier, gateway and onward-delivery connectivity.'],
    ['challenge' => 'Limited infrastructure access', 'response' => 'Shared gateway services and qualified partner networks.'],
    ['challenge' => 'Manual or disconnected data', 'response' => 'Digital documentation and shipment coordination.'],
    ['challenge' => 'Barriers to African exports', 'response' => 'Two-way import and export connectivity and future corridors.'],
];
@endphp

<x-site-layout title="Industries We Serve | ECPG GLOBAL" description="ECPG GLOBAL serves cross-border e-commerce, courier and express, and postal mail and EMS through shared specialized gateway infrastructure.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Industries We Serve"
            subtitle="Three distinct shipment categories, each with its own processing and service requirements."
        />

        <section id="sectors" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-3">
                    @foreach ($sectors as $i => $sector)
                        @php $img = \App\Support\Media::get($sector['img']); @endphp
                        <article id="{{ $sector['slug'] }}" class="reveal scroll-mt-28 overflow-hidden rounded-lg border border-gray-200 bg-white transition-all hover:border-ecpg-orange hover:shadow-lg">
                            <div class="relative">
                                <img src="{{ $img['src'] }}" alt="{{ $img['alt'] }}" width="{{ $img['width'] }}" height="{{ $img['height'] }}" class="aspect-video w-full object-cover" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                                <span class="absolute left-4 top-4 rounded-full bg-ecpg-navy/90 px-3 py-1 font-mono text-[10px] tracking-[0.14em] text-white">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="p-6">
                                <x-site.icon :name="$sector['icon']" class="h-7 w-7 text-ecpg-orange" />
                                <h2 class="mt-4 text-lg font-semibold leading-snug text-ecpg-navy">{{ $sector['title'] }}</h2>
                                <p class="mt-3 text-sm leading-relaxed text-gray-600">{{ $sector['text'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="what-we-solve" class="scroll-mt-24 bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">What we help solve</p>
                <h2 class="mt-4 max-w-3xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    Practical responses to cross-border trade barriers.
                </h2>

                <div class="mt-12 overflow-hidden rounded-lg border border-gray-200 bg-white">
                    <div class="hidden grid-cols-2 border-b border-gray-200 bg-gray-50 px-6 py-4 sm:grid">
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.16em] text-gray-400">Trade challenge</p>
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.16em] text-gray-400">ECPG response</p>
                    </div>
                    @foreach ($challenges as $row)
                        <div class="reveal grid gap-2 border-b border-gray-100 px-6 py-5 last:border-b-0 sm:grid-cols-2 sm:gap-6">
                            <p class="text-sm font-semibold text-ecpg-navy">{{ $row['challenge'] }}</p>
                            <p class="text-sm leading-relaxed text-gray-600">{{ $row['response'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                    <a href="/contact#service-enquiry" class="inline-flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-7 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-ecpg-orange-dark transition-colors">
                        Access Our Services
                        <x-site.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="/opportunities#contact" class="inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 px-7 py-3.5 text-sm font-semibold text-ecpg-navy transition-colors hover:border-ecpg-orange hover:text-ecpg-orange">
                        Partner With Us
                    </a>
                </div>
            </div>
        </section>

        <x-site.cta />
    </main>

    <x-site.footer />
</x-site-layout>
