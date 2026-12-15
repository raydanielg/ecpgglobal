@php
$pillars = [
    ['icon' => 'warehouse', 'title' => 'Infrastructure Development', 'text' => 'Specialized airport gateway facilities for receiving, sorting, screening and onward dispatch of parcels, courier shipments and postal mail.'],
    ['icon' => 'layers', 'title' => 'Gateway Operations & Management', 'text' => 'Coordinated physical handling, processing, handovers and authorized distribution through transparent gateway operations.'],
    ['icon' => 'boxes', 'title' => 'International Collection & Consolidation', 'text' => 'Strategic origin hubs designed to receive, register and consolidate shipments from international markets.'],
    ['icon' => 'cpu', 'title' => 'Digital Trade Infrastructure', 'text' => 'Interoperable workflows connecting marketplaces, carriers, gateway operators, authorities and delivery providers.'],
];
@endphp

<section id="pillars" class="scroll-mt-24 bg-gray-50 py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Four pillars</p>
            <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                One integrated ecosystem.
            </h2>
            <p class="mt-4 text-base leading-relaxed text-gray-600">
                Each audience connects to the same shared foundation: physical infrastructure, coordinated operations, collection hubs and digital trade systems.
            </p>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($pillars as $pillar)
                <div class="group rounded-lg border border-gray-200 bg-white p-8 transition-colors hover:border-ecpg-orange hover:shadow-md">
                    <x-site.icon :name="$pillar['icon']" class="w-7 h-7 text-ecpg-orange" />
                    <h3 class="mt-5 text-base font-semibold text-ecpg-navy">
                        {{ $pillar['title'] }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        {{ $pillar['text'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
