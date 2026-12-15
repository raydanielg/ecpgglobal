<section id="about" class="scroll-mt-24 bg-white py-24 lg:py-32">
    <div class="mx-auto grid max-w-7xl items-center gap-14 px-6 lg:grid-cols-2 lg:gap-20 lg:px-8">
        {{-- Image --}}
        <div class="relative">
            <div class="overflow-hidden rounded-lg">
                <img
                    src="{{ asset('brand/airport-apron.jpg') }}"
                    alt="Aerial view of aircraft on an airport cargo apron"
                    class="aspect-[4/3] w-full object-cover"
                    loading="lazy"
                >
            </div>
            <div class="absolute -bottom-6 -right-4 hidden rounded-lg bg-ecpg-orange px-6 py-5 text-white shadow-xl sm:block lg:-right-6">
                <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-white/80">Flagship Gateway</p>
                <p class="mt-1 text-sm font-semibold leading-snug">Julius Nyerere International Airport<br>Dar es Salaam, Tanzania</p>
            </div>
        </div>

        {{-- Copy --}}
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">About ECPG Global</p>
            <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                Connecting Africa to Global Trade.
            </h2>

            <p class="mt-6 text-base leading-relaxed text-gray-600">
                ECPG GLOBAL is not positioned as a cargo carrier or an online shop. It is a specialized physical and digital trade infrastructure institution focused on e-commerce, courier and postal mail flows.
            </p>
            <p class="mt-4 text-base leading-relaxed text-gray-600">
                Its role is to develop, improve and operate gateway infrastructure that enables cargo companies, airlines, marketplaces, postal and courier networks, institutions, investors and end users to connect, collaborate and grow through one coordinated ecosystem.
            </p>

            <div class="mt-8 border-l-4 border-ecpg-orange pl-6">
                <p class="text-lg font-medium leading-relaxed text-ecpg-navy">
                    Our flagship gateway development at Julius Nyerere International Airport,
                    Dar es Salaam, represents the foundation of a long-term vision to develop
                    internationally connected gateway infrastructure across Africa and beyond.
                </p>
            </div>

            <a href="/about" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-ecpg-orange hover:text-ecpg-orange-dark transition-colors">
                Explore About Us
                <x-site.icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </div>
</section>
