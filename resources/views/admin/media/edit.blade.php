<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Media Asset') }} — {{ $asset->label }}
            </h2>
            <a href="{{ route('dashboard.media.index') }}" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:underline">&larr; Media Library</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 dark:bg-green-900/30 px-4 py-3 text-sm text-green-700 dark:text-green-300">{{ session('status') }}</div>
            @endif
            @if (session('warning'))
                <div class="rounded-md bg-amber-50 dark:bg-amber-900/30 px-4 py-3 text-sm text-amber-700 dark:text-amber-300">{{ session('warning') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-md bg-red-50 dark:bg-red-900/30 px-4 py-3 text-sm text-red-700 dark:text-red-300">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <div class="grid gap-8 lg:grid-cols-2">
                {{-- Preview + file info --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="bg-gray-100 dark:bg-gray-900 rounded-md overflow-hidden">
                        @if ($asset->fileExists())
                            <img src="{{ $asset->url() }}" alt="{{ $asset->alt_text }}" class="w-full object-contain max-h-80">
                        @else
                            <div class="flex h-40 items-center justify-center text-sm text-red-500">File missing on disk: {{ $asset->file_path }}</div>
                        @endif
                    </div>
                    <dl class="mt-4 space-y-1.5 text-xs text-gray-500 dark:text-gray-400">
                        <div class="flex justify-between gap-4"><dt>Placement</dt><dd class="font-mono">{{ $asset->placement }}</dd></div>
                        <div class="flex justify-between gap-4"><dt>Current file</dt><dd class="font-mono text-right break-all">{{ $asset->file_path }}</dd></div>
                        @if ($asset->original_file)
                            <div class="flex justify-between gap-4"><dt>Original</dt><dd class="font-mono text-right break-all">{{ $asset->original_file }}</dd></div>
                        @endif
                        <div class="flex justify-between"><dt>Dimensions</dt><dd>{{ $asset->width }}×{{ $asset->height }}</dd></div>
                        <div class="flex justify-between"><dt>Size</dt><dd>{{ $asset->size_bytes ? number_format($asset->size_bytes / 1024, 1).' KB' : '—' }}</dd></div>
                        <div class="flex justify-between"><dt>Status</dt><dd class="font-semibold">{{ ucfirst($asset->status) }}@if($asset->approved_at) · {{ $asset->approved_at->diffForHumans() }} @endif</dd></div>
                    </dl>

                    {{-- Replace file --}}
                    <form method="POST" action="{{ route('dashboard.media.replace', $asset) }}" enctype="multipart/form-data" class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-5">
                        @csrf
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Replace file</h3>
                        <p class="mt-1 text-xs text-gray-500">JPG, PNG or WebP, max 8MB. The file is signature-validated and converted to WebP. The placement drops to pending until re-approved.</p>
                        <div class="mt-3 flex items-center gap-3">
                            <input type="file" name="file" accept="image/jpeg,image/png,image/webp" required class="text-xs text-gray-600 dark:text-gray-300 file:mr-3 file:rounded-md file:border-0 file:bg-gray-800 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-gray-700">
                            <button class="rounded-md bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500">Upload</button>
                        </div>
                    </form>

                    {{-- Reject --}}
                    <form method="POST" action="{{ route('dashboard.media.reject', $asset) }}" class="mt-5 border-t border-gray-200 dark:border-gray-700 pt-5">
                        @csrf
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Reject asset</h3>
                        <div class="mt-3 flex items-center gap-3">
                            <input type="text" name="review_note" placeholder="Reason (required)" required class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-xs">
                            <button class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-500">Reject</button>
                        </div>
                    </form>
                </div>

                {{-- Metadata + licence --}}
                <form method="POST" action="{{ route('dashboard.media.update', $asset) }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6 space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Label</label>
                        <input type="text" name="label" value="{{ old('label', $asset->label) }}" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Alt text</label>
                        <input type="text" name="alt_text" value="{{ old('alt_text', $asset->alt_text) }}" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Description</label>
                        <textarea name="description" rows="2" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">{{ old('description', $asset->description) }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Source name</label>
                            <input type="text" name="source_name" value="{{ old('source_name', $asset->source_name) }}" placeholder="e.g. Pexels, internal" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Source URL</label>
                            <input type="url" name="source_url" value="{{ old('source_url', $asset->source_url) }}" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Creator / photographer</label>
                            <input type="text" name="creator" value="{{ old('creator', $asset->creator) }}" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Licence</label>
                            <input type="text" name="license" value="{{ old('license', $asset->license) }}" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Downloaded</label>
                            <input type="date" name="downloaded_at" value="{{ old('downloaded_at', $asset->downloaded_at?->toDateString()) }}" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                        </div>
                        <div class="flex items-end pb-1">
                            <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                                <input type="checkbox" name="ai_generated" value="1" @checked(old('ai_generated', $asset->ai_generated)) class="rounded border-gray-300"> AI-generated asset
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Licence notes</label>
                        <textarea name="license_notes" rows="2" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">{{ old('license_notes', $asset->license_notes) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Review note</label>
                        <textarea name="review_note" rows="2" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">{{ old('review_note', $asset->review_note) }}</textarea>
                    </div>
                    <button class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">Save metadata</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
