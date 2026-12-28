@php
$capabilities = [
    [
        'icon' => 'package',
        'title' => 'Receiving & Processing',
        'text' => 'Structured shipment receiving, sorting, labelling and handover within the applicable operational arrangements.',
    ],
    [
        'icon' => 'arrow-down-up',
        'title' => 'Import & Export Connectivity',
        'text' => 'Gateway processes designed to connect inbound and outbound cargo flows with eligible service networks.',
    ],
    [
        'icon' => 'cpu',
        'title' => 'Digital Coordination',
        'text' => 'Information and documentation workflows that support operational visibility and authorized handovers.',
    ],
];
@endphp

<x-site-layout title="Infrastructure | ECPG GLOBAL" description="Discover ECPG GLOBAL's gateway infrastructure approach, current Dar es Salaam services and planned infrastructure development.">
    <x-site.navbar />

    <main id="main-content">
        <x-site.page-hero
            title="Purpose-Built Gateway Infrastructure"
            subtitle="We focus on developing and operating specialized infrastructure that supports the movement of e-commerce, courier and postal shipments."
        />

        {{-- Dar es Salaam — operating market --}}
        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-2">
                    <div class="reveal">
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Dar es Salaam, Tanzania</p>
                        <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                            Gateway services are available in Dar es Salaam.
                        </h2>
                        <p class="mt-5 text-base leading-relaxed text-gray-600">
                            The development of specialized airport gateway facilities and future
                            equipment upgrades forms part of our wider infrastructure strategy.
                        </p>
                    </div>
                    <div class="reveal overflow-hidden rounded-lg">
                        <img src="{{ \App\Support\Media::src('infrastructure.concept') }}" alt="{{ \App\Support\Media::alt('infrastructure.concept') }}" class="aspect-[4/3] w-full object-cover" loading="lazy">
                    </div>
                </div>
            </div>
        </section>

        {{-- Capabilities --}}
        <section class="bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Infrastructure Capabilities</p>
                <div class="mt-10 grid gap-5 sm:grid-cols-3">
                    @foreach ($capabilities as $cap)
                        <article class="reveal rounded-lg border border-gray-200 bg-white p-7">
                            <x-site.icon :name="$cap['icon']" class="h-8 w-8 text-ecpg-orange" />
                            <h3 class="mt-5 text-base font-semibold text-ecpg-navy">{{ $cap['title'] }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-gray-600">{{ $cap['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Future development --}}
        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="reveal max-w-3xl">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Future Development</p>
                    <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                        Planned development, clearly separated from current operations.
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-gray-600">
                        Our infrastructure roadmap includes expanded processing capacity, modern
                        handling equipment and digital systems, subject to confirmed development
                        milestones, applicable approvals and operational readiness.
                    </p>
                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="/business#gateway-services" class="inline-flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-ecpg-orange-dark">
                            Access Gateway Services
                            <x-site.icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="/partnerships?stakeholder={{ urlencode('Institutional / Infrastructure') }}#partnership-enquiry" class="inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 px-7 py-3.5 text-sm font-semibold text-ecpg-navy transition-colors hover:border-ecpg-orange hover:text-ecpg-orange">
                            Discuss Infrastructure Partnerships
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <x-site.footer />
</x-site-layout>
