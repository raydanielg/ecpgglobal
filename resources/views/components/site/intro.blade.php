@php
$audiences = [
    'Airlines & ground handlers',
    'Postal & EMS operators',
    'Courier & express operators',
    'E-commerce businesses',
    'Logistics providers',
    'Individual Cargo Agents',
    'Public institutions',
];
@endphp

<section class="bg-white py-20 lg:py-28">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Who We Serve</p>
                <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    Built around the needs of trade.
                </h2>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-gray-600">
                    Airlines, ground handlers, postal and courier operators, e-commerce
                    businesses, logistics providers, Individual Cargo Agents and public institutions.
                </p>
                <a href="/solutions" class="mt-8 inline-flex items-center gap-2 rounded-md bg-ecpg-navy px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-ecpg-navy-light">
                    Explore Industries
                    <x-site.icon name="arrow-right" class="h-4 w-4 text-ecpg-orange" />
                </a>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($audiences as $audience)
                    <div class="reveal flex items-center gap-3 rounded-md border border-gray-200 bg-gray-50 px-4 py-3.5">
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-ecpg-orange"></span>
                        <span class="text-sm font-medium text-ecpg-navy">{{ $audience }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
