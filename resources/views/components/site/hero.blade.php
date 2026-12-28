<section id="home" class="relative flex min-h-svh items-center overflow-hidden bg-ecpg-navy">
    {{-- Visual --}}
    <div class="absolute inset-0">
        <picture>
            <source media="(max-width: 640px)" srcset="{{ \App\Support\Media::src('home.hero.mobile') }}">
            <img
                src="{{ \App\Support\Media::src('home.hero') }}"
                alt="{{ \App\Support\Media::alt('home.hero') }}"
                width="{{ \App\Support\Media::get('home.hero')['width'] }}"
                height="{{ \App\Support\Media::get('home.hero')['height'] }}"
                class="h-full w-full object-cover"
                fetchpriority="high"
            >
        </picture>
        <div class="absolute inset-0 bg-gradient-to-r from-ecpg-navy/95 via-ecpg-navy/70 to-ecpg-navy/25"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-ecpg-navy/80 via-transparent to-ecpg-navy/40"></div>
    </div>

    <div class="relative z-10 mx-auto w-full min-w-0 max-w-7xl px-6 pt-32 pb-24 lg:px-8 lg:pt-36 lg:pb-28">
        <div class="max-w-2xl">
            <span class="inline-flex max-w-full items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 font-mono text-[10px] uppercase tracking-[0.14em] text-white/90 backdrop-blur">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-ecpg-orange"></span>
                <span class="min-w-0 leading-snug">ECPG GLOBAL — Simplifying Cross-Border Trade</span>
            </span>

            <h1 class="mt-8 text-4xl font-medium leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl">
                Your Gateway to <span class="text-ecpg-orange">Connected Trade</span>.
            </h1>

            <p class="mt-5 max-w-xl text-base leading-relaxed text-white/80 sm:text-lg">
                ECPG GLOBAL connects e-commerce, courier and postal shipments with gateway
                processing, international shipment connections and onward delivery coordination.
            </p>

            <p class="mt-5 text-sm font-medium uppercase tracking-[0.16em] text-white/60">
                Services are available now in Dar es Salaam, Tanzania, as we expand to other regions.
            </p>

            <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:gap-4">
                <a
                    href="{{ route('portal') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-7 py-3.5 text-sm font-semibold text-white shadow-lg hover:bg-ecpg-orange-dark transition-colors"
                >
                    Access Service Portal
                    <x-site.icon name="arrow-right" class="w-4 h-4" />
                </a>
                <a
                    href="#gateway-services"
                    class="inline-flex items-center justify-center gap-2 rounded-md border border-white/30 px-7 py-3.5 text-sm font-semibold text-white hover:bg-white/10 transition-colors"
                >
                    Explore Gateway Services
                </a>
            </div>
        </div>
    </div>
</section>
