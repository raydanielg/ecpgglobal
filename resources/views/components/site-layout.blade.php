@props([
    'title' => 'ECPG GLOBAL | E-Commerce Courier Postal Gateway',
    'description' => 'ECPG GLOBAL services are available now in Dar es Salaam, Tanzania. Access our service portal for gateway services as we expand to other regions.',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title }}</title>

        <meta name="description" content="{{ $description }}">
        <meta name="theme-color" content="#08234F">
        <link rel="canonical" href="{{ $seoCanonical ?? url()->current() }}">
        @if (!empty($seoNoindex))
        <meta name="robots" content="noindex, nofollow">
        @endif
        @if (!empty($seoVerification['google']))
        <meta name="google-site-verification" content="{{ $seoVerification['google'] }}">
        @endif
        @if (!empty($seoVerification['bing']))
        <meta name="msvalidate.01" content="{{ $seoVerification['bing'] }}">
        @endif

        <!-- Open Graph -->
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="ECPG GLOBAL">
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:url" content="{{ $seoCanonical ?? url()->current() }}">
        <meta property="og:image" content="{{ $seoCanonical ? \App\Services\Seo\CanonicalUrl::for('/ECPG_GLOBAL_Gateway_Services_Concept.png') : asset('ECPG_GLOBAL_Gateway_Services_Concept.png') }}">
        <meta property="og:image:secure_url" content="{{ $seoCanonical ? \App\Services\Seo\CanonicalUrl::for('/ECPG_GLOBAL_Gateway_Services_Concept.png') : asset('ECPG_GLOBAL_Gateway_Services_Concept.png') }}">
        <meta property="og:image:type" content="image/png">
        <meta property="og:image:width" content="1672">
        <meta property="og:image:height" content="941">
        <meta property="og:image:alt" content="Concept illustration of an ECPG GLOBAL parcel gateway terminal">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $title }}">
        <meta name="twitter:description" content="{{ $description }}">
        <meta name="twitter:image" content="{{ $seoCanonical ? \App\Services\Seo\CanonicalUrl::for('/ECPG_GLOBAL_Gateway_Services_Concept.png') : asset('ECPG_GLOBAL_Gateway_Services_Concept.png') }}">

        <!-- Structured data -->
        @foreach (($seoJsonLd ?? []) as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endforeach

        <!-- Icons -->
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="manifest" href="/site.webmanifest">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-white text-ecpg-navy">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-md focus:bg-ecpg-navy focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">Skip to main content</a>
        {{ $slot }}

        <x-site.cookie-banner />

        <button
            id="back-to-top"
            type="button"
            aria-label="Back to top"
            class="fixed bottom-6 right-6 z-40 hidden rounded-full bg-ecpg-navy p-3 text-white shadow-lg transition-colors hover:bg-ecpg-orange"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
        </button>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var nav = document.getElementById('site-nav');
                var onScroll = function () {
                    var solid = window.scrollY > 10;
                    nav.dataset.transparent = solid ? 'false' : 'true';
                    nav.style.setProperty('--nav-fg', solid ? '#08234F' : 'rgba(255,255,255,.85)');
                };
                onScroll();
                window.addEventListener('scroll', onScroll, { passive: true });

                var btn = document.getElementById('nav-menu-btn');
                var drawer = document.getElementById('nav-drawer');
                var closeDrawer = function () { drawer.classList.add('hidden'); btn.setAttribute('aria-expanded', 'false'); btn.setAttribute('aria-label', 'Open menu'); };
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var opening = drawer.classList.contains('hidden');
                    drawer.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', opening ? 'true' : 'false');
                    btn.setAttribute('aria-label', opening ? 'Close menu' : 'Open menu');
                });
                drawer.querySelectorAll('a').forEach(function (a) {
                    a.addEventListener('click', closeDrawer);
                });
                document.addEventListener('click', function (e) {
                    if (!drawer.classList.contains('hidden') && !nav.contains(e.target)) closeDrawer();
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') closeDrawer();
                });

                var toTop = document.getElementById('back-to-top');
                window.addEventListener('scroll', function () {
                    toTop.classList.toggle('hidden', window.scrollY < 600);
                }, { passive: true });
                toTop.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });

                if ('IntersectionObserver' in window) {
                    var io = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                io.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.12 });
                    document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
                } else {
                    document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('is-visible'); });
                }

                var form = document.getElementById('enquiry-form');
                if (form) {
                    form.addEventListener('submit', function () {
                        var btn = form.querySelector('[type="submit"]');
                        btn.disabled = true;
                        btn.querySelector('[data-label]').classList.add('hidden');
                        btn.querySelector('[data-spinner]').classList.remove('hidden');
                    });
                }
            });
        </script>

        {{-- Consent-gated first-party analytics tracker.
             Sends events only when the visitor granted analytics consent;
             the server stores no IP addresses. --}}
        <script>
            (function () {
                function prefs() {
                    try { return JSON.parse(localStorage.getItem('ecpg_cookie_consent') || 'null'); } catch (e) { return null; }
                }
                function allowed() { var p = prefs(); return !!(p && p.analytics === true); }
                function track(event, meta) {
                    if (!allowed() || !navigator.sendBeacon) return;
                    var data = new FormData();
                    data.append('event', event);
                    data.append('path', location.pathname);
                    data.append('referrer', document.referrer || '');
                    if (meta) { for (var k in meta) data.append('meta[' + k + ']', meta[k]); }
                    navigator.sendBeacon('/analytics/track', data);
                }

                document.addEventListener('DOMContentLoaded', function () {
                    track('page_view');

                    document.addEventListener('click', function (e) {
                        var t = e.target.closest('a, button');
                        if (!t) return;
                        var href = t.getAttribute('href') || '';
                        var cta = t.getAttribute('data-cta');
                        if (cta || /partnership|contact/i.test(href)) {
                            track('cta_click', { cta: cta || href });
                        }
                    });

                    var form = document.getElementById('enquiry-form');
                    if (form) {
                        var started = false;
                        form.addEventListener('input', function () {
                            if (!started) { started = true; track('form_start', { form: 'partnership' }); }
                        }, { passive: true });
                        form.addEventListener('submit', function () {
                            track('form_submit', { form: 'partnership' });
                        });
                    }

                    document.addEventListener('ecpg:consent', function (e) {
                        if (e.detail && e.detail.analytics === true) track('page_view');
                    });
                });
            })();
        </script>


    </body>
</html>
