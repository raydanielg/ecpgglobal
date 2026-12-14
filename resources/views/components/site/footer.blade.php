@php
$tagline = $settings->get('footer.tagline', 'Simplify Cross-Border Trade.');
$description = $settings->get('footer.description', 'ECPG GLOBAL is a developing strategic trade infrastructure initiative combining physical gateway development, digital technology and international logistics connectivity to support the evolution of cross-border commerce.');
$location = $settings->get('footer.location', 'Dar es Salaam, Tanzania | International Connectivity');
$logo = $settings->get('footer.logo', 'brand/logo.png');
$copyrightName = $settings->get('footer.copyright_name', 'ECPG GLOBAL');
$newsletterHeading = $settings->get('newsletter.heading', 'Stay Connected.');
$newsletterDescription = $settings->get('newsletter.description', 'Receive corporate announcements, development updates and insights from ECPG GLOBAL.');
$newsletterEnabled = $settings->get('newsletter.enabled', '1') !== '0';
$corporateStatement = $settings->get('corporate.statement', 'ECPG GLOBAL is a strategic initiative of Xerin Logistics Limited, within Xerin Group Limited.');
$corporateLinks = array_filter([
    'Xerin Group' => $settings->get('corporate.xerin_group_url', 'https://www.xeringroup.com'),
    'Xerin Market' => $settings->get('corporate.xerin_market_url', 'https://www.xerinmarket.com'),
]);
$socialLinks = array_filter([
    'facebook' => ['label' => 'Facebook', 'url' => $settings->get('social.facebook', 'https://www.facebook.com/ecpgglobal')],
    'instagram' => ['label' => 'Instagram', 'url' => $settings->get('social.instagram', 'https://www.instagram.com/ecpgglobal')],
    'tiktok' => ['label' => 'TikTok', 'url' => $settings->get('social.tiktok', 'https://www.tiktok.com/@ecpgglobal')],
    'linkedin' => ['label' => 'LinkedIn', 'url' => $settings->get('social.linkedin', '')],
    'x-social' => ['label' => 'X', 'url' => $settings->get('social.x', '')],
], fn ($s) => filled($s['url']));

$legalLinks = [
    'Terms of Use' => route('terms'),
    'Privacy Policy' => route('privacy-policy'),
    'Cookie Policy' => route('legal.cookie-policy'),
    'Disclaimer' => route('legal.disclaimer'),
    'Data Protection Policy' => route('legal.data-protection'),
    'Acceptable Use Policy' => route('legal.acceptable-use'),
    'Intellectual Property Policy' => route('legal.intellectual-property'),
    'Accessibility Statement' => route('legal.accessibility'),
    'Corporate Governance' => route('legal.corporate-governance'),
];

$linkClass = 'text-sm text-white/65 transition-colors hover:text-ecpg-orange focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ecpg-orange';
$legalLinkClass = 'text-xs text-white/50 transition-colors hover:text-ecpg-orange focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ecpg-orange';
@endphp

