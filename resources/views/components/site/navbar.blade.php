@php
$links = [
    ['label' => 'Home', 'href' => '#home'],
    ['label' => 'About Us', 'href' => '#about'],
    ['label' => 'Our Solutions', 'href' => '#solutions'],
    ['label' => 'Our Vision', 'href' => '#vision'],
    ['label' => 'Partnerships', 'href' => '#partnerships'],
    ['label' => 'Contact', 'href' => '#contact'],
];
@endphp

<header id="site-nav" class="fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur transition-shadow duration-300">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
        <a href="#home" class="flex items-center">
            <img src="{{ asset('brand/logo.png') }}" alt="ECPG GLOBAL" class="h-9 w-auto">
        </a>

        <div class="hidden lg:flex lg:items-center lg:gap-8">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" class="text-sm font-medium text-ecpg-navy/80 hover:text-ecpg-orange transition-colors">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>

        <div class="hidden lg:block">
            <a
                href="#contact"
                class="inline-flex items-center gap-2 rounded-md bg-ecpg-orange px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-ecpg-orange-dark transition-colors"
            >
                Explore Partnerships
                <x-site.icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        <button id="nav-menu-btn" type="button" class="lg:hidden -m-2 inline-flex items-center justify-center rounded-md p-2 text-ecpg-navy" aria-label="Toggle navigation">
            <x-site.icon name="menu" class="w-6 h-6" />
        </button>
    </nav>

    {{-- Mobile drawer --}}
    <div id="nav-drawer" class="hidden lg:hidden border-t border-gray-100 bg-white">
        <div class="space-y-1 px-6 py-4">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" class="block rounded-md px-3 py-2.5 text-base font-medium text-ecpg-navy hover:bg-gray-50 hover:text-ecpg-orange">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a
                href="#contact"
                class="mt-3 flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-5 py-3 text-sm font-semibold text-white hover:bg-ecpg-orange-dark"
            >
                Explore Partnerships
                <x-site.icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </div>
</header>
