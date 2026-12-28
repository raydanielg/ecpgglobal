@php
$pillars = [
    [
        'icon' => 'warehouse',
        'slug' => 'infrastructure-development',
        'title' => 'Infrastructure Development',
        'text' => 'Developing specialized gateway facilities for e-commerce, courier and postal networks.',
    ],
    [
        'icon' => 'layers',
        'slug' => 'gateway-operations-management',
        'title' => 'Gateway Operations & Management',
        'text' => 'Coordinating receiving, sorting, processing and onward dispatch.',
    ],
    [
        'icon' => 'boxes',
        'slug' => 'international-collection-consolidation',
        'title' => 'International Collection & Consolidation',
        'text' => 'Connecting origin collection points, consolidation services and partner networks.',
    ],
    [
        'icon' => 'cpu',
        'slug' => 'digital-trade-infrastructure',
        'title' => 'Digital Trade Infrastructure',
        'text' => 'Enabling structured shipment information and digital coordination.',
    ],
];
@endphp

<section class="bg-gray-50 py-20 lg:py-28">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Our Business</p>
        <h2 class="mt-4 max-w-3xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
            We develop, operate and connect the infrastructure that supports cross-border trade.
        </h2>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($pillars as $pillar)
                <article class="reveal flex h-full flex-col rounded-lg border border-gray-200 bg-white p-6 transition-all hover:border-ecpg-orange hover:shadow-md">
                    <x-site.icon :name="$pillar['icon']" class="h-8 w-8 text-ecpg-orange" />
                    <h3 class="mt-5 text-base font-semibold leading-snug text-ecpg-navy">{{ $pillar['title'] }}</h3>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-gray-600">{{ $pillar['text'] }}</p>
                    <a href="/business#{{ $pillar['slug'] }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-ecpg-orange hover:text-ecpg-orange-dark">
                        Learn More
                        <x-site.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>
