@php
$categories = [
    ['icon' => 'warehouse', 'label' => 'Cargo & logistics companies'],
    ['icon' => 'plane', 'label' => 'Airlines & cargo operators'],
    ['icon' => 'shopping-bag', 'label' => 'Marketplaces & sellers'],
    ['icon' => 'mail', 'label' => 'Postal & courier operators'],
    ['icon' => 'building', 'label' => 'Governments & airports'],
    ['icon' => 'trending-up', 'label' => 'Investors & infrastructure partners'],
    ['icon' => 'cpu', 'label' => 'Technology partners'],
    ['icon' => 'package', 'label' => 'End users needing shipment help'],
];
@endphp

<section id="opportunities" class="scroll-mt-24 bg-gray-50 py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Find your opportunity</p>
            <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                One gateway for every stakeholder.
            </h2>
            <p class="mt-4 text-base leading-relaxed text-gray-600">
                Every audience should find a clear route to partnership, institutional engagement or shipment help in two clicks or fewer.
            </p>
        </div>

        <div class="mt-14 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($categories as $cat)
                <div class="group flex flex-col items-center rounded-lg border border-gray-200 bg-white px-4 py-8 text-center transition-all hover:border-ecpg-orange hover:shadow-md">
                    <x-site.icon :name="$cat['icon']" class="w-7 h-7 text-ecpg-navy transition-colors group-hover:text-ecpg-orange" />
                    <p class="mt-4 text-xs font-semibold leading-snug text-ecpg-navy">
                        {{ $cat['label'] }}
                    </p>
                </div>
            @endforeach
        </div>

        <div class="mt-12 text-center">
            <a
                href="/opportunities"
                class="inline-flex items-center gap-2 rounded-md bg-ecpg-navy px-8 py-3.5 text-sm font-semibold text-white hover:bg-ecpg-navy-light transition-colors"
            >
                Explore opportunities
                <x-site.icon name="arrow-right" class="w-4 h-4 text-ecpg-orange" />
            </a>
        </div>
    </div>
</section>
