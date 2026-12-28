<x-site-layout title="Insights & Updates | ECPG GLOBAL" description="Follow verified ECPG GLOBAL developments in gateway services, infrastructure and cross-border connectivity.">
    <x-site.navbar />

    <main id="main-content">
        <x-site.page-hero
            title="Insights & Updates"
            subtitle="Follow verified developments in gateway services, infrastructure, digital trade and cross-border connectivity."
        />

        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">

                {{-- Search + filter --}}
                <form method="GET" action="{{ route('insights.index') }}" class="reveal flex flex-col gap-4 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <label for="q" class="sr-only">Search articles</label>
                        <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Search insights…"
                            class="w-full rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                    </div>
                    <div>
                        <label for="category" class="sr-only">Category</label>
                        <select id="category" name="category" class="w-full rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange sm:w-52">
                            <option value="">All categories</option>
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}" @selected(request('category') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="rounded-md bg-ecpg-navy px-6 py-2.5 text-sm font-semibold text-white hover:bg-ecpg-navy-light transition-colors">
                        Filter
                    </button>
                </form>

                @if ($posts->isEmpty())
                    <div class="reveal mt-16 rounded-lg border border-dashed border-gray-300 bg-gray-50 px-8 py-16 text-center">
                        <x-site.icon name="mail" class="mx-auto w-10 h-10 text-gray-300" />
                        <h2 class="mt-4 text-lg font-semibold text-ecpg-navy">
                            {{ request()->hasAny(['q', 'category']) ? 'No articles match your filters.' : 'No updates published yet.' }}
                        </h2>
                        <p class="mt-2 text-sm text-gray-500">
                            Corporate updates and announcements will appear here as they are published.
                        </p>
                    </div>
                @else
                    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($posts as $post)
                            <a href="{{ route('insights.show', $post) }}" class="reveal group flex flex-col rounded-lg border border-gray-200 bg-white transition-all hover:border-ecpg-orange hover:shadow-lg {{ $featured && $loop->first ? 'sm:col-span-2 lg:col-span-3 lg:flex-row lg:items-center lg:p-2' : '' }}">
                                <div class="{{ $featured && $loop->first ? 'p-10' : 'p-7' }} flex-1">
                                    <div class="flex items-center gap-3">
                                        <span class="rounded-full bg-ecpg-navy/5 px-3 py-1 font-mono text-[10px] uppercase tracking-[0.14em] text-ecpg-navy">
                                            {{ $categories[$post->category] ?? ucfirst($post->category) }}
                                        </span>
                                        <time class="text-xs text-gray-400">{{ $post->published_at->format('d M Y') }}</time>
                                    </div>
                                    <h2 class="mt-4 font-semibold leading-snug text-ecpg-navy group-hover:text-ecpg-orange transition-colors {{ $featured && $loop->first ? 'text-2xl lg:text-3xl' : 'text-base' }}">
                                        {{ $post->title }}
                                    </h2>
                                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                                        {{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body), 160) }}
                                    </p>
                                    <span class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-ecpg-orange">
                                        Read more <x-site.icon name="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-12">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>
        </section>
    </main>

    <x-site.footer />
</x-site-layout>
