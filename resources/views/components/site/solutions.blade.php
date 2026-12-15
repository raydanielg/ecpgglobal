@php
$sectors = [
    ['icon' => 'shopping-bag', 'img' => 'solutions.03', 'slug' => 'cross-border-ecommerce', 'title' => 'Cross-Border E-Commerce', 'text' => 'Marketplace and seller parcels connected to origin hubs, gateway processing and authorized delivery networks.'],
    ['icon' => 'zap', 'img' => 'solutions.04', 'slug' => 'courier-express', 'title' => 'Courier & Express', 'text' => 'Documented handovers, sorting, visibility and coordinated dispatch for time-sensitive courier flows.'],
    ['icon' => 'mail', 'img' => 'solutions.05', 'slug' => 'postal-ems-integration', 'title' => 'Postal Mail & EMS', 'text' => 'Postal and EMS flows using shared processing infrastructure and authorized onward delivery partners.'],
];
@endphp

<section id="solutions" class="scroll-mt-24 bg-white py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Three core trade sectors</p>
            <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                Built for e-commerce, courier and postal flows.
            </h2>
            <p class="mt-4 text-base leading-relaxed text-gray-600">
                The sectors use the same shared gateway pillars rather than separate, unrelated freight services.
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
    </div>
</section>
