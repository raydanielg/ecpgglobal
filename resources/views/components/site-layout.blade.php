<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>ECPG GLOBAL | Cross-Border Trade Gateway</title>

        <meta name="description" content="Discover ECPG GLOBAL, a developing physical and digital gateway for cross-border e-commerce, courier and postal logistics, starting in Tanzania.">
        <meta name="theme-color" content="#08234F">
        <link rel="canonical" href="{{ url()->current() }}">

        <!-- Open Graph -->
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="ECPG GLOBAL">
        <meta property="og:title" content="ECPG GLOBAL | Cross-Border Trade Gateway">
        <meta property="og:description" content="Discover ECPG GLOBAL, a developing physical and digital gateway for cross-border e-commerce, courier and postal logistics, starting in Tanzania.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('brand/hero-terminal.jpg') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="ECPG GLOBAL | Cross-Border Trade Gateway">
        <meta name="twitter:description" content="A developing physical and digital gateway for cross-border e-commerce, courier and postal logistics.">
        <meta name="twitter:image" content="{{ asset('brand/hero-terminal.jpg') }}">

        <!-- Icons -->
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-white text-ecpg-navy">
        {{ $slot }}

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
                var closeDrawer = function () { drawer.classList.add('hidden'); btn.setAttribute('aria-expanded', 'false'); };
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var opening = drawer.classList.contains('hidden');
                    drawer.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', opening ? 'true' : 'false');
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
    </body>
</html>
