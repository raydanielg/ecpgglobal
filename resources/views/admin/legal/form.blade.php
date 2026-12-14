<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $policy->exists ? __('Edit Policy: '.$policy->title) : __('New Policy') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ $policy->exists ? route('dashboard.legal.update', $policy) : route('dashboard.legal.store') }}"
                class="bg-white dark:bg-gray-800 shadow-xl sm:rounded-lg p-8 space-y-6">
                @csrf
                @if ($policy->exists) @method('PUT') @endif

                <x-validation-errors class="mb-4" />

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="title" value="Title" />
                        <x-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $policy->title)" required />
                    </div>
                    <div>
                        <x-label for="slug" value="URL slug (optional — auto-generated)" />
                        <x-input id="slug" name="slug" type="text" class="mt-1 block w-full font-mono" :value="old('slug', $policy->slug)" placeholder="e.g. code-of-conduct" />
                        <p class="mt-1 text-xs text-gray-400">Known slugs map to their public URL; new slugs appear at /policies/{slug}.</p>
                    </div>
                </div>

                <div class="grid gap-6 sm:grid-cols-3">
                    <div>
                        <x-label for="category" value="Category label" />
                        <x-input id="category" name="category" type="text" class="mt-1 block w-full" :value="old('category', $policy->category ?? 'Corporate Policy')" required />
                    </div>
                    <div>
                        <x-label for="group" value="Legal Center group" />
                        <select id="group" name="group" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                            @foreach (\App\Models\Policy::GROUPS as $v => $l)
                                <option value="{{ $v }}" @selected(old('group', $policy->group ?? 'policies') === $v)>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-label for="sort_order" value="Sort order" />
                        <x-input id="sort_order" name="sort_order" type="number" min="0" max="999" class="mt-1 block w-full" :value="old('sort_order', $policy->sort_order ?? 0)" />
                    </div>
                </div>

                <div>
                    <x-label for="intro" value="Introductory description" />
                    <textarea id="intro" name="intro" rows="2" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange">{{ old('intro', $policy->intro) }}</textarea>
                </div>

                <div>
                    <x-label for="content" value="Content" />
                    <textarea id="content" name="content" rows="22" class="mt-1 block w-full font-mono text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange" required>{{ old('content', $policy->content) }}</textarea>
                    <div class="mt-2 rounded-md bg-gray-50 dark:bg-gray-900 px-4 py-3 text-xs text-gray-500 dark:text-gray-400 font-mono leading-relaxed">
                        Formatting: <strong>## Section heading</strong> creates a numbered section & TOC entry ·
                        <strong>### Sub heading</strong> · <strong>- item</strong> bullet list ·
                        <strong>**bold**</strong> · <strong>[label](https://url)</strong> link
                    </div>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="meta_title" value="Meta title (SEO)" />
                        <x-input id="meta_title" name="meta_title" type="text" class="mt-1 block w-full" :value="old('meta_title', $policy->meta_title)" />
                    </div>
                    <div>
                        <x-label for="meta_description" value="Meta description (SEO)" />
                        <x-input id="meta_description" name="meta_description" type="text" class="mt-1 block w-full" :value="old('meta_description', $policy->meta_description)" />
                    </div>
                </div>

                @can('publish-legal')
                    <div class="rounded-md border border-gray-200 dark:border-gray-700 p-5">
                        <label class="flex items-center gap-2">
                            <x-checkbox name="status" value="scheduled" :checked="old('status', $policy->status) === 'scheduled'" />
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Schedule publication</span>
                        </label>
                        <div class="mt-3 max-w-xs">
                            <x-label for="scheduled_for" value="Publish on" />
                            <x-input id="scheduled_for" name="scheduled_for" type="datetime-local" class="mt-1 block w-full"
                                :value="old('scheduled_for', $policy->scheduled_for?->format('Y-m-d\TH:i'))" />
                        </div>
                    </div>
                @endcan

                <div class="flex items-center justify-between border-t border-gray-100 dark:border-gray-700 pt-6">
                    <div class="flex items-center gap-5 text-sm">
                        <a href="{{ route('dashboard.legal.index') }}" class="text-gray-500 hover:underline">Cancel</a>
                        @if ($policy->exists)
                            <a href="{{ route('dashboard.legal.revisions', $policy) }}" class="text-gray-500 hover:underline">
                                Revision history ({{ $policy->revisions()->count() }})
                            </a>
                            <a href="{{ route('dashboard.legal.preview', $policy) }}" target="_blank" class="text-ecpg-orange hover:underline">
                                Preview page
                            </a>
                        @endif
                    </div>
                    <x-button class="bg-ecpg-navy hover:bg-ecpg-navy-light">
                        {{ $policy->exists ? 'Save changes' : 'Create draft' }}
                    </x-button>
                </div>
            </form>

            @if ($policy->exists)
                <p class="mt-4 text-xs text-gray-400">
                    Saving creates a new revision snapshot automatically. Publish/unpublish from the policy list.
                    Changes to legal documents are recorded in the audit trail.
                </p>
            @endif
        </div>
    </div>
</x-app-layout>
