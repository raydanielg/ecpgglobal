@props([
    'title',
    'category' => 'Corporate Policy',
    'intro' => null,
    'updatedAt' => null,
    'sections' => [],
    'related' => collect(),
    'pdfUrl' => null,
])

<x-site-layout :title="$title.' | ECPG GLOBAL'" :description="\Illuminate\Support\Str::limit($intro ?? $title, 158)">
    <x-site.navbar />

    <main>
        {{-- Header --}}
        <section class="relative overflow-hidden bg-ecpg-navy pt-36 pb-16 lg:pt-44 lg:pb-20">
            <div class="absolute inset-0">
                <img src="{{ asset('brand/hero-terminal.jpg') }}" alt="" class="h-full w-full object-cover opacity-10" loading="lazy">
                <div class="absolute inset-0 bg-gradient-to-b from-ecpg-navy/70 to-ecpg-navy"></div>
            </div>
            <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
                <nav class="flex items-center gap-2 text-xs text-white/50" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-ecpg-orange transition-colors">Home</a>
                    <span>/</span>
                    <a href="{{ route('legal.index') }}" class="hover:text-ecpg-orange transition-colors">Legal &amp; Policies</a>
                    <span>/</span>
                    <span class="text-white/80">{{ $title }}</span>
                </nav>

                <p class="mt-6 font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">{{ $category }}</p>
                <h1 class="mt-3 max-w-3xl text-4xl font-medium leading-tight tracking-tight text-white sm:text-5xl">
                    {{ $title }}
                </h1>
                @if ($intro)
                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/70">{{ $intro }}</p>
                @endif

                <div class="legal-actions mt-8 flex flex-wrap items-center gap-x-6 gap-y-3">
                    @if ($updatedAt)
                        <p class="text-xs text-white/50">
                            Last updated: <time datetime="{{ $updatedAt->toDateString() }}">{{ $updatedAt->format('d F Y') }}</time>
                        </p>
                    @endif
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-2 rounded-md border border-white/25 px-4 py-2 text-xs font-semibold text-white hover:bg-white/10 transition-colors">
                            <x-site.icon name="printer" class="w-4 h-4" />
                            Print
                        </button>
                        @if ($pdfUrl)
                            <a href="{{ $pdfUrl }}"
                                class="inline-flex items-center gap-2 rounded-md border border-white/25 px-4 py-2 text-xs font-semibold text-white hover:bg-white/10 transition-colors">
                                <x-site.icon name="download" class="w-4 h-4" />
                                Download PDF
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Body: TOC + content --}}
        <section class="bg-white py-16 lg:py-24">
            <div class="mx-auto max-w-7xl gap-14 px-6 lg:grid lg:grid-cols-[280px_minmax(0,1fr)] lg:px-8">

                {{-- Table of contents --}}
                @if (count($sections) > 1)
                    <aside class="legal-aside mb-12 lg:mb-0">
                        <div class="lg:sticky lg:top-28">
                            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">On this page</p>
                            <nav aria-label="Table of contents" class="mt-5">
                                <ol class="space-y-2.5 border-l border-gray-200">
                                    @foreach ($sections as $i => $section)
                                        <li>
                                            <a href="#{{ $section['id'] }}"
                                                class="-ml-px block border-l-2 border-transparent py-0.5 pl-4 text-sm text-gray-500 transition-colors hover:border-ecpg-orange hover:text-ecpg-navy">
                                                <span class="mr-1.5 font-mono text-[10px] text-gray-400">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>{{ $section['heading'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ol>
                            </nav>
                            <a href="{{ route('legal.index') }}" class="mt-8 inline-flex items-center gap-2 text-xs font-medium text-ecpg-orange hover:text-ecpg-orange-dark">
                                ← All legal &amp; policies
                            </a>
                        </div>
                    </aside>
                @endif

                {{-- Numbered sections --}}
                <div class="legal-content max-w-3xl">
                    @foreach ($sections as $i => $section)
                        <section id="{{ $section['id'] }}" class="scroll-mt-32 {{ $i > 0 ? 'mt-12 border-t border-gray-100 pt-12' : '' }}">
                            <h2 class="flex items-baseline gap-3 text-xl font-semibold tracking-tight text-ecpg-navy sm:text-2xl">
                                <span class="font-mono text-sm font-normal text-ecpg-orange">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                {{ $section['heading'] }}
                            </h2>
                            <div class="legal-body mt-5 text-[15px] leading-relaxed text-gray-600">
                                {!! $section['html'] !!}
                            </div>
                        </section>
                    @endforeach

                    {{ $slot }}

                    {{-- Related policies --}}
                    @if ($related->isNotEmpty())
                        <div class="legal-related mt-16 border-t border-gray-100 pt-10">
                            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Related policies</p>
                            <div class="mt-5 grid gap-4 sm:grid-cols-3">
                                @foreach ($related as $item)
                                    <a href="{{ $item->url() }}"
                                        class="group rounded-lg border border-gray-200 p-5 transition-all hover:border-ecpg-orange hover:shadow-md">
                                        <p class="text-sm font-semibold leading-snug text-ecpg-navy group-hover:text-ecpg-orange transition-colors">{{ $item->title }}</p>
                                        <p class="mt-1.5 text-xs text-gray-500">{{ $item->category }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <button id="back-to-top" type="button" aria-label="Back to top"
        class="fixed bottom-6 right-6 z-40 hidden h-11 w-11 items-center justify-center rounded-full bg-ecpg-navy text-white shadow-lg transition-opacity hover:bg-ecpg-orange">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5" aria-hidden="true"><path d="m18 15-6-6-6 6"/></svg>
    </button>
    <script>
        (function () {
            var btn = document.getElementById('back-to-top');
            var toggle = function () {
                if (window.scrollY > 480) { btn.classList.remove('hidden'); btn.classList.add('flex'); }
                else { btn.classList.add('hidden'); btn.classList.remove('flex'); }
            };
            window.addEventListener('scroll', toggle, { passive: true });
            btn.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
            toggle();
        })();
    </script>

    <x-site.footer />
</x-site-layout>
