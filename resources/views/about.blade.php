@php
$approach = [
    ['title' => 'Infrastructure-led', 'text' => 'Develop facilities and operating capabilities suited to the needs of e-commerce, courier and postal trade.'],
    ['title' => 'Country-specific', 'text' => 'Design service models around applicable local regulatory, customs and operational requirements.'],
    ['title' => 'Partner-focused', 'text' => 'Provide fair, structured access and respect each partner\u2019s customer relationships.'],
];
@endphp

<x-site-layout title="About Us | ECPG GLOBAL" description="Learn about ECPG GLOBAL, our infrastructure-led approach, vision and mission for connected cross-border trade.">
    <x-site.navbar />

    <main id="main-content">
        <x-site.page-hero
            title="Connecting Trade Through Infrastructure"
            subtitle="ECPG GLOBAL (E-Commerce Courier Postal Gateway) is a specialized trade infrastructure developer and gateway operator focused on simplifying cross-border trade through integrated physical and digital infrastructure."
        />

        <section id="who-we-are" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto grid max-w-7xl items-center gap-14 px-6 lg:grid-cols-2 lg:gap-20 lg:px-8">
                <div class="reveal">
                    <p class="mt-2 text-base leading-relaxed text-gray-600">
                        We enable businesses, logistics providers and institutions to access
                        structured gateway services and shipment coordination. Our services
                        are available in Dar es Salaam, Tanzania, with expansion to other
                        regions underway.
                    </p>
                    <p class="mt-5 text-base leading-relaxed text-gray-600">
                        Our operating model is designed for international expansion, with
                        country-specific solutions aligned with applicable regulatory,
                        customs and operational requirements.
                    </p>
                </div>
                <div class="reveal overflow-hidden rounded-lg">
                    <img src="{{ asset('brand/airport-apron.jpg') }}" alt="Aerial view of an airport apron with aircraft" class="aspect-[4/3] w-full object-cover" loading="lazy">
                </div>
            </div>
        </section>

        <section id="purpose" class="scroll-mt-24 bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="reveal rounded-lg border border-gray-200 bg-white p-8">
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Our Vision</p>
                        <p class="mt-4 text-base leading-relaxed text-ecpg-navy">
                            To build a connected global gateway network that makes cross-border
                            trade more accessible, efficient and transparent.
                        </p>
                    </div>
                    <div class="reveal rounded-lg border border-gray-200 bg-white p-8">
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Our Mission</p>
                        <p class="mt-4 text-base leading-relaxed text-ecpg-navy">
                            To simplify the movement of goods across borders through specialized
                            gateway infrastructure, digital coordination and responsible partnerships.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="approach" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Our Approach</p>
                <h2 class="mt-4 max-w-2xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    Principles that guide every engagement.
                </h2>

                <div class="mt-12 grid gap-5 sm:grid-cols-3">
                    @foreach ($approach as $item)
                        <div class="reveal rounded-lg border border-gray-200 bg-gray-50 p-7">
                            <h3 class="text-base font-semibold text-ecpg-navy">{{ $item['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $item['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="corporate-foundation" class="scroll-mt-24 bg-gray-50 py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="reveal flex flex-col items-start justify-between gap-6 rounded-lg border border-gray-200 bg-white p-8 sm:flex-row sm:items-center">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Corporate Foundation</p>
                        <p class="mt-3 text-base leading-relaxed text-ecpg-navy">
                            ECPG GLOBAL is a project and brand of Xerin Group Limited.
                        </p>
                    </div>
                    <a href="https://www.xeringroup.com" target="_blank" rel="noopener" class="inline-flex shrink-0 items-center gap-2 rounded-md border border-ecpg-navy px-6 py-3 text-sm font-semibold text-ecpg-navy transition-colors hover:bg-ecpg-navy hover:text-white">
                        Learn About Xerin Group
                        <x-site.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </section>

        <x-site.cta />
    </main>

    <x-site.footer />
</x-site-layout>
