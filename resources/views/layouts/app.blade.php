<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="manifest" href="/site.webmanifest">
        <meta name="theme-color" content="#08234F">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        <x-banner />

        @php
        $navGroups = [
            'Overview' => [
                ['label' => 'Dashboard', 'route' => 'dashboard', 'match' => 'dashboard', 'icon' => 'grid'],
                ['label' => 'Analytics', 'route' => 'dashboard.analytics.index', 'match' => 'dashboard.analytics.*', 'icon' => 'trending-up'],
            ],
            'Website' => [
                ['label' => 'Website CMS', 'route' => 'dashboard.pages.index', 'match' => 'dashboard.pages.*', 'icon' => 'globe'],
                ['label' => 'Insights', 'route' => 'dashboard.insights.index', 'match' => 'dashboard.insights.*', 'icon' => 'file-text'],
                ['label' => 'Global Network', 'route' => 'dashboard.network.index', 'match' => 'dashboard.network.*', 'icon' => 'map-pin'],
                ['label' => 'Media Library', 'route' => 'dashboard.media.index', 'match' => 'dashboard.media.*', 'icon' => 'image'],
                ['label' => 'Footer & Nav', 'route' => 'dashboard.footer.edit', 'match' => 'dashboard.footer.*', 'icon' => 'layers'],
            ],
            'Partnership CRM' => [
                ['label' => 'Enquiries', 'route' => 'dashboard.enquiries.index', 'match' => 'dashboard.enquiries.*', 'icon' => 'inbox'],
                ['label' => 'Communications', 'route' => 'dashboard.communications.index', 'match' => 'dashboard.communications.*', 'icon' => 'send'],
            ],
            'Governance' => [
                ['label' => 'Legal & Policies', 'route' => 'dashboard.legal.index', 'match' => 'dashboard.legal.*', 'icon' => 'shield'],
                ['label' => 'SEO & Launch', 'route' => 'dashboard.launch.index', 'match' => 'dashboard.launch.*', 'icon' => 'rocket'],
            ],
            'Administration' => [
                ['label' => 'Users & Roles', 'route' => 'dashboard.users.index', 'match' => 'dashboard.users.*', 'icon' => 'users', 'can' => 'manage-users'],
                ['label' => 'Security Centre', 'route' => 'dashboard.security.index', 'match' => 'dashboard.security.*', 'icon' => 'lock', 'can' => 'view-security'],
                ['label' => 'Audit Logs', 'route' => 'dashboard.audit.index', 'match' => 'dashboard.audit.*', 'icon' => 'history', 'can' => 'view-audit'],
                ['label' => 'Backups', 'route' => 'dashboard.backups.index', 'match' => 'dashboard.backups.*', 'icon' => 'download', 'can' => 'manage-backups'],
                ['label' => 'Settings', 'route' => 'dashboard.settings.index', 'match' => 'dashboard.settings.*', 'icon' => 'settings', 'can' => 'manage-settings'],
            ],
        ];
        @endphp

        <div x-data="{ sidebarOpen: false, collapsed: false }"
            x-init="collapsed = localStorage.getItem('ecpg.sidebar.collapsed') === 'true'"
            class="min-h-screen bg-[#f4f6fa]">
            {{-- Mobile backdrop --}}
            <div x-show="sidebarOpen" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-ecpg-navy/60 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false"></div>

            {{-- Sidebar --}}
            <aside :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full', collapsed ? 'lg:w-20' : 'lg:w-64']"
                class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-gray-200 bg-white transition-all duration-300 ease-in-out lg:translate-x-0">

                {{-- Brand --}}
                <div class="flex h-20 shrink-0 items-center border-b border-gray-100 px-5" :class="collapsed && 'lg:justify-center lg:px-0'">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3" aria-label="ECPG GLOBAL dashboard">
                        <img src="{{ asset('brand/icon-192.png') }}" alt="ECPG GLOBAL" class="h-10 w-10 shrink-0 rounded-lg object-contain">
                        <span class="flex flex-col" :class="collapsed && 'lg:hidden'">
                            <span class="whitespace-nowrap text-sm font-bold tracking-tight text-ecpg-navy">ECPG GLOBAL</span>
                            <span class="whitespace-nowrap font-mono text-[10px] uppercase tracking-[0.18em] text-gray-400">Management Console</span>
                        </span>
                    </a>
                </div>

                {{-- Nav --}}
                <nav class="flex-1 overflow-y-auto px-3 py-5" :class="collapsed && 'lg:px-2'">
                    @foreach ($navGroups as $group => $items)
                        <p class="px-3 {{ ! $loop->first ? 'mt-6' : '' }} font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-gray-400" :class="collapsed && 'lg:hidden'">
                            {{ $group }}
                        </p>
                        @if (! $loop->first)
                            <div class="my-3 hidden border-t border-gray-100" :class="collapsed && 'lg:block'"></div>
                        @endif
                        <ul class="mt-2 space-y-1">
                            @foreach ($items as $item)
                                @if (isset($item['can']) && ! auth()->user()->can($item['can'])) @continue @endif
                                @php $active = request()->routeIs($item['match']); @endphp
                                <li>
                                    <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                                        :class="collapsed && 'lg:justify-center lg:px-0'"
                                        class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-all {{ $active ? 'bg-ecpg-navy text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100 hover:text-ecpg-navy' }}">
                                        <x-site.icon :name="$item['icon']" class="h-4 w-4 shrink-0 {{ $active ? 'text-ecpg-orange' : 'text-gray-400 group-hover:text-ecpg-orange' }}" />
                                        <span class="truncate" :class="collapsed && 'lg:hidden'">{{ $item['label'] }}</span>
                                        @if ($active)
                                            <span class="ml-auto h-1.5 w-1.5 rounded-full bg-ecpg-orange" :class="collapsed && 'lg:hidden'"></span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </nav>

                {{-- Signed-in user --}}
                <div class="shrink-0 border-t border-gray-100 p-4" :class="collapsed && 'lg:px-2'">
                    <div class="flex items-center gap-3 rounded-lg bg-gray-50 px-3 py-3" :class="collapsed && 'lg:justify-center lg:bg-transparent lg:px-0'">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ecpg-navy text-xs font-bold text-white" title="{{ Auth::user()->name }}">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1" :class="collapsed && 'lg:hidden'">
                            <p class="truncate text-xs font-semibold text-ecpg-navy">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] uppercase tracking-wider text-gray-400">{{ Auth::user()->role ?? 'user' }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" :class="collapsed && 'lg:hidden'">
                            @csrf
                            <button type="submit" title="Log out" aria-label="Log out" class="flex h-8 w-8 items-center justify-center rounded-md text-gray-400 transition hover:bg-white hover:text-red-500">
                                <x-site.icon name="log-out" class="h-4 w-4" />
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            {{-- Main column --}}
            <div :class="collapsed ? 'lg:pl-20' : 'lg:pl-64'" class="flex min-h-screen flex-col transition-all duration-300 ease-in-out">
                {{-- Header --}}
                <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center gap-4 border-b border-gray-200 bg-white px-4 sm:px-6 lg:px-8">
                    <button type="button"
                        @click="window.innerWidth < 1024 ? sidebarOpen = true : (collapsed = !collapsed, localStorage.setItem('ecpg.sidebar.collapsed', collapsed))"
                        :aria-label="collapsed ? 'Expand sidebar' : 'Collapse sidebar'"
                        :title="collapsed ? 'Expand sidebar' : 'Collapse sidebar'"
                        class="-ml-1 inline-flex h-9 w-9 items-center justify-center rounded-md text-gray-500 transition hover:bg-gray-100 hover:text-ecpg-navy">
                        <span class="transition-transform duration-300" :class="collapsed && 'rotate-90'">
                            <x-site.icon name="menu" class="h-5 w-5" />
                        </span>
                    </button>

                    <div class="min-w-0 flex-1">
                        <form method="GET" action="{{ route('dashboard.search') }}" class="relative hidden max-w-sm sm:block">
                            <x-site.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400" />
                            <input name="q" value="{{ request('q') }}" placeholder="Search enquiries, insights, policies…" aria-label="Search admin"
                                class="w-full rounded-md border-gray-200 bg-gray-50 py-2 pl-9 pr-3 text-xs text-ecpg-navy placeholder:text-gray-400 focus:border-ecpg-orange focus:bg-white focus:ring-0">
                        </form>
                        <p class="truncate text-xs font-medium uppercase tracking-[0.14em] text-gray-400 sm:hidden">ECPG GLOBAL · Admin</p>
                    </div>

                    @php
                        $newEnquiries = \App\Models\PartnershipEnquiry::where('status', 'new')->latest()->take(4)->get();
                        $newCount = \App\Models\PartnershipEnquiry::where('status', 'new')->count();
                    @endphp
                    <div class="flex items-center gap-1">
                        {{-- View site --}}
                        <a href="{{ route('home') }}" target="_blank" title="View website" aria-label="View website"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-md text-gray-500 transition hover:bg-gray-100 hover:text-ecpg-navy">
                            <x-site.icon name="globe" class="h-[18px] w-[18px]" />
                        </a>

                        {{-- Notifications --}}
                        <div class="relative" x-data="{ notes: false }" @click.outside="notes = false">
                            <button type="button" @click="notes = ! notes" title="Notifications" aria-label="Notifications"
                                class="relative inline-flex h-9 w-9 items-center justify-center rounded-md text-gray-500 transition hover:bg-gray-100 hover:text-ecpg-navy">
                                <x-site.icon name="bell" class="h-[18px] w-[18px]" />
                                @if ($newCount > 0)
                                    <span class="absolute right-1.5 top-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-ecpg-orange px-1 text-[9px] font-bold leading-none text-white">
                                        {{ $newCount > 9 ? '9+' : $newCount }}
                                    </span>
                                @endif
                            </button>
                            <div x-show="notes" x-cloak x-transition
                                class="absolute right-0 top-full z-40 mt-1.5 w-72 overflow-hidden rounded-md border border-gray-200 bg-white shadow-lg">
                                <div class="flex items-center justify-between border-b border-gray-100 px-4 py-2.5">
                                    <p class="text-xs font-semibold text-ecpg-navy">Notifications</p>
                                    @if ($newCount > 0)
                                        <span class="rounded-full bg-ecpg-orange/10 px-2 py-0.5 text-[10px] font-semibold text-ecpg-orange">{{ $newCount }} new</span>
                                    @endif
                                </div>
                                @if ($newEnquiries->isEmpty())
                                    <p class="px-4 py-6 text-center text-xs text-gray-400">No new notifications</p>
                                @else
                                    <div class="divide-y divide-gray-50">
                                        @foreach ($newEnquiries as $enquiry)
                                            <a href="{{ route('dashboard.enquiries.index') }}" class="flex items-start gap-2.5 px-4 py-2.5 transition hover:bg-gray-50">
                                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-ecpg-navy/5 text-ecpg-navy">
                                                    <x-site.icon name="inbox" class="h-3 w-3" />
                                                </span>
                                                <span class="min-w-0">
                                                    <span class="block truncate text-xs font-medium text-ecpg-navy">{{ $enquiry->full_name }}</span>
                                                    <span class="block truncate text-[11px] text-gray-400">{{ $enquiry->company_name }} · {{ $enquiry->created_at->diffForHumans() }}</span>
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('dashboard.enquiries.index') }}" class="block border-t border-gray-100 px-4 py-2.5 text-center text-[11px] font-semibold text-ecpg-orange transition hover:bg-ecpg-orange/5">
                                        View all enquiries
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- Account --}}
                        <div class="relative" x-data="{ menu: false }" @click.outside="menu = false">
                            <button type="button" @click="menu = ! menu" aria-label="Account menu"
                                class="flex items-center gap-2 rounded-md px-1.5 py-1.5 transition hover:bg-gray-100">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-ecpg-navy text-[11px] font-bold text-white">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden text-left md:block">
                                    <span class="block max-w-[140px] truncate text-xs font-semibold text-ecpg-navy">{{ Auth::user()->name }}</span>
                                    <span class="block text-[10px] uppercase tracking-wider text-gray-400">{{ Auth::user()->role ?? 'user' }}</span>
                                </span>
                            </button>
                            <div x-show="menu" x-cloak x-transition
                                class="absolute right-0 top-full z-40 mt-1.5 w-44 overflow-hidden rounded-md border border-gray-200 bg-white py-1 shadow-lg">
                                <a href="{{ route('profile.show') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-gray-600 transition hover:bg-gray-50 hover:text-ecpg-navy">
                                    <x-site.icon name="user" class="h-3.5 w-3.5" />
                                    Profile
                                </a>
                                <a href="{{ route('profile.show') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-gray-600 transition hover:bg-gray-50 hover:text-ecpg-navy">
                                    <x-site.icon name="settings" class="h-3.5 w-3.5" />
                                    Settings
                                </a>
                                <div class="my-1 border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}" x-data>
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                        <x-site.icon name="log-out" class="h-3.5 w-3.5" />
                                        Log Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>

                {{-- Body --}}
                <main class="flex-1">
                    @if (isset($header))
                        <div class="mx-auto max-w-7xl px-4 pt-8 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    @endif
                    {{ $slot }}
                </main>

                {{-- Footer strip --}}
                <footer class="border-t border-gray-200 bg-white px-6 py-3 lg:px-8">
                    <p class="text-[10px] text-gray-400">
                        ECPG GLOBAL Management &copy; {{ date('Y') }} · Simplifying Cross-Border Trade.
                    </p>
                </footer>
            </div>
        </div>

        @stack('modals')

        @livewireScripts
    </body>
</html>
