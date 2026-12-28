@php
$audiences = [
    [
        'icon' => 'plane',
        'slug' => 'airlines-ground-handlers',
        'title' => 'Airlines & Ground Handlers',
        'text' => 'Coordinate eligible shipment handovers and gateway processing through agreed operational arrangements.',
    ],
    [
        'icon' => 'mail',
        'slug' => 'postal-ems-operators',
        'title' => 'Postal & EMS Operators',
        'text' => 'Connect postal and express mail flows with structured parcel processing and onward coordination.',
    ],
    [
        'icon' => 'zap',
        'slug' => 'courier-express-operators',
        'title' => 'Courier & Express Operators',
        'text' => 'Access gateway processing and shipment handover services that support cross-border parcel networks.',
    ],
    [
        'icon' => 'shopping-bag',
        'slug' => 'ecommerce-platforms-sellers',
        'title' => 'E-Commerce Platforms & Online Sellers',
        'text' => 'Connect cross-border orders with gateway processing, consolidation and delivery coordination.',
    ],
    [
        'icon' => 'truck',
        'slug' => 'freight-forwarders-logistics',
        'title' => 'Freight Forwarders & Logistics Companies',
        'text' => 'Access eligible collection, consolidation and gateway infrastructure services while retaining your own customer relationships.',
    ],
    [
        'icon' => 'user',
        'slug' => 'individual-cargo-agents',
        'title' => 'Individual Cargo Agents',
        'text' => 'Eligible independent cargo agents can apply for registered access to gateway services in accordance with country-specific requirements.',
        'cta' => 'Register as a Cargo Agent',
        'cta_url' => '/partnerships/cargo-agents',
    ],
    [
        'icon' => 'landmark',
        'slug' => 'airport-authorities-institutions',
        'title' => 'Airport Authorities & Public Institutions',
        'text' => 'Explore opportunities in specialized gateway infrastructure, operational coordination and digital connectivity.',
        'cta' => 'Partner With Us',
        'cta_url' => '/partnerships#partnership-enquiry',
    ],
];
@endphp

<x-site-layout title="Industries We Serve | ECPG GLOBAL" description="Gateway services for airlines, postal operators, couriers, online sellers, logistics companies, independent cargo agents and institutions.">
    <x-site.navbar />

    <main id="main-content">
        <x-site.page-hero
            title="Built Around the Needs of Trade"
            subtitle="Our gateway services are designed for businesses and institutions involved in the movement of goods across borders."
        />

        <section id="audiences" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($audiences as $audience)
                        <article id="{{ $audience['slug'] }}" class="reveal flex h-full scroll-mt-28 flex-col rounded-lg border border-gray-200 bg-white p-6 transition-all hover:border-ecpg-orange hover:shadow-md">
                            <x-site.icon :name="$audience['icon']" class="h-8 w-8 text-ecpg-orange" />
                            <h2 class="mt-5 text-base font-semibold leading-snug text-ecpg-navy">{{ $audience['title'] }}</h2>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-gray-600">{{ $audience['text'] }}</p>
                            @if (! empty($audience['cta']))
                                <a href="{{ $audience['cta_url'] }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-ecpg-orange hover:text-ecpg-orange-dark">
                                    {{ $audience['cta'] }}
                                    <x-site.icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            @endif
                        </article>
                    @endforeach
                </div>

                <div class="mt-12 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('portal') }}" class="inline-flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-ecpg-orange-dark">
                        Access Service Portal
                        <x-site.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="/partnerships#partnership-enquiry" class="inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 px-7 py-3.5 text-sm font-semibold text-ecpg-navy transition-colors hover:border-ecpg-orange hover:text-ecpg-orange">
                        Partner With Us
                    </a>
                </div>
            </div>
        </section>

        <x-site.cta />
    </main>

    <x-site.footer />
</x-site-layout>
