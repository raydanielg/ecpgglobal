@props(['title', 'subtitle' => null, 'breadcrumb' => null])

<section class="relative overflow-hidden bg-ecpg-navy pt-40 pb-20 lg:pt-44 lg:pb-24">
    <div class="absolute inset-0">
        <img src="{{ asset('brand/hero-terminal.jpg') }}" alt="" class="h-full w-full object-cover opacity-15" loading="lazy">
        <div class="absolute inset-0 bg-gradient-to-b from-ecpg-navy/60 to-ecpg-navy"></div>
    </div>
    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-white/50" aria-label="Breadcrumb">
            <a href="/" class="hover:text-ecpg-orange transition-colors">Home</a>
            <span>/</span>
            <span class="text-white/80">{{ $breadcrumb ?? $title }}</span>
        </nav>
        <h1 class="mt-5 max-w-3xl text-4xl font-medium leading-tight tracking-tight text-white sm:text-5xl">
            {{ $title }}
        </h1>
        @if ($subtitle)
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/70 sm:text-lg">{{ $subtitle }}</p>
        @endif
    </div>
</section>
