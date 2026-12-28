@php
$categoryLabels = ['announcement' => 'Announcement', 'update' => 'Corporate Update', 'insight' => 'Insight'];
@endphp

<x-site-layout
    :title="$post->title.' | ECPG GLOBAL'"
    :description="\Illuminate\Support\Str::limit($post->excerpt ?: trim(preg_replace('/\s+/', ' ', $post->body)), 158)"
>
    <x-site.navbar />

    <main id="main-content">
        <x-site.page-hero :title="$post->title" compact />

        <section class="bg-white py-16 lg:py-24">
            <div class="mx-auto max-w-3xl px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <span class="rounded-full bg-ecpg-navy/5 px-3 py-1 font-mono text-[10px] uppercase tracking-[0.14em] text-ecpg-navy">
                        {{ $categoryLabels[$post->category] ?? ucfirst($post->category) }}
                    </span>
                    <time class="text-xs text-gray-400">{{ $post->published_at->format('d M Y') }}</time>
                </div>

                <article class="prose prose-gray mt-8 max-w-none text-base leading-relaxed text-gray-700">
                    {!! nl2br(e($post->body)) !!}
                </article>

                <a href="{{ route('insights.index') }}" class="mt-12 inline-flex items-center gap-2 text-sm font-medium text-ecpg-orange hover:text-ecpg-orange-dark">
                    ← Back to Insights
                </a>
            </div>

            @if ($recent->isNotEmpty())
                <div class="mx-auto mt-20 max-w-7xl px-6 lg:px-8">
                    <h2 class="text-xl font-semibold text-ecpg-navy">More from ECPG GLOBAL</h2>
                    <div class="mt-6 grid gap-6 sm:grid-cols-3">
                        @foreach ($recent as $item)
                            <a href="{{ route('insights.show', $item) }}" class="reveal group rounded-lg border border-gray-200 p-6 transition-all hover:border-ecpg-orange hover:shadow-md">
                                <time class="text-xs text-gray-400">{{ $item->published_at->format('d M Y') }}</time>
                                <h3 class="mt-2 text-sm font-semibold leading-snug text-ecpg-navy group-hover:text-ecpg-orange transition-colors">{{ $item->title }}</h3>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    </main>

    <x-site.footer />
</x-site-layout>
