<section id="home" class="relative flex min-h-svh items-center overflow-hidden bg-ecpg-navy">
    {{-- Visual — gateway terminal concept illustration --}}
    <div class="absolute inset-0">
        <img
            src="{{ asset('ECPG_GLOBAL_Gateway_Services_Concept.png') }}"
            alt="Concept illustration of an ECPG GLOBAL parcel gateway terminal"
            width="1672"
            height="941"
            class="h-full w-full object-cover"
            fetchpriority="high"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-ecpg-navy via-ecpg-navy/85 to-ecpg-navy/25"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-ecpg-navy/80 via-transparent to-ecpg-navy/40"></div>
    </div>
    <p class="absolute bottom-3 right-4 z-10 text-[10px] font-medium uppercase tracking-[0.14em] text-white/50">
        Concept illustration
    </p>

    <div class="relative z-10 mx-auto w-full min-w-0 max-w-7xl px-6 pt-32 pb-24 lg:px-8 lg:pt-36 lg:pb-28">
        <div class="max-w-2xl">
            <h1 class="text-4xl font-semibold uppercase leading-[1.05] tracking-tight text-white sm:text-5xl lg:text-6xl">
                E-Commerce, Courier &amp; Postal Mail <span class="text-ecpg-orange">Gateway</span>
            </h1>

            <p class="mt-6 max-w-xl text-lg font-medium leading-relaxed text-white/85 sm:text-xl">
                Simplifying Cross-Border Trade.
            </p>

            <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:gap-4">
                <a
                    href="#gateway-services"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-7 py-3.5 text-sm font-semibold text-white shadow-lg hover:bg-ecpg-orange-dark transition-colors"
                >
                    Explore Gateway Services
                </a>
                <a
                    href="{{ route('portal') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-md border border-white/30 px-7 py-3.5 text-sm font-semibold text-white hover:bg-white/10 transition-colors"
                >
                    Access Service Portal
                    <x-site.icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>
        </div>
    </div>
</section>
