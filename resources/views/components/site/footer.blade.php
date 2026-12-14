@php
$nav = [
    ['label' => 'Home', 'href' => '#home'],
    ['label' => 'About Us', 'href' => '#about'],
    ['label' => 'Our Solutions', 'href' => '#solutions'],
    ['label' => 'Our Vision', 'href' => '#vision'],
    ['label' => 'Partnerships', 'href' => '#partnerships'],
    ['label' => 'Contact', 'href' => '#contact'],
];
@endphp

<footer class="bg-ecpg-navy-dark text-white">
    <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-4">
            {{-- Brand --}}
            <div class="lg:col-span-2">
                <img src="{{ asset('brand/logo.png') }}" alt="ECPG GLOBAL" class="h-11 w-auto rounded-md bg-white px-3 py-2">
                <p class="mt-5 text-sm font-medium uppercase tracking-[0.16em] text-ecpg-orange">
                    Simplify Cross-Border Trade.
                </p>
                <p class="mt-3 max-w-md text-sm leading-relaxed text-white/60">
                    E-Commerce, Courier and Postal Gateway. A strategic initiative of
                    Xerin Logistics Limited, within Xerin Group Limited.
                </p>
                <p class="mt-4 flex items-center gap-2 text-sm text-white/60">
                    <x-site.icon name="map-pin" class="w-4 h-4 text-ecpg-orange" />
                    Dar es Salaam, Tanzania &nbsp;|&nbsp; International Connectivity
                </p>
            </div>

            {{-- Navigation --}}
            <div>
                <h3 class="font-mono text-xs uppercase tracking-[0.2em] text-white/40">Navigate</h3>
                <ul class="mt-5 space-y-3">
                    @foreach ($nav as $link)
                        <li><a href="{{ $link['href'] }}" class="text-sm text-white/70 hover:text-ecpg-orange transition-colors">{{ $link['label'] }}</a></li>
                    @endforeach
                    <li><a href="#contact" class="text-sm font-medium text-ecpg-orange hover:text-white transition-colors">Partnership Enquiry</a></li>
                </ul>
            </div>

            {{-- Group links + social --}}
            <div>
                <h3 class="font-mono text-xs uppercase tracking-[0.2em] text-white/40">Xerin Group</h3>
                <ul class="mt-5 space-y-3">
                    <li><a href="https://www.xeringroup.com" target="_blank" rel="noopener" class="text-sm text-white/70 hover:text-ecpg-orange transition-colors">www.xeringroup.com</a></li>
                    <li><a href="https://www.xerinmarket.com" target="_blank" rel="noopener" class="text-sm text-white/70 hover:text-ecpg-orange transition-colors">www.xerinmarket.com</a></li>
                </ul>

                <h3 class="mt-8 font-mono text-xs uppercase tracking-[0.2em] text-white/40">Follow</h3>
                <div class="mt-4 flex gap-3">
                    <a href="https://www.facebook.com/ecpgglobal" target="_blank" rel="noopener" aria-label="Facebook" class="rounded-md border border-white/10 p-2.5 text-white/70 hover:border-ecpg-orange hover:text-ecpg-orange transition-colors">
                        <x-site.icon name="facebook" class="w-4 h-4" />
                    </a>
                    <a href="https://www.instagram.com/ecpgglobal" target="_blank" rel="noopener" aria-label="Instagram" class="rounded-md border border-white/10 p-2.5 text-white/70 hover:border-ecpg-orange hover:text-ecpg-orange transition-colors">
                        <x-site.icon name="instagram" class="w-4 h-4" />
                    </a>
                    <a href="https://www.tiktok.com/@ecpgglobal" target="_blank" rel="noopener" aria-label="TikTok" class="rounded-md border border-white/10 p-2.5 text-white/70 hover:border-ecpg-orange hover:text-ecpg-orange transition-colors">
                        <x-site.icon name="tiktok" class="w-4 h-4" />
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 sm:flex-row">
            <p class="text-xs text-white/50">
                &copy; {{ date('Y') }} ECPG GLOBAL — Xerin Logistics Limited. All rights reserved.
            </p>
            <a href="{{ route('privacy-policy') }}" class="text-xs text-white/50 hover:text-ecpg-orange transition-colors">Privacy Policy</a>
        </div>
    </div>
</footer>
