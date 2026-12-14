@php
$reasons = [
    ['icon' => 'globe', 'title' => 'Strategic Location', 'text' => 'Dar es Salaam is a natural gateway between Africa and international markets.'],
    ['icon' => 'layers', 'title' => 'Integrated Approach', 'text' => 'Physical infrastructure, logistics and digital systems developed as one ecosystem.'],
    ['icon' => 'shield', 'title' => 'Long-Term Vision', 'text' => 'An initiative built for lasting trade infrastructure, not short-term transactions.'],
    ['icon' => 'trending-up', 'title' => 'Growth Corridor', 'text' => 'Positioned within one of the fastest-growing trade and e-commerce regions.'],
];

$collab = [
    'Gateway infrastructure co-development',
    'Airline and cargo route connectivity',
    'Postal and courier network integration',
    'E-commerce fulfilment pathways',
    'Technology and automation partnerships',
    'Investment and financing structures',
];
@endphp

<x-site-layout title="Partnerships | ECPG GLOBAL" description="Strategic partnerships, institutional relations and supplier opportunities with the ECPG GLOBAL trade infrastructure initiative.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Building Global Partnerships"
            subtitle="ECPG GLOBAL welcomes strategic collaboration with organisations committed to advancing international trade connectivity and logistics infrastructure."
        />

        {{-- Why collaborate --}}
        <section id="strategic-partnerships" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Why ECPG Global</p>
                <h2 class="mt-4 max-w-2xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    Why Collaborate with ECPG GLOBAL.
                </h2>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($reasons as $r)
                        <div class="reveal rounded-lg border border-gray-200 bg-white p-7 transition-all hover:border-ecpg-orange hover:shadow-md">
                            <x-site.icon :name="$r['icon']" class="w-7 h-7 text-ecpg-orange" />
                            <h3 class="mt-4 text-base font-semibold text-ecpg-navy">{{ $r['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $r['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Categories --}}
        <section id="partner-categories" class="scroll-mt-24 bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Partnership Categories</p>
                <h2 class="mt-4 text-3xl font-medium tracking-tight text-ecpg-navy sm:text-4xl">Who We Partner With.</h2>

                <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach ([
                        ['icon' => 'building', 'label' => 'Airport Authorities'],
                        ['icon' => 'plane', 'label' => 'Airlines'],
                        ['icon' => 'send', 'label' => 'Cargo Operators'],
                        ['icon' => 'package', 'label' => 'Ground Handling Companies'],
                        ['icon' => 'mail', 'label' => 'Postal Operators'],
                        ['icon' => 'zap', 'label' => 'Courier Companies'],
                        ['icon' => 'shopping-bag', 'label' => 'E-Commerce Platforms'],
                        ['icon' => 'warehouse', 'label' => 'Logistics Companies'],
                        ['icon' => 'cpu', 'label' => 'Technology Providers'],
                        ['icon' => 'trending-up', 'label' => 'Infrastructure Investors'],
                    ] as $cat)
                        <div class="reveal group flex flex-col items-center rounded-lg border border-gray-200 bg-white px-4 py-8 text-center transition-all hover:border-ecpg-orange hover:shadow-md">
                            <x-site.icon :name="$cat['icon']" class="w-7 h-7 text-ecpg-navy transition-colors group-hover:text-ecpg-orange" />
                            <p class="mt-4 text-xs font-semibold leading-snug text-ecpg-navy">{{ $cat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Collaboration areas --}}
        <section id="collaboration" class="scroll-mt-24 bg-white py-20 lg:py-24">
            <div class="mx-auto max-w-4xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Collaboration Areas</p>
                <h2 class="mt-4 text-3xl font-medium tracking-tight text-ecpg-navy sm:text-4xl">Strategic Collaboration Areas.</h2>
                <ul class="mt-8 grid gap-3 sm:grid-cols-2">
                    @foreach ($collab as $item)
                        <li class="reveal flex items-center gap-3 rounded-md border border-gray-200 px-5 py-4 text-sm font-medium text-ecpg-navy">
                            <x-site.icon name="check" class="w-5 h-5 shrink-0 text-ecpg-orange" />
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- Supplier & career opportunities --}}
        <section id="opportunities" class="scroll-mt-24 bg-gray-50 py-20 lg:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Opportunities</p>
                <h2 class="mt-4 text-3xl font-medium tracking-tight text-ecpg-navy sm:text-4xl">Work With ECPG GLOBAL.</h2>

                <div class="mt-10 grid gap-6 lg:grid-cols-2">
                    <div class="reveal rounded-lg border border-gray-200 bg-white p-8">
                        <x-site.icon name="package" class="w-8 h-8 text-ecpg-orange" />
                        <h3 class="mt-5 text-xl font-semibold text-ecpg-navy">Supplier Opportunities</h3>
                        <p class="mt-3 text-sm leading-relaxed text-gray-600">
                            As the gateway develops, procurement and supplier engagement opportunities
                            will be announced through our corporate channels. Organisations interested
                            in supplying goods or services to the initiative are invited to register
                            their interest using the enquiry form below.
                        </p>
                    </div>
                    <div class="reveal rounded-lg border border-gray-200 bg-white p-8">
                        <x-site.icon name="trending-up" class="w-8 h-8 text-ecpg-orange" />
                        <h3 class="mt-5 text-xl font-semibold text-ecpg-navy">Careers</h3>
                        <p class="mt-3 text-sm leading-relaxed text-gray-600">
                            Career opportunities across the initiative will be published as the
                            programme grows. Professionals interested in joining the team behind
                            the gateway may submit an expression of interest using the enquiry
                            form below.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <x-site.enquiry-form
            title="Become a Strategic Partner."
            subtitle="Tell us about your organisation and how you would like to collaborate with ECPG GLOBAL."
        />
    </main>

    <x-site.footer />
</x-site-layout>
