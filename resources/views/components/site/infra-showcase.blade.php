<section class="bg-white pb-24 lg:pb-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Infrastructure</p>
            <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                Developing the Gateway Infrastructure of Tomorrow.
            </h2>
        </div>

        <div class="mt-14 grid gap-6 lg:grid-cols-3">
            {{-- Feature tile --}}
            <div class="group relative overflow-hidden rounded-lg lg:col-span-2">
                <img src="{{ \App\Support\Media::src('infrastructure.concept') }}" alt="{{ \App\Support\Media::alt('infrastructure.concept') }}" width="{{ \App\Support\Media::get('infrastructure.concept')['width'] }}" height="{{ \App\Support\Media::get('infrastructure.concept')['height'] }}" class="aspect-[16/9] h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" loading="lazy">
                <div class="absolute inset-0 bg-gradient-to-t from-ecpg-navy/90 via-ecpg-navy/20 to-transparent"></div>
                <div class="absolute bottom-0 p-7">
                    <span class="rounded-full bg-ecpg-orange px-3 py-1 font-mono text-[10px] uppercase tracking-[0.14em] text-white">Development Concept</span>
                    <h3 class="mt-3 text-lg font-semibold text-white">Proposed ECPG GLOBAL Airport Cargo Terminal — Development Concept.</h3>
                    <p class="mt-1 text-sm text-white/70">Conceptual infrastructure vision — a proposed development, not an operational facility.</p>
                </div>
            </div>

            <div class="grid gap-6">
                <div class="group relative overflow-hidden rounded-lg">
                    <img src="{{ asset('brand/runway-aerial.jpg') }}" alt="Airport runway from the air" class="aspect-[16/10] h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-ecpg-navy/90 via-ecpg-navy/20 to-transparent"></div>
                    <div class="absolute bottom-0 p-6">
                        <span class="rounded-full bg-ecpg-orange px-3 py-1 font-mono text-[10px] uppercase tracking-[0.14em] text-white">Concept</span>
                        <h3 class="mt-3 text-base font-semibold text-white">Cargo Infrastructure</h3>
                    </div>
                </div>
                <div class="rounded-lg bg-ecpg-navy p-6 text-white">
                    <x-site.icon name="cpu" class="w-6 h-6 text-ecpg-orange" />
                    <h3 class="mt-4 text-base font-semibold">Digital Infrastructure Vision</h3>
                    <p class="mt-2 text-sm text-white/70">A digital gateway layer connecting documentation, clearance and partner systems.</p>
                    <a href="/infrastructure" class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-ecpg-orange hover:text-white transition-colors">
                        Explore Infrastructure <x-site.icon name="arrow-right" class="w-4 h-4" />
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
