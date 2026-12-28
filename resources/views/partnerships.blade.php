@php
$categories = [
    [
        'icon' => 'landmark',
        'slug' => 'institutional-infrastructure',
        'title' => 'Institutional & Infrastructure Partners',
        'text' => 'Explore gateway development, institutional coordination and infrastructure opportunities.',
        'type' => 'Institutional / Infrastructure',
    ],
    [
        'icon' => 'plane',
        'slug' => 'airlines-ground-handling',
        'title' => 'Airlines & Ground Handling Partners',
        'text' => 'Explore operational connectivity, eligible handovers and gateway processing arrangements.',
        'type' => 'Airline / Ground Handling',
    ],
    [
        'icon' => 'truck',
        'slug' => 'postal-courier-logistics',
        'title' => 'Postal, Courier & Logistics Partners',
        'text' => 'Coordinate eligible parcel flows, consolidation and onward shipment connections.',
        'type' => 'Postal / Courier / Logistics',
    ],
    [
        'icon' => 'cpu',
        'slug' => 'ecommerce-technology',
        'title' => 'E-Commerce & Technology Partners',
        'text' => 'Explore service integration, digital shipment coordination and trade connectivity.',
        'type' => 'E-Commerce / Technology',
    ],
    [
        'icon' => 'user',
        'slug' => 'individual-cargo-agents',
        'title' => 'Individual Cargo Agents',
        'text' => 'Apply for registered access to eligible gateway services under country-specific requirements.',
        'cta' => 'Register as a Cargo Agent',
        'cta_url' => '/partnerships/cargo-agents',
    ],
];
@endphp

<x-site-layout title="Partnerships | ECPG GLOBAL" description="Explore gateway infrastructure, airline, postal, courier, logistics, technology and Individual Cargo Agent collaboration opportunities.">
    <x-site.navbar />

    <main id="main-content">
        <x-site.page-hero
            title="Building Partnerships That Connect Trade"
            subtitle="We collaborate with qualified organizations and independent cargo agents to support structured access to gateway infrastructure and cross-border shipment coordination."
        />

        <section id="opportunities" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Partnership Opportunities</p>

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($categories as $category)
                        <article id="{{ $category['slug'] }}" class="reveal flex h-full scroll-mt-28 flex-col rounded-lg border border-gray-200 bg-white p-6 transition-all hover:border-ecpg-orange hover:shadow-md">
                            <x-site.icon :name="$category['icon']" class="h-8 w-8 text-ecpg-orange" />
                            <h2 class="mt-5 text-base font-semibold leading-snug text-ecpg-navy">{{ $category['title'] }}</h2>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-gray-600">{{ $category['text'] }}</p>
                            @if (! empty($category['cta']))
                                <a href="{{ $category['cta_url'] }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-ecpg-orange hover:text-ecpg-orange-dark">
                                    {{ $category['cta'] }}
                                    <x-site.icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            @else
                                <a href="?stakeholder={{ urlencode($category['type']) }}#partnership-enquiry" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-ecpg-orange hover:text-ecpg-orange-dark">
                                    Partner With Us
                                    <x-site.icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-gray-50 py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="reveal max-w-3xl">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Our Partnership Principles</p>
                    <p class="mt-4 text-lg leading-relaxed text-ecpg-navy">
                        We value fair and structured access, clear operating responsibilities,
                        confidentiality and respect for each partner&rsquo;s customer relationships.
                    </p>
                </div>
            </div>
        </section>

        <x-site.enquiry-form />
    </main>

    <x-site.footer />
</x-site-layout>
