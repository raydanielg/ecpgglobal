<section class="bg-white pb-24 lg:pb-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="overflow-hidden rounded-lg bg-ecpg-navy text-white lg:grid lg:grid-cols-2">
            <div class="p-8 lg:p-12">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Global Network &amp; Partnerships</p>
                <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight sm:text-4xl">
                    Starting in Tanzania. Reaching the World.
                </h2>
                <p class="mt-4 inline-flex rounded-full bg-ecpg-orange/15 px-3 py-1 text-xs font-semibold uppercase tracking-[0.12em] text-ecpg-orange">
                    Dar es Salaam Flagship Gateway
                </p>
                <p class="mt-4 text-sm leading-relaxed text-white/70">
                    The Dar es Salaam flagship forms the foundation of a specialized gateway network —
                    future African gateways and international collection hubs evaluated against
                    trade demand, approved partnerships and operational readiness.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="/network" class="inline-flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-6 py-3 text-sm font-semibold text-white hover:bg-ecpg-orange-dark">
                        Explore Our Network
                        <x-site.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="/opportunities" class="inline-flex items-center justify-center gap-2 rounded-md border border-white/25 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10">
                        Partner With Us
                    </a>
                </div>
            </div>
            <div class="relative min-h-72">
                <img src="{{ \App\Support\Media::src('infrastructure.concept') }}" alt="{{ \App\Support\Media::alt('infrastructure.concept') }}" width="{{ \App\Support\Media::get('infrastructure.concept')['width'] }}" height="{{ \App\Support\Media::get('infrastructure.concept')['height'] }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                <span class="absolute left-4 top-4 rounded-full bg-ecpg-navy/90 px-3 py-1 font-mono text-[10px] uppercase tracking-[0.14em] text-white">Development concept</span>
            </div>
        </div>
    </div>
</section>
