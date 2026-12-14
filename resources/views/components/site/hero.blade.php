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

    <div class="relative z-10 mx-auto w-full max-w-7xl px-6 pt-36 pb-28 lg:px-8">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 font-mono text-[10px] uppercase tracking-[0.14em] text-white/90 backdrop-blur">
                <span class="h-1.5 w-1.5 rounded-full bg-ecpg-orange"></span>
                E-Commerce, Courier and Postal Gateway
            </span>

            <h1 class="mt-8 text-4xl font-medium leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl">
                Building the Future of <span class="text-ecpg-orange">Global Trade</span> Connectivity.
            </h1>

            <p class="mt-5 text-lg font-semibold tracking-wide text-ecpg-orange sm:text-xl">
                Simplify Cross-Border Trade.
            </p>

            <p class="mt-4 max-w-xl text-base leading-relaxed text-white/80 sm:text-lg">
                ECPG GLOBAL is developing an integrated physical and digital gateway
                ecosystem designed to simplify cross-border e-commerce, courier and
                postal logistics, connecting Africa with international markets.
            </p>

            <p class="mt-4 text-sm font-medium uppercase tracking-[0.16em] text-white/70">
                One Gateway. Global Opportunities.
            </p>
            <p class="mt-2 text-sm text-white/60">
                Starting in Tanzania. Connecting Africa. Reaching the World.
            </p>
            <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                <a
                    href="/partnerships#contact"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-7 py-3.5 text-sm font-semibold text-white shadow-lg hover:bg-ecpg-orange-dark transition-colors"
                >
                    Explore Partnership Opportunities
                    <x-site.icon name="arrow-right" class="w-4 h-4" />
                </a>
                <a
                    href="/about"
                    class="inline-flex items-center justify-center gap-2 rounded-md border border-white/30 px-7 py-3.5 text-sm font-semibold text-white hover:bg-white/10 transition-colors"
                >
                    Discover ECPG GLOBAL
                </a>
            </div>
        </div>

        {{-- Positioning indicators --}}
        <div class="mt-16 flex flex-col gap-3 sm:flex-row sm:gap-4">
            <span class="inline-flex items-center gap-2.5 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-medium text-white/80 backdrop-blur">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-ecpg-orange opacity-60"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-ecpg-orange"></span>
                </span>
                Real-Time Trade Connectivity — our developing standard
            </span>
            <span class="inline-flex items-center gap-2.5 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-medium text-white/80 backdrop-blur">
                <x-site.icon name="globe" class="w-3.5 h-3.5 text-ecpg-orange" />
                Global Gateway Vision
            </span>
        </div>
    </div>
</section>
