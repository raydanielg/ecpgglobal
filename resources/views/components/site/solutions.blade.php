@php
$sectors = [
    ['icon' => 'shopping-bag', 'img' => 'solutions.03', 'slug' => 'cross-border-ecommerce', 'title' => 'Cross-Border E-Commerce', 'text' => 'Marketplace and seller parcels: coordinated origin collection, consolidated shipment flows, fulfilment handovers and returns support where approved.'],
    ['icon' => 'zap', 'img' => 'solutions.04', 'slug' => 'courier-express', 'title' => 'Courier & Express', 'text' => 'Time-sensitive parcels and documents: prioritized processing, documented handovers and prompt onward dispatch.'],
    ['icon' => 'mail', 'img' => 'solutions.05', 'slug' => 'postal-ems-integration', 'title' => 'Postal Mail & EMS', 'text' => 'Postal and express mail: documented handling, mail sorting and authorized handover to designated postal and delivery operators.'],
];
@endphp

<section id="industries" class="scroll-mt-24 bg-white py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Industries We Serve</p>
            <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                Three specialized trade sectors.
            </h2>
            <p class="mt-4 text-base leading-relaxed text-gray-600">
                Three distinct shipment categories, each with its own processing and service requirements.
            </p>
        </div>

        <div class="mt-14 grid gap-8 lg:grid-cols-3">
            @foreach ($sectors as $i => $sector)
                @php $img = \App\Support\Media::get($sector['img']); @endphp
                <a href="/solutions#{{ $sector['slug'] }}" class="group block overflow-hidden rounded-lg border border-gray-200 bg-white transition-all hover:border-ecpg-orange hover:shadow-lg">
                    <div class="relative overflow-hidden">
                        <img src="{{ $img['src'] }}" alt="{{ $img['alt'] }}" width="{{ $img['width'] }}" height="{{ $img['height'] }}" class="aspect-video w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                        <span class="absolute left-4 top-4 rounded-full bg-ecpg-navy/90 px-3 py-1 font-mono text-[10px] tracking-[0.14em] text-white">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="p-6">
                        <x-site.icon :name="$sector['icon']" class="h-7 w-7 text-ecpg-orange" />
                        <h3 class="mt-4 text-lg font-semibold leading-snug text-ecpg-navy transition-colors group-hover:text-ecpg-orange">
                            {{ $sector['title'] }}
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-gray-600">
                            {{ $sector['text'] }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-10">
            <a href="/solutions" class="inline-flex items-center gap-2 text-sm font-semibold text-ecpg-orange hover:text-ecpg-orange-dark transition-colors">
                Explore Our Solutions
                <x-site.icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </div>
</section>