<footer class="bg-ecpg-navy text-white" aria-labelledby="site-footer-heading">
    <h2 id="site-footer-heading" class="sr-only">Site footer</h2>
    <div class="h-px w-full bg-gradient-to-r from-ecpg-orange via-ecpg-orange/60 to-transparent"></div>

    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        {{-- SECTION A + C — Brand & Newsletter --}}
        <div class="grid gap-14 py-16 lg:grid-cols-12 lg:gap-12 lg:py-20">
            <div class="lg:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex" aria-label="ECPG GLOBAL home">
                    <img src="{{ asset($logo) }}" alt="ECPG GLOBAL" class="h-12 w-auto rounded-md bg-white px-3 py-2">
                </a>
                <p class="mt-5 text-sm font-semibold tracking-wide text-white">
                    E-Commerce, Courier and Postal Gateway.
                </p>
                <p class="mt-1.5 text-sm font-medium uppercase tracking-[0.16em] text-ecpg-orange">
                    {{ $tagline }}
                </p>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-white/60">
                    {{ $description }}
                </p>
                <p class="mt-6 flex items-center gap-2 text-sm text-white/60">
                    <x-site.icon name="map-pin" class="w-4 h-4 shrink-0 text-ecpg-orange" />
                    {{ $location }}
                </p>
                <p class="mt-2.5 flex items-center gap-2 text-sm text-white/60">
                    <x-site.icon name="mail" class="w-4 h-4 shrink-0 text-ecpg-orange" />
                    <a href="mailto:{{ $settings->get('contact.email', 'info@ecpgglobal.com') }}" class="transition-colors hover:text-ecpg-orange">
                        {{ $settings->get('contact.email', 'info@ecpgglobal.com') }}
                    </a>
                </p>
                <p class="mt-2.5 flex items-center gap-2 text-sm text-white/60">
                    <x-site.icon name="phone" class="w-4 h-4 shrink-0 text-ecpg-orange" />
                    <a href="tel:{{ $settings->get('contact.phone_tel', '+255747007587') }}" class="transition-colors hover:text-ecpg-orange">
                        {{ $settings->get('contact.phone', '+255 747 007 587') }}
                    </a>
                </p>
            </div>

            <div class="lg:col-span-6 lg:col-start-7">
                <div class="rounded-lg border border-white/10 bg-white/[0.04] p-7 sm:p-8">
                    <h3 class="text-xl font-semibold tracking-tight text-white">{{ $newsletterHeading }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/60">{{ $newsletterDescription }}</p>

                    @if (! $newsletterEnabled)
                        <p class="mt-6 text-sm text-white/50">Corporate subscriptions are currently paused.</p>
                    @elseif (session('newsletter_status') === 'success')
                        <div class="mt-6 flex items-start gap-3 rounded-md border border-green-400/30 bg-green-400/10 p-4" role="status">
                            <x-site.icon name="check" class="mt-0.5 w-5 h-5 shrink-0 text-green-400" />
                            <div>
                                <p class="text-sm font-semibold text-green-300">Subscription confirmed.</p>
                                <p class="mt-0.5 text-xs text-green-200/80">Thank you — a confirmation email is on its way.</p>
                            </div>
                        </div>
                    @elseif (session('newsletter_status') === 'already')
                        <div class="mt-6 flex items-start gap-3 rounded-md border border-ecpg-orange/30 bg-ecpg-orange/10 p-4" role="status">
                            <x-site.icon name="mail" class="mt-0.5 w-5 h-5 shrink-0 text-ecpg-orange" />
                            <div>
                                <p class="text-sm font-semibold text-ecpg-orange">Already subscribed.</p>
                                <p class="mt-0.5 text-xs text-white/60">This address is already on our corporate mailing list.</p>
                            </div>
                        </div>
                    @else
                        <form method="POST" action="{{ route('newsletter.subscribe') }}" class="mt-6" novalidate>
                            @csrf

                            <div class="hidden" aria-hidden="true">
                                <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                            </div>

                            <div class="flex flex-col gap-3 sm:flex-row">
                                <div class="flex-1">
                                    <label for="newsletter-email" class="sr-only">Corporate email address</label>
                                    <input
                                        id="newsletter-email"
                                        name="email"
                                        type="email"
                                        required
                                        placeholder="Corporate email address"
                                        value="{{ old('email') }}"
                                        aria-describedby="newsletter-consent-note"
                                        class="w-full rounded-md border-white/15 bg-white/5 text-sm text-white placeholder:text-white/40 focus:border-ecpg-orange focus:ring-ecpg-orange"
                                    >
                                </div>
                                <button
                                    type="submit"
                                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-md bg-ecpg-orange px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-ecpg-orange-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ecpg-orange"
                                >
                                    Subscribe
                                    <x-site.icon name="send" class="w-4 h-4" />
                                </button>
                            </div>
                            @error('email', 'newsletter')
                                <p class="mt-2 text-xs text-red-400" role="alert">{{ $message }}</p>
                            @enderror

                            <label class="mt-4 flex items-start gap-2.5 text-xs leading-relaxed text-white/50" id="newsletter-consent-note">
                                <input type="checkbox" name="consent" value="1" required @checked(old('consent'))
                                    class="mt-0.5 rounded border-white/20 bg-white/5 text-ecpg-orange focus:ring-ecpg-orange">
                                <span>
                                    I consent to receiving corporate communications from ECPG GLOBAL and understand
                                    I can <a href="{{ route('newsletter.unsubscribe.form') }}" class="underline underline-offset-2 hover:text-ecpg-orange">unsubscribe at any time</a>.
                                    See our <a href="{{ route('privacy-policy') }}" class="underline underline-offset-2 hover:text-ecpg-orange">Privacy Policy</a>. <span class="text-ecpg-orange">*</span>
                                </span>
                            </label>
                            @error('consent', 'newsletter')
                                <p class="mt-2 text-xs text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- SECTION B — Corporate navigation --}}
        @if ($footerNavGroups->isNotEmpty())
            <nav aria-label="Footer" class="grid grid-cols-2 gap-x-8 gap-y-10 border-t border-white/10 py-14 md:grid-cols-4">
                @foreach ($footerNavGroups as $group)
                    <div>
                        <h3 class="font-mono text-xs uppercase tracking-[0.2em] text-white/40">{{ $group['title'] }}</h3>
                        <ul class="mt-5 space-y-3">
                            @foreach ($group['links'] as $link)
                                <li>
                                    <a href="{{ $link['url'] }}" @if ($link['external']) target="_blank" rel="noopener" @endif class="{{ $linkClass }}">
                                        {{ $link['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>
        @endif

        {{-- SECTION D — Legal & policies --}}
        <div class="border-t border-white/10 py-8">
            <h3 class="font-mono text-xs uppercase tracking-[0.2em] text-white/40">Legal &amp; Policies</h3>
            <ul class="mt-5 flex flex-wrap gap-x-7 gap-y-3">
                @foreach ($legalLinks as $label => $url)
                    <li><a href="{{ $url }}" class="{{ $legalLinkClass }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>

        {{-- SECTION E + F — Corporate relationship & social --}}
        <div class="flex flex-col gap-8 border-t border-white/10 py-8 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <p class="text-sm leading-relaxed text-white/60">{{ $corporateStatement }}</p>
                @if ($corporateLinks)
                    <ul class="mt-3 flex flex-wrap gap-x-6 gap-y-2">
                        @foreach ($corporateLinks as $label => $url)
                            <li>
                                <a href="{{ $url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-sm font-medium text-ecpg-orange transition-colors hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ecpg-orange">
                                    {{ $label }}
                                    <x-site.icon name="arrow-right" class="w-3.5 h-3.5" />
                                    <span class="sr-only">(opens in new tab)</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            @if ($socialLinks)
                <div class="shrink-0">
                    <h3 class="font-mono text-xs uppercase tracking-[0.2em] text-white/40">Official Channels</h3>
                    <ul class="mt-4 flex gap-3">
                        @foreach ($socialLinks as $icon => $social)
                            <li>
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }} (opens in new tab)"
                                    class="inline-flex rounded-md border border-white/10 p-2.5 text-white/70 transition-colors hover:border-ecpg-orange hover:text-ecpg-orange focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ecpg-orange">
                                    <x-site.icon :name="$icon" class="w-4 h-4" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- SECTION G — Copyright bar --}}
        <div class="flex flex-col items-center justify-between gap-4 border-t border-white/10 py-7 sm:flex-row">
            <div>
                <p class="text-xs text-white/50">
                    &copy; {{ date('Y') }} {{ $copyrightName }}. All Rights Reserved.
                </p>
                <p class="mt-1 text-[10px] text-white/30">
                    Aerial imagery: Coraerospace (CC BY-SA 4.0), Alexander Baxevanis (CC BY 4.0) via Wikimedia Commons.
                </p>
            </div>
            <ul class="flex items-center gap-x-6 gap-y-2">
                <li><a href="{{ route('privacy-policy') }}" class="{{ $legalLinkClass }}">Privacy Policy</a></li>
                <li><a href="{{ route('terms') }}" class="{{ $legalLinkClass }}">Terms of Use</a></li>
                <li><a href="{{ route('legal.cookie-policy') }}#cookie-preferences" class="{{ $legalLinkClass }}">Cookie Preferences</a></li>
            </ul>
        </div>
    </div>
</footer>
