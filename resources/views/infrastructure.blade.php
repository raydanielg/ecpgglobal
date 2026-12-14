@php
$concept = 'rounded-full bg-ecpg-orange px-3 py-1 font-mono text-[10px] uppercase tracking-[0.14em] text-white';
@endphp

<x-site-layout title="Gateway Infrastructure | ECPG GLOBAL" description="The physical gateway vision behind ECPG GLOBAL — purpose-designed trade infrastructure at strategic airport locations.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Gateway Infrastructure"
            subtitle="Purpose-designed physical and digital infrastructure for the next generation of cross-border trade."
        />

        {{-- Overview --}}
        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Overview</p>
                    <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                        Developing the Gateway Infrastructure of Tomorrow.
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-gray-600">
                        ECPG GLOBAL is developing a specialised airport gateway concept —
                        combining cargo processing, parcel automation and digital connectivity
                        at strategic aviation locations across Africa and beyond.
                    </p>
                </div>

                {{-- Gallery --}}
                <div class="mt-14 grid gap-6 lg:grid-cols-2">
                    <div class="reveal group relative overflow-hidden rounded-lg">
                        <img src="{{ \App\Support\Media::src('infrastructure.concept') }}" alt="{{ \App\Support\Media::alt('infrastructure.concept') }}" width="{{ \App\Support\Media::get('infrastructure.concept')['width'] }}" height="{{ \App\Support\Media::get('infrastructure.concept')['height'] }}" class="aspect-[16/10] w-full object-cover transition-transform duration-700 group-hover:scale-105" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-ecpg-navy/90 via-ecpg-navy/20 to-transparent"></div>
                        <div class="absolute bottom-0 p-7">
                            <span class="{{ $concept }}">Proposed development concept</span>
                            <h3 class="mt-3 text-lg font-semibold text-white">Proposed ECPG GLOBAL Airport Cargo Terminal — Development Concept.</h3>
                            <p class="mt-1 text-sm text-white/70">Conceptual airport gateway infrastructure — a proposed development, not an operational facility.</p>
                        </div>
                    </div>
                    <div class="reveal group relative overflow-hidden rounded-lg">
                        <img src="{{ asset('brand/runway-aerial.jpg') }}" alt="Airport runway seen from the air" class="aspect-[16/10] w-full object-cover transition-transform duration-700 group-hover:scale-105" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-ecpg-navy/90 via-ecpg-navy/20 to-transparent"></div>
                        <div class="absolute bottom-0 p-7">
                            <span class="{{ $concept }}">Proposed development concept</span>
                            <h3 class="mt-3 text-lg font-semibold text-white">International Logistics Connectivity</h3>
                            <p class="mt-1 text-sm text-white/70">Gateway links to global air corridors and onward distribution networks.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Feature blocks --}}
        <section class="bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @php
                        $features = [
                            ['icon' => 'warehouse', 'title' => 'Cargo Processing Facilities', 'text' => 'Concept designs for specialised parcel and cargo handling areas within the gateway footprint.'],
                            ['icon' => 'building', 'title' => 'Proposed Terminal Concept', 'text' => 'A dedicated gateway terminal concept co-located with airport cargo operations.'],
                            ['icon' => 'cpu', 'title' => 'Digital Infrastructure', 'text' => 'The digital backbone: documentation, clearance data flows and partner system integration.'],
                            ['icon' => 'globe', 'title' => 'Future Gateway Network', 'text' => 'A long-term vision of internationally connected gateways across Africa and beyond.'],
                        ];
                    @endphp
                    @foreach ($features as $f)
                        <div class="reveal rounded-lg border border-gray-200 bg-white p-7">
                            <x-site.icon :name="$f['icon']" class="w-7 h-7 text-ecpg-orange" />
                            <h3 class="mt-4 text-base font-semibold text-ecpg-navy">{{ $f['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $f['text'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="reveal mt-10 rounded-md border border-dashed border-gray-300 bg-white px-6 py-4">
                    <p class="text-xs leading-relaxed text-gray-500">
                        <strong class="text-ecpg-navy">Note:</strong> All infrastructure shown on this page
                        represents proposed development concepts under evaluation. No construction or
                        operational status is implied.
                    </p>
                </div>
            </div>
        </section>

        <x-site.cta />
    </main>

    <x-site.footer />
</x-site-layout>
