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
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] font-sans antialiased">
        @php
            $words = explode(' ', 'Something new is coming soon');
            $half = intdiv(count($words), 2);
        @endphp

        <section class="relative isolate flex min-h-screen flex-col items-center justify-center overflow-hidden pt-24">
            {{-- Body --}}
            <div
                class="animate-rise relative z-10 mx-auto flex w-full max-w-3xl flex-col items-center gap-5 px-6 text-center md:px-10"
                style="animation-duration: 0.8s"
            >
                <span
                    class="animate-rise inline-block rounded-full border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white/70 dark:bg-[#161615]/70 px-4 py-1.5 font-mono text-[10px] uppercase tracking-[0.14em] text-[#706f6c] dark:text-[#A1A09A] backdrop-blur-sm"
                    style="animation-delay: 300ms; animation-duration: 0.6s"
                >
                    Launching soon
                </span>

                <h1 class="max-w-xl text-5xl font-medium leading-[1.04] tracking-tight sm:text-6xl md:text-7xl">
                    @foreach ($words as $i => $word)
                        <span
                            class="animate-rise inline-block {{ $i < $half ? 'text-[#706f6c] dark:text-[#A1A09A]' : 'text-[#1b1b18] dark:text-[#EDEDEC]' }}"
                            style="animation-delay: {{ 200 + $i * 80 }}ms"
                        >{{ $word }}{{ $i < count($words) - 1 ? ' ' : '' }}</span>
                    @endforeach
                </h1>

                <p
                    class="animate-rise mt-2 max-w-2xl text-base text-[#706f6c] dark:text-[#A1A09A] sm:text-lg"
                    style="animation-delay: 800ms; animation-duration: 0.6s"
                >
                    {{ config('app.name') }} is building something new. We are
                    finishing the last pieces now — stay tuned.
                </p>

                <div
                    class="animate-rise mt-4 flex flex-col items-center gap-4 sm:flex-row"
                    style="animation-delay: 1000ms; animation-duration: 0.6s"
                >
                    <span class="rounded-full border border-[#e3e3e0] dark:border-[#3E3E3A] px-5 py-2 text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                        Coming soon
                    </span>

                    <a
                        href="https://wa.me/971565878379"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-2 rounded-full bg-[#1b1b18] dark:bg-[#eeeeec] dark:text-[#1C1C1A] px-5 py-2 text-sm font-medium text-white hover:bg-black dark:hover:bg-white transition-colors"
                    >
                        <svg class="h-4 w-4 text-[#25D366]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                        </svg>
                        Contact Us
                    </a>
                </div>
            </div>

            {{-- Horizon --}}
            <div
                aria-hidden="true"
                class="relative -mt-32 h-96 w-full overflow-hidden [mask-image:radial-gradient(50%_50%,black,transparent)] after:absolute after:-left-1/2 after:top-1/2 after:aspect-[1/0.7] after:w-[200%] after:rounded-[100%] after:border-t after:border-[#e3e3e0] dark:after:border-[#3E3E3A] after:bg-white dark:after:bg-[#161615] after:content-['']"
            >
                <div
                    class="absolute inset-0 opacity-40"
                    style="background: radial-gradient(circle at 50% 100%, rgba(37, 211, 102, 0.4), transparent 70%)"
                ></div>
                @for ($i = 0; $i < 40; $i++)
                    <span
                        class="animate-twinkle absolute rounded-full bg-[#25D366]"
                        style="left: {{ rand(2, 98) }}%; top: {{ rand(0, 90) }}%; width: {{ rand(1, 3) }}px; height: {{ rand(1, 3) }}px; animation-delay: {{ rand(0, 3000) }}ms; animation-duration: {{ rand(1500, 4000) }}ms"
                    ></span>
                @endfor
            </div>
        </section>
    </body>
</html>
