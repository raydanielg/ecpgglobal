@php
$categories = [
    ['icon' => 'building', 'label' => 'Airport Authorities and Operators'],
    ['icon' => 'plane', 'label' => 'Airlines and Cargo Operators'],
    ['icon' => 'package', 'label' => 'International Ground Handling Companies'],
    ['icon' => 'mail', 'label' => 'Postal and Courier Operators'],
    ['icon' => 'shopping-bag', 'label' => 'Global E-Commerce Platforms'],
    ['icon' => 'warehouse', 'label' => 'Logistics and Fulfilment Companies'],
    ['icon' => 'cpu', 'label' => 'Technology and Automation Providers'],
    ['icon' => 'factory', 'label' => 'Equipment Manufacturers'],
    ['icon' => 'landmark', 'label' => 'Financial Institutions'],
    ['icon' => 'trending-up', 'label' => 'Infrastructure Investors'],
];
@endphp

<section id="partnerships" class="scroll-mt-24 bg-gray-50 py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Partnerships</p>
            <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                Building Global Partnerships.
            </h2>
            <p class="mt-4 text-base leading-relaxed text-gray-600">
                ECPG GLOBAL welcomes strategic collaboration with organisations committed
                to advancing international trade connectivity and logistics infrastructure.
            </p>
        </div>

        <div class="mt-14 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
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
                href="#contact"
                class="inline-flex items-center gap-2 rounded-md bg-ecpg-navy px-8 py-3.5 text-sm font-semibold text-white hover:bg-ecpg-navy-light transition-colors"
            >
                Become a Strategic Partner
                <x-site.icon name="arrow-right" class="w-4 h-4 text-ecpg-orange" />
            </a>
        </div>
    </div>
</section>
