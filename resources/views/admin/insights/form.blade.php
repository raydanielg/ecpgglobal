<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $post->exists ? __('Edit Post') : __('New Post') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ $post->exists ? route('dashboard.insights.update', $post) : route('dashboard.insights.store') }}"
                class="bg-white dark:bg-gray-800 shadow-xl sm:rounded-lg p-8 space-y-6">
                @csrf
                @if ($post->exists) @method('PUT') @endif

                <x-validation-errors class="mb-4" />

                <div>
                    <x-label for="title" value="Title" />
                    <x-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $post->title)" required />
                </div>

                <div>
                    <x-label for="category" value="Category" />
                    <select id="category" name="category" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                        @foreach (['gateway-services' => 'Gateway Services', 'infrastructure' => 'Infrastructure', 'digital-trade' => 'Digital Trade', 'network-partnerships' => 'Network & Partnerships'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('category', $post->category ?? 'announcement') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-label for="excerpt" value="Excerpt (optional)" />
                    <textarea id="excerpt" name="excerpt" rows="2" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                <div>
                    <x-label for="body" value="Body" />
                    <textarea id="body" name="body" rows="12" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange" required>{{ old('body', $post->body) }}</textarea>
                </div>

                <label class="flex items-center gap-2">
                    <x-checkbox name="publish" value="1" :checked="old('publish', (bool) $post->published_at)" />
                    <span class="text-sm text-gray-600 dark:text-gray-300">Publish {{ $post->published_at ? '(keep published)' : 'now' }}</span>
                </label>

                <div class="flex items-center justify-between">
                    <a href="{{ route('dashboard.insights.index') }}" class="text-sm text-gray-500 hover:underline">Cancel</a>
                    <x-button class="bg-ecpg-navy hover:bg-ecpg-navy-light">
                        {{ $post->exists ? 'Save changes' : 'Create post' }}
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
