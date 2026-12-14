<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>ECPG GLOBAL | Cross-Border Trade Gateway</title>

        <meta name="description" content="Discover ECPG GLOBAL, a developing physical and digital gateway for cross-border e-commerce, courier and postal logistics, starting in Tanzania.">
        <meta name="theme-color" content="#08234F">
        <link rel="canonical" href="{{ url('/') }}">

        <!-- Open Graph -->
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="ECPG GLOBAL">
        <meta property="og:title" content="ECPG GLOBAL | Cross-Border Trade Gateway">
        <meta property="og:description" content="Discover ECPG GLOBAL, a developing physical and digital gateway for cross-border e-commerce, courier and postal logistics, starting in Tanzania.">
        <meta property="og:url" content="{{ url('/') }}">
        <meta property="og:image" content="{{ asset('brand/hero-port.jpg') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="ECPG GLOBAL | Cross-Border Trade Gateway">
        <meta name="twitter:description" content="A developing physical and digital gateway for cross-border e-commerce, courier and postal logistics.">
        <meta name="twitter:image" content="{{ asset('brand/hero-port.jpg') }}">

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

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var nav = document.getElementById('site-nav');
                var onScroll = function () {
                    nav.classList.toggle('shadow-md', window.scrollY > 10);
                    nav.classList.toggle('bg-white', window.scrollY > 10);
                    nav.classList.toggle('bg-white/95', window.scrollY <= 10);
                };
                onScroll();
                window.addEventListener('scroll', onScroll, { passive: true });

                var btn = document.getElementById('nav-menu-btn');
                var drawer = document.getElementById('nav-drawer');
                btn.addEventListener('click', function () {
                    drawer.classList.toggle('hidden');
                });
                drawer.querySelectorAll('a').forEach(function (a) {
                    a.addEventListener('click', function () { drawer.classList.add('hidden'); });
                });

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
