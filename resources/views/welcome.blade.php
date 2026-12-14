<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] selection:bg-[#25D366] selection:text-white">
        <div class="relative min-h-screen flex flex-col items-center justify-center px-6 overflow-hidden">

            {{-- Ambient glow --}}
            <div class="pointer-events-none absolute -top-32 left-1/2 -translate-x-1/2 h-[28rem] w-[28rem] rounded-full bg-[#25D366]/15 dark:bg-[#25D366]/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-40 -right-32 h-[24rem] w-[24rem] rounded-full bg-[#f53003]/10 dark:bg-[#FF4433]/10 blur-3xl"></div>

            <main class="relative flex flex-col items-center text-center max-w-2xl">

                {{-- Brand badge --}}
                <span class="inline-flex items-center gap-2 rounded-full border border-[#19140035] dark:border-[#3E3E3A] bg-white/60 dark:bg-white/5 backdrop-blur px-4 py-1.5 text-sm font-medium">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#25D366] opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-[#25D366]"></span>
                    </span>
                    {{ config('app.name') }}
                </span>

                <h1 class="mt-8 text-6xl md:text-8xl font-bold tracking-tight leading-none">
                    Coming<br class="sm:hidden"> Soon
                </h1>

                <p class="mt-6 text-base md:text-lg text-[#706f6c] dark:text-[#A1A09A] max-w-md leading-relaxed">
                    We're working hard behind the scenes to bring you something amazing. Stay tuned — we launch soon.
                </p>

                {{-- Contact via WhatsApp --}}
                <a
                    href="https://wa.me/971565878379"
                    target="_blank"
                    rel="noopener"
                    class="mt-10 inline-flex items-center gap-3 rounded-full bg-[#25D366] hover:bg-[#1fb757] px-7 py-3.5 text-white font-semibold shadow-lg shadow-[#25D366]/30 transition-all duration-200 hover:shadow-xl hover:shadow-[#25D366]/40 hover:-translate-y-0.5"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                    </svg>
                    Contact Us
                    <span class="font-normal opacity-90">· +971 56 587 8379</span>
                </a>
            </main>

            <footer class="absolute bottom-6 text-xs text-[#706f6c] dark:text-[#A1A09A]">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </footer>
        </div>
    </body>
</html>
