@php
$links = [
    ['label' => 'About Us', 'href' => '/about', 'match' => 'about'],
    ['label' => 'Our Business', 'href' => '/business', 'match' => 'business'],
    ['label' => 'Industries', 'href' => '/solutions', 'match' => 'solutions*'],
    ['label' => 'Infrastructure', 'href' => '/infrastructure', 'match' => 'infrastructure'],
    ['label' => 'Global Network', 'href' => '/network', 'match' => 'network'],
    ['label' => 'Partnerships', 'href' => '/opportunities', 'match' => 'opportunities'],
    ['label' => 'Insights', 'href' => '/insights', 'match' => 'insights*'],
    ['label' => 'Contact', 'href' => '/contact', 'match' => 'contact'],
];
@endphp

<header
    id="site-nav"
    data-transparent="true"
    style="--nav-fg: rgba(255,255,255,.85)"
    class="fixed top-0 inset-x-0 z-50 transition-all duration-300 data-[transparent=true]:bg-transparent data-[transparent=false]:bg-white data-[transparent=false]:shadow-md"
>
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
        <a href="/" class="flex items-center" aria-label="ECPG GLOBAL home">
            <img src="{{ asset('brand/logo-light.png') }}" alt="ECPG GLOBAL — Simplify Cross-Border Trade" class="nav-logo-on-dark h-10 w-auto lg:h-12">
            <img src="{{ asset('brand/logo.png') }}" alt="ECPG GLOBAL — Simplify Cross-Border Trade" class="nav-logo-on-light h-10 w-auto lg:h-12">
        </a>

        <div class="hidden lg:flex lg:items-center lg:gap-5">
            @foreach ($links as $link)
                <a
                    href="{{ $link['href'] }}"
                    class="nav-link text-sm font-medium transition-colors {{ request()->is($link['match']) ? 'active' : '' }} hover:text-ecpg-orange"
                    style="color: var(--nav-fg)"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>

        <div class="hidden lg:block">
            <a
                href="/opportunities#contact"
                class="inline-flex items-center gap-2 rounded-md bg-ecpg-orange px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-ecpg-orange-dark transition-colors"
            >
                Partner With Us
                <x-site.icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        <button
            id="nav-menu-btn"
            type="button"
            class="lg:hidden -m-2 inline-flex items-center justify-center rounded-md p-2"
            style="color: var(--nav-fg, rgba(255,255,255,.9))"
            aria-label="Toggle navigation"
            aria-expanded="false"
            aria-controls="nav-drawer"
        >
            <x-site.icon name="menu" class="w-6 h-6" />
        </button>
    </nav>

    {{-- Mobile drawer --}}
    <div id="nav-drawer" class="hidden lg:hidden border-t border-gray-100 bg-white shadow-lg">
        <div class="space-y-1 px-6 py-4">
            <a
                href="/"
                class="block rounded-md px-3 py-2.5 text-base font-medium {{ request()->is('/') ? 'text-ecpg-orange bg-ecpg-orange/5' : 'text-ecpg-navy' }} hover:bg-gray-50 hover:text-ecpg-orange"
            >
                Home
            </a>
            @foreach ($links as $link)
                <a
                    href="{{ $link['href'] }}"
                    class="block rounded-md px-3 py-2.5 text-base font-medium {{ request()->is($link['match']) ? 'text-ecpg-orange bg-ecpg-orange/5' : 'text-ecpg-navy' }} hover:bg-gray-50 hover:text-ecpg-orange"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a
                href="/opportunities#contact"
                class="mt-3 flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-5 py-3 text-sm font-semibold text-white hover:bg-ecpg-orange-dark"
            >
                Partner With Us
                <x-site.icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </div>
</header>
